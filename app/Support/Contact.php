<?php

namespace App\Support;

/**
 * The seller's phone and WhatsApp number from config/site.php.
 * Links are null until a real number has been filled in.
 */
class Contact
{
    public static function phone(): string
    {
        return self::display(config('site.phone'));
    }

    public static function phoneUrl(): ?string
    {
        $number = PhoneNumber::normalize(config('site.phone'));

        return $number ? "tel:+{$number}" : null;
    }

    public static function whatsapp(): string
    {
        return self::display(config('site.whatsapp'));
    }

    public static function whatsappUrl(?string $text = null): ?string
    {
        $number = PhoneNumber::normalize(config('site.whatsapp'));

        return $number ? self::whatsappLink($number, $text) : null;
    }

    public static function whatsappLink(string $number, ?string $text = null): string
    {
        return "https://wa.me/{$number}".($text ? '?text='.rawurlencode($text) : '');
    }

    private static function display(string $configured): string
    {
        $number = PhoneNumber::normalize($configured);

        return $number ? PhoneNumber::display($number) : $configured;
    }
}
