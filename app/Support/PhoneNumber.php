<?php

namespace App\Support;

/**
 * Pakistani mobile numbers. Stored as 923XXXXXXXXX, shown as 03XX-XXXXXXX.
 */
class PhoneNumber
{
    private const URDU_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    private const ARABIC_DIGITS = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    /**
     * Returns null when the input is not a Pakistani mobile number.
     */
    public static function normalize(?string $input): ?string
    {
        $number = preg_replace('/[\s\-]+/u', '', self::latinDigits((string) $input));

        return preg_match('/^(?:\+92|92|0)(3[0-9]{9})$/D', (string) $number, $match) ? '92'.$match[1] : null;
    }

    public static function display(?string $normalized): string
    {
        return preg_match('/^92(3\d{2})(\d{7})$/', (string) $normalized, $match)
            ? "0{$match[1]}-{$match[2]}"
            : (string) $normalized;
    }

    /**
     * Phones with an Urdu or Arabic keyboard type their own digits.
     */
    public static function latinDigits(string $value): string
    {
        $latin = range(0, 9);

        return str_replace(self::ARABIC_DIGITS, $latin, str_replace(self::URDU_DIGITS, $latin, $value));
    }
}
