<?php

namespace Tests\Feature;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct-password']));
    }

    /** @return list<string> */
    private function listed(array $filters = []): array
    {
        return $this->get(route('admin.orders.index', $filters))->assertOk()
            ->viewData('orders')->pluck('order_number')->all();
    }

    public function test_the_list_is_newest_first_with_counts_per_status(): void
    {
        Order::factory()->create();
        Order::factory()->status(OrderStatus::Confirmed)->count(2)->create();

        $this->assertSame(['BK-10003', 'BK-10002', 'BK-10001'], $this->listed());
        $this->assertEquals(['pending' => 1, 'confirmed' => 2], $this->get('/admin/orders')->viewData('counts')->all());
    }

    public function test_an_empty_list_says_so(): void
    {
        $this->get('/admin/orders')->assertOk()->assertSee('No orders yet');
        $this->get('/admin/orders?q=x')->assertSee('No orders match');
    }

    public function test_search(): void
    {
        Order::factory()->create(['name' => 'محمد علی', 'phone' => '923001234567', 'city' => 'Lahore']);
        Order::factory()->create(['name' => 'Sana Tariq', 'phone' => '923337654321', 'city' => 'Multan']);

        $this->assertSame(['BK-10001'], $this->listed(['q' => 'BK-10001']));
        $this->assertSame(['BK-10001'], $this->listed(['q' => 'علی']));
        $this->assertSame(['BK-10002'], $this->listed(['q' => 'sana']));
        $this->assertSame(['BK-10002'], $this->listed(['q' => 'multan']));
        $this->assertSame(['BK-10001'], $this->listed(['q' => '0300-1234567']));
        $this->assertSame(['BK-10001'], $this->listed(['q' => '+92 300 123']));
        $this->assertSame(['BK-10002'], $this->listed(['q' => '7654321']));
        $this->assertSame([], $this->listed(['q' => 'nobody']));
    }

    public function test_filters(): void
    {
        $first = Order::factory()->create();
        Order::factory()->status(OrderStatus::Confirmed)->create(['printed_at' => now()]);
        Order::factory()->status(OrderStatus::Confirmed)->create(['duplicate_of_id' => $first->id]);

        $this->assertSame(['BK-10003', 'BK-10002'], $this->listed(['status' => 'confirmed']));
        $this->assertSame(['BK-10003'], $this->listed(['status' => 'confirmed', 'printed' => 'no']));
        $this->assertSame(['BK-10002'], $this->listed(['printed' => 'yes']));
        $this->assertSame(['BK-10003'], $this->listed(['duplicates' => '1']));
        $this->assertCount(3, $this->listed(['status' => 'nonsense', 'from' => '2026-99-99', 'q' => ['x']]));
    }

    public function test_dates_are_pakistan_days(): void
    {
        foreach (['2026-03-01 18:59:00', '2026-03-01 19:00:00', '2026-03-02 18:59:59', '2026-03-02 19:00:00'] as $utc) {
            Order::factory()->create(['created_at' => Carbon::parse($utc, 'UTC')]);
        }

        // 2 March in Karachi runs from 19:00 UTC on 1 March to 19:00 UTC on 2 March.
        $this->assertSame(['BK-10003', 'BK-10002'], $this->listed(['from' => '2026-03-02', 'to' => '2026-03-02']));
        $this->assertSame(['BK-10001'], $this->listed(['to' => '2026-03-01']));
    }

    public function test_pages_keep_the_filters(): void
    {
        Order::factory()->count(30)->create();

        $this->assertCount(25, $this->listed(['status' => 'pending']));
        $this->assertCount(5, $this->listed(['status' => 'pending', 'page' => 2]));
        $this->get('/admin/orders?status=pending')->assertSee('status=pending&amp;page=2', false);
    }

    public function test_details_show_everything_and_escape_it(): void
    {
        $first = Order::factory()->create();
        Order::factory()->create([
            'name' => '<script>alert(1)</script>', 'phone' => '923001234567', 'whatsapp' => '923337654321', 'email' => 'ali@example.com',
            'area' => 'Model Town', 'address' => 'House 12', 'landmark' => 'Jamia Masjid', 'city' => 'Lahore', 'notes' => 'Call after 5',
            'quantity' => 2, 'duplicate_of_id' => $first->id, 'courier_name' => 'TCS', 'tracking_number' => 'T-1',
        ]);

        $this->get('/admin/orders/BK-10002')->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)', false)
            ->assertSeeInOrder(['0300-1234567', '0333-7654321', 'ali@example.com', 'Lahore', 'Model Town', 'House 12', 'Jamia Masjid', 'Call after 5', 'Rs 3,200'])
            ->assertSee(route('admin.orders.show', $first));

        $this->get('/admin/orders/BK-10001')->assertSee('BK-10002');
        $this->get('/admin/orders/BK-99999')->assertNotFound();
    }

    public function test_status_changes_follow_the_flow_and_are_recorded(): void
    {
        $order = Order::factory()->create();
        $url = route('admin.orders.status', $order);

        foreach (['confirmed', 'dispatched', 'delivered'] as $status) {
            $this->patch($url, ['status' => $status])->assertSessionHas('success');
        }

        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
        $this->assertSame(['pending', 'confirmed', 'dispatched', 'delivered'], $order->statusHistory()->get()->map(fn ($row) => $row->to_status->value)->all());

        $this->patch($url, ['status' => 'confirmed'])->assertSessionHas('error');
        $this->patch($url, ['status' => 'nonsense'])->assertSessionHasErrors('status');
        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
    }

    public function test_cancelling_needs_a_reason(): void
    {
        $order = Order::factory()->create();
        $url = route('admin.orders.status', $order);

        $this->patch($url, ['status' => 'cancelled'])->assertSessionHasErrors('cancel_reason');
        $this->patch($url, ['status' => 'cancelled', 'cancel_reason' => 'bored'])->assertSessionHasErrors('cancel_reason');
        $this->patch($url, ['status' => 'cancelled', 'cancel_reason' => 'fake_order'])->assertSessionHas('success');

        $this->assertSame(CancelReason::FakeOrder, $order->fresh()->cancel_reason);
        $this->get(route('admin.orders.show', $order))->assertSee('Fake order');
    }

    public function test_notes_and_courier_details(): void
    {
        $order = Order::factory()->create();

        $this->post(route('admin.orders.notes', $order), ['body' => ''])->assertSessionHasErrors('body');
        $this->post(route('admin.orders.notes', $order), ['body' => 'called, no answer']);
        $this->patch(route('admin.orders.courier', $order), ['courier_name' => 'Leopards', 'tracking_number' => 'LE-55']);

        $this->get(route('admin.orders.show', $order))->assertSee('called, no answer')->assertSee('LE-55');
        $this->assertSame(['Leopards', 'LE-55'], [$order->fresh()->courier_name, $order->fresh()->tracking_number]);
    }

    public function test_the_whatsapp_button_opens_an_urdu_message(): void
    {
        $order = Order::factory()->create([
            'name' => 'علی', 'phone' => '923001234567', 'quantity' => 2, 'address' => 'House 12 & 13', 'area' => 'Model Town', 'city' => 'Lahore',
        ]);

        $url = $order->whatsappConfirmationUrl();
        $this->get(route('admin.orders.show', $order))->assertSee($url);

        $this->assertStringStartsWith('https://wa.me/923001234567?text=', $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        foreach (['السلام علیکم علی', 'BK-10001', '3,200 روپے', 'House 12 & 13, Model Town, Lahore'] as $part) {
            $this->assertStringContainsString($part, $query['text']);
        }

        $order->update(['whatsapp' => '923337654321']);
        $this->assertStringStartsWith('https://wa.me/923337654321?', $order->whatsappConfirmationUrl());
    }

    public function test_settings_change_new_prices_only(): void
    {
        $order = Order::factory()->create(['quantity' => 1]);

        $this->put('/admin/settings', ['book_price' => '1999', 'delivery_mode' => 'fixed', 'delivery_charge' => '300', 'meta_pixel_id' => '123456789012345'])
            ->assertSessionHasNoErrors();

        $this->assertSame(['book_price' => 1999, 'delivery_mode' => 'fixed', 'delivery_charge' => 300, 'meta_pixel_id' => '123456789012345'], Setting::values());
        $this->assertSame([1500, 200, 1700], array_values($order->fresh()->only('unit_price', 'delivery_charge', 'total')));

        $this->put('/admin/settings', ['book_price' => '1999', 'delivery_mode' => 'free', 'meta_pixel_id' => ''])->assertSessionHasNoErrors();
        $this->assertSame(['free', ''], [Setting::values()['delivery_mode'], Setting::values()['meta_pixel_id']]);
        $this->get('/admin/settings')->assertOk();
    }

    public function test_settings_are_validated(): void
    {
        $this->put('/admin/settings', ['book_price' => '99.5', 'delivery_mode' => 'fixed', 'delivery_charge' => '', 'meta_pixel_id' => "1');alert(1"])
            ->assertSessionHasErrors(['book_price', 'delivery_charge', 'meta_pixel_id']);

        $this->assertSame(0, Setting::count());
    }
}
