<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Support\OrderFormToken;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class PlaceOrder
{
    public function __construct(private OrderNumberGenerator $numbers) {}

    /**
     * Saves the order, or returns the one already made with this form. Check
     * wasRecentlyCreated on the result to tell the two apart.
     *
     * @param  array<string, mixed>  $details  validated and normalized form fields
     */
    public function handle(array $details, OrderFormToken $token, Pricing $pricing): Order
    {
        try {
            return DB::transaction(function () use ($details, $token, $pricing) {
                // First, because it makes simultaneous orders wait for each other.
                // The duplicate check below then sees every earlier order.
                $number = $this->numbers->next();

                return Order::create([
                    ...$details,
                    'order_number' => $number,
                    'form_token' => $token->id,
                    'unit_price' => $pricing->unitPrice,
                    'delivery_charge' => $pricing->deliveryCharge,
                    'total' => $pricing->total($details['quantity']),
                    'status' => OrderStatus::Pending,
                    'duplicate_of_id' => $this->recentOrderFrom($details['phone'])?->id,
                ]);
            });
        } catch (UniqueConstraintViolationException $e) {
            // Two clicks arrived at the same moment and the other one was first.
            return Order::firstWhere('form_token', $token->id) ?? throw $e;
        }
    }

    private function recentOrderFrom(string $phone): ?Order
    {
        return Order::where('phone', $phone)
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('created_at', '>=', now()->subHours(config('site.order.duplicate_hours')))
            ->latest('id')
            ->first();
    }
}
