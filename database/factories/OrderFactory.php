<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderNumberGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 3);

        return [
            'order_number' => fn () => DB::transaction(fn () => app(OrderNumberGenerator::class)->next()),
            'form_token' => (string) Str::uuid(),
            'name' => fake()->randomElement(['Ahmed Raza', 'محمد علی', 'Sana Tariq', 'عائشہ خان', 'Bilal Hussain']),
            'phone' => '923'.fake()->unique()->numerify('#########'),
            'city' => fake()->randomElement(['Lahore', 'Karachi', 'Multan', 'Peshawar']),
            'area' => fake()->randomElement(['Model Town', 'گلشن اقبال', 'Saddar']),
            'address' => fake()->randomElement(['House 12, Street 4', 'مکان نمبر 7، گلی نمبر 3']),
            'quantity' => $quantity,
            'unit_price' => 1500,
            'delivery_charge' => 200,
            'total' => fn (array $order) => $order['quantity'] * $order['unit_price'] + $order['delivery_charge'],
            'status' => OrderStatus::Pending,
        ];
    }

    public function status(OrderStatus $status): static
    {
        return $this->state(['status' => $status]);
    }
}
