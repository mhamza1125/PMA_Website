<?php

namespace Tests\Feature;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Setting;
use App\Services\PlaceOrder;
use App\Services\Pricing;
use App\Support\Locale;
use App\Support\OrderFormToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\SubmitsOrders;
use Tests\TestCase;

class PlaceOrderTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsOrders;

    public function test_an_order_is_saved_with_the_right_total(): void
    {
        Setting::store(['book_price' => 1800, 'delivery_mode' => 'fixed', 'delivery_charge' => 250]);

        $this->submitOrder(['quantity' => '3'])->assertRedirect(route('order.thanks'));

        $order = Order::sole();
        $this->assertSame('BK-10001', $order->order_number);
        $this->assertSame([3, 1800, 250, 5650], [$order->quantity, $order->unit_price, $order->delivery_charge, $order->total]);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame('923001234567', $order->phone);
        $this->assertSame('923001234567', $order->whatsapp);
        $this->assertSame('Lahore', $order->city);
        $this->assertNull($order->duplicate_of_id);
        $this->assertCount(1, $order->statusHistory);
    }

    public function test_free_delivery_adds_nothing(): void
    {
        Setting::store(['book_price' => 1800, 'delivery_mode' => 'free', 'delivery_charge' => 250]);

        $this->submitOrder(['quantity' => '2']);

        $this->assertSame([0, 3600], [Order::sole()->delivery_charge, Order::sole()->total]);
    }

    public function test_later_price_changes_do_not_touch_old_orders(): void
    {
        $this->submitOrder();
        $before = Order::sole()->only('unit_price', 'delivery_charge', 'total');

        Setting::store(['book_price' => 9999, 'delivery_mode' => 'free']);

        $this->assertSame($before, Order::sole()->only('unit_price', 'delivery_charge', 'total'));
        $this->get('/thank-you?lang=en')->assertSee('Rs 1,700')->assertDontSee('9,999');
    }

    public function test_thank_you_screen_shows_the_order(): void
    {
        $this->submitOrder(['name' => 'محمد علی', 'city' => 'other', 'city_other' => 'چک جھمرہ']);

        $this->get('/thank-you')
            ->assertOk()
            ->assertSee('BK-10001')
            ->assertSee('محمد علی')
            ->assertSee('چک جھمرہ')
            ->assertSee('0300-1234567')
            ->assertSee('1,700');
    }

    public function test_thank_you_screen_without_an_order_goes_home(): void
    {
        Order::factory()->create();

        $this->get('/thank-you')->assertRedirect('/');
    }

    public function test_optional_fields_can_stay_empty_and_whatsapp_can_differ(): void
    {
        $this->submitOrder(['whatsapp_same' => null, 'whatsapp' => '', 'email' => '', 'landmark' => '', 'notes' => '']);
        $this->assertNull(Order::sole()->whatsapp);

        $this->submitOrder(['phone' => '03111111111', 'whatsapp_same' => null, 'whatsapp' => '+92 333 7654321']);
        $this->assertSame('923337654321', Order::latest('id')->first()->whatsapp);
    }

    public function test_a_hidden_wrong_whatsapp_number_is_ignored_when_same_is_ticked(): void
    {
        $this->submitOrder(['whatsapp_same' => '1', 'whatsapp' => '12'])->assertSessionHasNoErrors();

        $this->assertSame('923001234567', Order::sole()->whatsapp);
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_input_is_refused_with_a_message_in_the_buyers_language(array $fields, string $field, string $message): void
    {
        foreach (['ur', 'en'] as $locale) {
            $this->get(Locale::home($locale));

            $this->submitOrder($fields)
                ->assertRedirect(Locale::home($locale).'#order')
                ->assertSessionHasErrors([$field => trans("order.errors.{$message}", ['max' => 100], $locale)]);
        }

        $this->assertDatabaseEmpty('orders');
    }

    public static function invalidFields(): array
    {
        return [
            'no name' => [['name' => ' '], 'name', 'name'],
            'array as name' => [['name' => ['x']], 'name', 'name'],
            'long name' => [['name' => str_repeat('a', 101)], 'name', 'too_long'],
            'no phone' => [['phone' => ''], 'phone', 'phone'],
            'landline' => [['phone' => '042-35761234'], 'phone', 'phone_format'],
            'bad whatsapp' => [['whatsapp_same' => null, 'whatsapp' => '123'], 'whatsapp', 'whatsapp'],
            'bad email' => [['email' => 'ali@'], 'email', 'email'],
            'no city' => [['city' => ''], 'city', 'city'],
            'unknown city' => [['city' => 'london'], 'city', 'city'],
            'other city without name' => [['city' => 'other', 'city_other' => ''], 'city_other', 'city_other'],
            'no area' => [['area' => ''], 'area', 'area'],
            'no address' => [['address' => ''], 'address', 'address'],
            'zero copies' => [['quantity' => '0'], 'quantity', 'quantity'],
            'eleven copies' => [['quantity' => '11'], 'quantity', 'quantity'],
            'part of a copy' => [['quantity' => '1.5'], 'quantity', 'quantity'],
        ];
    }

    public function test_errors_and_typed_values_are_shown_in_the_form(): void
    {
        $this->get('/en');
        $this->submitOrder(['name' => 'Ali <b>Raza</b>', 'phone' => '123']);

        $this->get('/en')
            ->assertSee(trans('order.errors.heading', [], 'en'))
            ->assertSee(trans('order.errors.phone_format', [], 'en'))
            ->assertSee('value="Ali &lt;b&gt;Raza&lt;/b&gt;"', false);
    }

    public function test_the_same_form_sent_twice_makes_one_order(): void
    {
        $token = $this->formToken();

        $this->submitOrder(['form_token' => $token]);
        $this->submitOrder(['form_token' => $token])->assertRedirect(route('order.thanks'));

        $this->assertSame(1, Order::count());
        $this->get('/thank-you?lang=en')->assertSee('BK-10001')->assertSee('already placed');
    }

    public function test_two_simultaneous_submits_make_one_order(): void
    {
        $this->submitOrder(['form_token' => $token = $this->formToken()]);
        $first = Order::sole();

        // The second request passed the "already used" check before the first one was saved.
        $second = app(PlaceOrder::class)->handle(
            $first->only('name', 'phone', 'city', 'area', 'address', 'quantity'),
            OrderFormToken::read($token),
            Pricing::current(),
        );

        $this->assertTrue($second->is($first));
        $this->assertFalse($second->wasRecentlyCreated);
        $this->assertSame(1, Order::count());
    }

    public function test_a_missing_or_altered_token_is_refused(): void
    {
        foreach ([null, 'nonsense', ['x'], Crypt::encryptString('some|cookie')] as $token) {
            $this->submitOrder(['form_token' => $token])->assertSessionHasErrors('form');
        }

        $this->assertDatabaseEmpty('orders');
    }

    public function test_the_honeypot_stops_robots(): void
    {
        $this->submitOrder(['website' => 'http://spam.example'])->assertSessionHasErrors('form');

        $this->assertDatabaseEmpty('orders');
    }

    public function test_a_form_sent_too_fast_is_refused_and_can_be_sent_again(): void
    {
        $token = $this->formToken(secondsAgo: 1);

        $this->submitOrder(['form_token' => $token])->assertSessionHasErrors('form');
        $this->assertDatabaseEmpty('orders');

        $this->travel(3)->seconds();
        $this->submitOrder(['form_token' => $token])->assertSessionHasNoErrors();
        $this->assertSame(1, Order::count());
    }

    public function test_the_token_survives_a_validation_error(): void
    {
        $token = $this->formToken();
        $this->submitOrder(['form_token' => $token, 'name' => '']);

        preg_match('/name="form_token" value="([^"]+)"/', $this->get('/')->getContent(), $match);

        $this->assertSame(OrderFormToken::read($token)->id, OrderFormToken::read($match[1])->id);
        $this->submitOrder(['form_token' => $match[1]])->assertSessionHasNoErrors();
    }

    public function test_a_price_change_while_the_page_is_open_must_be_seen_first(): void
    {
        $this->get('/en');
        $token = $this->formToken();
        Setting::store(['book_price' => 2000]);

        $this->submitOrder(['form_token' => $token])->assertSessionHasErrors('form');
        $this->assertDatabaseEmpty('orders');

        $page = $this->get('/en')->assertSee('Rs 2,200')->getContent();
        preg_match('/name="form_token" value="([^"]+)"/', $page, $match);

        $this->submitOrder(['form_token' => $match[1]]);
        $this->assertSame(2200, Order::sole()->total);
    }

    public function test_no_more_than_three_orders_in_ten_minutes_from_one_ip(): void
    {
        config(['site.whatsapp' => '0300-7654321']);

        foreach (['1', '2', '3'] as $digit) {
            $this->submitOrder(['phone' => "0300000000{$digit}"])->assertSessionHasNoErrors();
        }

        $this->submitOrder(['phone' => '03000000004'])
            ->assertSessionHasErrors(['form' => trans('order.errors.limit', [], 'ur')]);
        $this->assertSame(3, Order::count());
        $this->get('/')->assertSee('https://wa.me/923007654321', false);

        $this->travel(11)->minutes();
        $this->submitOrder(['phone' => '03000000004'])->assertSessionHasNoErrors();
    }

    public function test_no_more_than_two_orders_an_hour_from_one_phone(): void
    {
        $this->submitOrder(['phone' => '0300-1234567']);
        $this->submitOrder(['phone' => '+923001234567']);

        $this->submitOrder(['phone' => '923001234567'])->assertSessionHasErrors('form');
        $this->assertSame(2, Order::count());

        $this->travel(61)->minutes();
        $this->submitOrder(['phone' => '03001234567'])->assertSessionHasNoErrors();
    }

    public function test_mistakes_and_repeats_do_not_use_up_the_limit(): void
    {
        foreach (range(1, 5) as $ignored) {
            $this->submitOrder(['name' => '']);
        }

        $token = $this->formToken();
        foreach (range(1, 5) as $ignored) {
            $this->submitOrder(['form_token' => $token])->assertSessionHasNoErrors();
        }

        $this->submitOrder()->assertSessionHasNoErrors();
        $this->assertSame(2, Order::count());
    }

    public function test_a_refused_order_does_not_use_up_the_ip_limit(): void
    {
        $this->submitOrder();
        $this->submitOrder();
        $this->submitOrder()->assertSessionHasErrors('form');

        $this->submitOrder(['phone' => '03119999999'])->assertSessionHasNoErrors();
    }

    public function test_a_second_order_within_a_day_is_flagged_and_linked(): void
    {
        $this->submitOrder();
        $this->travel(5)->hours();
        $this->submitOrder(['phone' => '+923001234567']);

        $second = Order::latest('id')->first();
        $this->assertSame('BK-10001', $second->duplicateOf->order_number);
        $this->get('/thank-you')->assertSee('BK-10001')->assertSee('BK-10002');
    }

    public function test_old_cancelled_and_other_buyers_orders_are_not_duplicates(): void
    {
        $this->submitOrder();
        Order::sole()->changeStatus(OrderStatus::Cancelled, CancelReason::BuyerCancelled);
        $this->submitOrder();
        $this->assertNull(Order::latest('id')->first()->duplicate_of_id);

        $this->travel(25)->hours();
        $this->submitOrder();
        $this->submitOrder(['phone' => '03119999999']);

        $this->assertSame(4, Order::count());
        $this->assertSame(0, Order::whereNotNull('duplicate_of_id')->count());
    }

    public function test_an_expired_session_returns_to_the_form_with_the_typed_values(): void
    {
        $this->app['router']->post('/expired', fn () => abort(419))->middleware('web');

        $this->from('/')->post('/expired', ['name' => 'Ali'])->assertRedirect('/');

        $this->get('/')->assertSee(trans('common.page_expired', [], 'ur'))->assertSee('value="Ali"', false);
    }

    public function test_the_page_script_gets_json_and_moves_on_only_after_the_order_is_saved(): void
    {
        $token = $this->formToken();

        $this->withHeader('Accept', 'application/json')
            ->submitOrder(['form_token' => $token, 'quantity' => '3'])
            ->assertCreated()
            ->assertExactJson(['redirect' => route('order.thanks')]);

        $this->assertSame(1, Order::count());
        $this->assertSame(3, Order::sole()->quantity);

        // A double tap sends the same token again: the same order, nothing new.
        $this->withHeader('Accept', 'application/json')
            ->submitOrder(['form_token' => $token, 'quantity' => '3'])
            ->assertOk()
            ->assertExactJson(['redirect' => route('order.thanks')]);

        $this->assertSame(1, Order::count());
    }

    public function test_the_page_script_gets_field_errors_as_json(): void
    {
        $this->withHeader('Accept', 'application/json')
            ->submitOrder(['phone' => '123', 'name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['phone', 'name'])
            ->assertJsonMissing(['redirect']);

        $this->withHeader('Accept', 'application/json')
            ->submitOrder(['website' => 'http://spam.example'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('form');

        $this->assertDatabaseEmpty('orders');
    }

    public function test_a_plus_92_number_and_a_different_whatsapp_are_accepted(): void
    {
        $this->withHeader('Accept', 'application/json')
            ->submitOrder(['phone' => '+92 300 1234567', 'whatsapp_same' => null, 'whatsapp' => '0321-7654321'])
            ->assertCreated();

        $order = Order::sole();
        $this->assertSame('923001234567', $order->phone);
        $this->assertSame('923217654321', $order->whatsapp);
    }
}
