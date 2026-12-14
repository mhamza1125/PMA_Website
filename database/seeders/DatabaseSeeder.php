<?php

namespace Database\Seeders;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Invented orders for development and for showing the admin panel to the client.
 * Never run this on the live server. "php artisan migrate:fresh" removes everything.
 */
class DatabaseSeeder extends Seeder
{
    private const BUYERS = [
        ['Ahmed Raza', 'Lahore', 'Model Town', 'House 12, Street 4, Block C', 'Near the park'],
        ['محمد علی', 'Karachi', 'گلشنِ اقبال', 'مکان نمبر 7، گلی نمبر 3، بلاک 13', 'جامع مسجد کے قریب'],
        ['Sana Tariq', 'Islamabad', 'G-10/2', 'House 45, Street 18', null],
        ['عائشہ خان', 'Peshawar', 'حیات آباد', 'مکان نمبر 21، فیز 3', null],
        ['Bilal Hussain', 'Multan', 'Gulgasht Colony', 'Shop 5, Main Road', 'Opposite the bank'],
        ['عمران یوسف', 'Faisalabad', 'پیپلز کالونی', 'مکان نمبر 110، گلی نمبر 6', 'گرلز سکول کے سامنے'],
    ];

    public function run(): void
    {
        // [days ago, copies, status reached, buyer]
        $orders = [
            [14, 1, 'delivered', 0], [13, 2, 'delivered', 1], [12, 1, 'returned', 2], [11, 1, 'delivered', 3], [10, 3, 'cancelled', 4],
            [8, 1, 'delivered', 5], [6, 1, 'dispatched', 0], [5, 2, 'dispatched', 1], [4, 1, 'cancelled', 2], [3, 5, 'dispatched', 3],
            [2, 1, 'confirmed', 4], [2, 1, 'confirmed', 5], [1, 2, 'confirmed', 0], [1, 1, 'confirmed', 1], [0, 1, 'pending', 2], [0, 1, 'pending', 3], [0, 2, 'pending', 3],
        ];

        $now = Carbon::now()->toImmutable();

        foreach ($orders as $index => [$daysAgo, $copies, $status, $buyer]) {
            $this->order($index, Carbon::instance($now)->subDays($daysAgo)->subMinutes(180 - $index * 10), $copies, OrderStatus::from($status), $buyer);
        }

        Carbon::setTestNow();

        // The last buyer ordered twice on the same day.
        [$second, $first] = Order::latest('id')->take(2)->get()->all();
        $second->update(['phone' => $first->phone, 'whatsapp' => $first->phone, 'duplicate_of_id' => $first->id]);
    }

    private function order(int $index, Carbon $placedAt, int $copies, OrderStatus $reached, int $buyer): void
    {
        [$name, $city, $area, $address, $landmark] = self::BUYERS[$buyer];

        Carbon::setTestNow($placedAt);

        // Numbers that start with 0300-0000 are invented.
        $phone = '923000000'.str_pad((string) ($index + 101), 3, '0', STR_PAD_LEFT);
        $order = Order::factory()->create([
            'name' => $name, 'city' => $city, 'area' => $area, 'address' => $address, 'landmark' => $landmark,
            'phone' => $phone, 'whatsapp' => $phone, 'quantity' => $copies,
        ]);

        $path = match ($reached) {
            OrderStatus::Pending => [],
            OrderStatus::Cancelled => [OrderStatus::Cancelled],
            OrderStatus::Confirmed => [OrderStatus::Confirmed],
            OrderStatus::Dispatched => [OrderStatus::Confirmed, OrderStatus::Dispatched],
            default => [OrderStatus::Confirmed, OrderStatus::Dispatched, $reached],
        };

        foreach ($path as $step => $status) {
            Carbon::setTestNow($placedAt->copy()->addMinutes([40, 24 * 60, 4 * 24 * 60][$step]));

            if ($status === OrderStatus::Cancelled) {
                $order->internalNotes()->create(['body' => 'Called three times, no answer.']);
            }

            if ($status === OrderStatus::Dispatched) {
                $order->update(['printed_at' => now(), 'courier_name' => 'Sample Courier', 'tracking_number' => 'SAMPLE-'.(1000 + $index)]);
            }

            $order->changeStatus($status, $status === OrderStatus::Cancelled ? CancelReason::NoAnswer : null);
        }
    }
}
