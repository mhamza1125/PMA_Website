<?php

namespace Database\Seeders;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Seeder;

/**
 * Sample orders for local development. Never run this on the live server.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (OrderStatus::cases() as $status) {
            Order::factory()->count(5)->status($status)->create([
                'cancel_reason' => $status === OrderStatus::Cancelled ? CancelReason::NoAnswer : null,
            ]);
        }
    }
}
