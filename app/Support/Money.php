<?php

namespace App\Support;

class Money
{
    public static function format(int $rupees, ?string $locale = null): string
    {
        return __('common.money', ['amount' => number_format($rupees)], $locale);
    }
}
