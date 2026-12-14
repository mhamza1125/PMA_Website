<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Dispatched = 'dispatched';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Returned = 'returned';

    public function label(?string $locale = null): string
    {
        return __("status.{$this->value}", [], $locale);
    }

    /**
     * Where an order can go from here. The first entry is the usual next step;
     * the last ones allow one step back to correct a mistake.
     *
     * @return list<self>
     */
    public function next(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Dispatched, self::Cancelled, self::Pending],
            self::Dispatched => [self::Delivered, self::Returned, self::Confirmed],
            self::Delivered => [self::Returned, self::Dispatched],
            self::Cancelled => [self::Pending],
            self::Returned => [self::Dispatched],
        };
    }

    public function canBecome(self $status): bool
    {
        return in_array($status, $this->next(), true);
    }
}
