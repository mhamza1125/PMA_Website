<?php

namespace App\Enums;

enum CancelReason: string
{
    case BuyerCancelled = 'buyer_cancelled';
    case FakeOrder = 'fake_order';
    case NoAnswer = 'no_answer';
    case Other = 'other';

    public function label(): string
    {
        return __("status.cancel_reasons.{$this->value}");
    }
}
