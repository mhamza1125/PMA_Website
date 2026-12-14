<?php

namespace App\Services;

use App\Models\Setting;

/**
 * The prices in effect now, in whole rupees.
 */
final readonly class Pricing
{
    public function __construct(
        public int $unitPrice,
        public int $deliveryCharge,
    ) {}

    public static function current(): self
    {
        $settings = Setting::values();

        return new self(
            unitPrice: $settings['book_price'],
            deliveryCharge: $settings['delivery_mode'] === 'fixed' ? $settings['delivery_charge'] : 0,
        );
    }

    public function total(int $quantity): int
    {
        return $quantity * $this->unitPrice + $this->deliveryCharge;
    }
}
