<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PrintAndExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct-password']));
    }

    public function test_selected_orders_are_printed_and_marked(): void
    {
        $orders = Order::factory()->count(5)->create(['name' => 'علی رضا', 'phone' => '923001234567', 'quantity' => 2, 'city' => 'Lahore']);
        $chosen = $orders->take(4);

        $this->followingRedirects()
            ->post('/admin/orders/print', ['orders' => $chosen->pluck('id')->all()])
            ->assertOk()
            ->assertSeeInOrder(['BK-10001', 'علی رضا', '0300-1234567', 'Lahore', 'Rs 3,200', 'BK-10002', 'BK-10004'])
            ->assertDontSee('BK-10005')
            ->assertSee('window.print()));', false)
            ->assertViewHas('orders', fn ($printed) => $printed->chunk(3)->count() === 2);

        $this->assertSame($chosen->pluck('id')->all(), Order::whereNotNull('printed_at')->oldest('id')->pluck('id')->all());
    }

    public function test_all_confirmed_and_not_printed(): void
    {
        Order::factory()->create();
        Order::factory()->status(OrderStatus::Confirmed)->create(['printed_at' => now()]);
        $waiting = Order::factory()->status(OrderStatus::Confirmed)->count(2)->create();

        $this->post('/admin/orders/print', ['scope' => 'unprinted'])
            ->assertRedirect(route('admin.orders.print', ['orders' => $waiting->implode('id', ',')]));

        $this->post('/admin/orders/print', ['scope' => 'unprinted'])->assertSessionHas('error');
    }

    public function test_reprinting_updates_the_date_but_looking_does_not(): void
    {
        $this->freezeSecond();
        $order = Order::factory()->create(['printed_at' => now()->subDays(2)]);

        $this->get('/admin/orders/print?orders='.$order->id)->assertOk()->assertDontSee('window.print()));', false);
        $this->assertTrue($order->fresh()->printed_at->equalTo(now()->subDays(2)));

        $this->post('/admin/orders/print', ['orders' => [$order->id]]);
        $this->assertTrue($order->fresh()->printed_at->equalTo(now()));
    }

    public function test_printing_nothing(): void
    {
        $this->post('/admin/orders/print')->assertSessionHasErrors('orders');
        $this->get('/admin/orders/print')->assertNotFound();
        $this->get('/admin/orders/print?orders=999,x')->assertNotFound();
    }

    public function test_csv_has_the_filtered_orders_with_urdu_intact(): void
    {
        Carbon::setTestNow('2026-03-01 20:30:00');
        $first = Order::factory()->create(['name' => 'Not included']);
        Order::factory()->status(OrderStatus::Confirmed)->create([
            'name' => 'محمد علی', 'phone' => '923001234567', 'whatsapp' => null, 'email' => 'ali@example.com', 'city' => 'Lahore', 'area' => 'Model Town',
            'address' => "House 12, \"Blue\" gate\nStreet 4", 'notes' => '=HYPERLINK("http://evil.example")', 'quantity' => 2, 'duplicate_of_id' => $first->id,
        ]);

        $response = $this->get('/admin/orders/export?status=confirmed')->assertOk()->assertDownload('orders-2026-03-02-013000.csv');
        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);

        $file = fopen('php://memory', 'w+');
        fwrite($file, substr($csv, 3));
        rewind($file);
        $row = array_combine(fgetcsv($file, escape: ''), fgetcsv($file, escape: ''));
        $this->assertFalse(fgetcsv($file, escape: ''));

        $this->assertSame([
            'Order number' => 'BK-10002', 'Ordered at' => '2026-03-02 01:30', 'Status' => 'Confirmed', 'Cancel reason' => '',
            'Name' => 'محمد علی', 'Mobile' => '0300-1234567', 'WhatsApp' => '', 'Email' => 'ali@example.com', 'City' => 'Lahore', 'Area' => 'Model Town',
            'Address' => "House 12, \"Blue\" gate\nStreet 4", 'Landmark' => '', 'Copies' => '2', 'Price per copy' => '1500', 'Delivery charge' => '200', 'Total' => '3200',
            'Notes from buyer' => "'=HYPERLINK(\"http://evil.example\")", 'Possible duplicate of' => 'BK-10001', 'Courier' => '', 'Tracking number' => '', 'Slip printed at' => '',
        ], $row);
    }

    public function test_csv_is_newest_first_across_chunks(): void
    {
        Order::factory()->count(3)->create();

        preg_match_all('/BK-\d+/', $this->get('/admin/orders/export')->streamedContent(), $numbers);

        $this->assertSame(['BK-10003', 'BK-10002', 'BK-10001'], $numbers[0]);
    }
}
