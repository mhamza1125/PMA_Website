<?php

namespace Tests\Feature;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderNumberGenerator;
use App\Services\Pricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class OrderModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_numbers_are_sequential_from_10001(): void
    {
        $this->assertSame(
            ['BK-10001', 'BK-10002', 'BK-10003'],
            Order::factory()->count(3)->create()->pluck('order_number')->all(),
        );
    }

    public function test_a_failed_order_leaves_no_gap(): void
    {
        $numbers = app(OrderNumberGenerator::class);

        try {
            DB::transaction(function () use ($numbers) {
                $numbers->next();
                throw new RuntimeException;
            });
        } catch (RuntimeException) {
        }

        $this->assertSame('BK-10001', DB::transaction(fn () => $numbers->next()));
    }

    public function test_pricing_uses_the_settings(): void
    {
        $this->assertSame(1500 * 2 + 200, Pricing::current()->total(2));

        Setting::store(['book_price' => 1800, 'delivery_mode' => 'fixed', 'delivery_charge' => 250]);
        $this->assertSame(1800 * 3 + 250, Pricing::current()->total(3));

        Setting::store(['delivery_mode' => 'free']);
        $this->assertSame(1800 * 3, Pricing::current()->total(3));
    }

    public function test_status_changes_are_recorded(): void
    {
        $order = Order::factory()->create();

        $this->assertTrue($order->changeStatus(OrderStatus::Confirmed));
        $this->assertTrue($order->changeStatus(OrderStatus::Cancelled, CancelReason::NoAnswer));

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(CancelReason::NoAnswer, $order->fresh()->cancel_reason);
        $this->assertSame(
            [[null, 'pending'], ['pending', 'confirmed'], ['confirmed', 'cancelled']],
            $order->statusHistory->map(fn ($row) => [$row->from_status?->value, $row->to_status->value])->all(),
        );

        $this->assertTrue($order->changeStatus(OrderStatus::Pending));
        $this->assertNull($order->fresh()->cancel_reason);
    }

    public function test_a_status_cannot_skip_the_flow(): void
    {
        $order = Order::factory()->create();

        $this->assertFalse($order->changeStatus(OrderStatus::Delivered));
        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertCount(1, $order->statusHistory);
    }

    public function test_cancelling_needs_a_reason(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Order::factory()->create()->changeStatus(OrderStatus::Cancelled);
    }

    public function test_urdu_text_is_stored_unchanged(): void
    {
        $order = Order::factory()->create(['name' => 'محمد علی', 'address' => 'مکان نمبر ۷، گلی نمبر ۳']);

        $this->assertSame('محمد علی', $order->fresh()->name);
        $this->assertSame('مکان نمبر ۷، گلی نمبر ۳', $order->fresh()->address);
    }
}
