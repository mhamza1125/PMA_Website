<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    private function track(mixed $number, mixed $phone): TestResponse
    {
        return $this->post('/track', ['track_number' => $number, 'track_phone' => $phone])->assertRedirect(route('track'));
    }

    #[DataProvider('waysToWriteIt')]
    public function test_a_buyer_finds_the_order(string $number, string $phone): void
    {
        Order::factory()->create(['phone' => '923001234567']);

        $this->track($number, $phone)->assertSessionHasNoErrors();

        $this->get('/track')->assertOk()->assertSee('BK-10001')->assertSee(OrderStatus::Pending->label('ur'));
    }

    public static function waysToWriteIt(): array
    {
        return [['BK-10001', '0300-1234567'], ['bk 10001', '+923001234567'], ['10001', '923001234567'], ['۱۰۰۰۱', '۰۳۰۰۱۲۳۴۵۶۷']];
    }

    public function test_it_shows_the_timeline_courier_and_total_but_not_the_address(): void
    {
        Carbon::setTestNow('2026-03-01 20:30:00'); // 1:30 am on 2 March in Karachi
        $order = Order::factory()->create([
            'phone' => '923001234567', 'name' => 'Ali Raza', 'email' => 'ali@example.com',
            'area' => 'Model Town', 'address' => 'House 12', 'quantity' => 2,
        ]);
        $order->changeStatus(OrderStatus::Confirmed);
        Carbon::setTestNow('2026-03-03 06:00:00');
        $order->changeStatus(OrderStatus::Dispatched);
        $order->update(['courier_name' => 'TCS', 'tracking_number' => 'TRK-778']);
        $order->internalNotes()->create(['body' => 'called twice']);

        $this->track('BK-10001', '03001234567');

        $this->get('/track?lang=en')
            ->assertSeeInOrder(['Dispatched', 'TCS', 'TRK-778', 'Order placed', '2 March 2026, 1:30 am', 'Confirmed', 'Dispatched', '3 March 2026, 11:00 am', 'Rs 3,200'])
            ->assertDontSee('Model Town')
            ->assertDontSee('House 12')
            ->assertDontSee('ali@example.com')
            ->assertDontSee('called twice')
            ->assertDontSee('1234567');
    }

    public function test_a_wrong_number_and_a_wrong_phone_give_the_same_answer(): void
    {
        Order::factory()->create(['phone' => '923001234567']);
        Order::factory()->create(['phone' => '923009999999']);
        $message = ['tracking' => trans('tracking.errors.not_found', [], 'ur')];

        $this->track('BK-10001', '03009999999')->assertSessionHasErrorsIn('tracking', $message);
        $this->track('BK-55555', '03001234567')->assertSessionHasErrorsIn('tracking', $message);
        $this->track('BK-10001', 'not a phone')->assertSessionHasErrorsIn('tracking', $message);

    }

    public function test_both_fields_are_needed(): void
    {
        Order::factory()->create(['phone' => '923001234567']);

        foreach ([['BK-10001', ''], ['', '03001234567'], [['x'], ['y']]] as [$number, $phone]) {
            $this->track($number, $phone)
                ->assertSessionHasErrorsIn('tracking', ['tracking' => trans('tracking.errors.required', [], 'ur')]);
            $this->get('/track')->assertOk();
        }
    }

    public function test_a_failed_lookup_hides_the_order_found_before(): void
    {
        Order::factory()->create(['phone' => '923001234567']);
        $this->track('BK-10001', '03001234567');
        $this->track('BK-10001', '03110000000');

        $this->get('/track')->assertDontSee(OrderStatus::Pending->label('ur'));
    }

    public function test_lookups_are_limited(): void
    {
        $this->get('/?lang=en');

        foreach (range(1, 10) as $ignored) {
            $this->track('BK-1', '03001234567');
        }

        Order::factory()->create(['phone' => '923001234567']);
        $this->track('BK-10001', '03001234567')
            ->assertSessionHasErrorsIn('tracking', ['tracking' => trans('tracking.errors.limit', [], 'en')]);

        $this->travel(11)->minutes();
        $this->track('BK-10001', '03001234567')->assertSessionHasNoErrors();
    }
}
