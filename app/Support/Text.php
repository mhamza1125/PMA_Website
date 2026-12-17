<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Text from the lang files as safe HTML. Each filled-in value (a phone number, a
 * price, a [PLACEHOLDER]) is wrapped in <bdi>, so it keeps its own direction
 * inside Urdu text. A line break in the text becomes <br>.
 */
class Text
{
    /**
     * @param  array<string, string|int>  $values
     */
    public static function html(string $key, array $values = []): HtmlString
    {
        return self::fill((string) __($key), $values);
    }

    /**
     * @param  array<string, string|int>  $values
     */
    public static function fill(string $line, array $values = []): HtmlString
    {
        // Longest names first, so :total is not taken for part of :total_price.
        uksort($values, fn ($a, $b) => strlen($b) <=> strlen($a));

        $tokens = [];
        foreach ($values as $name => $value) {
            $token = "\u{E000}".count($tokens)."\u{E001}";
            $line = str_replace(':'.$name, $token, $line);
            $tokens[$token] = '<bdi>'.e((string) $value).'</bdi>';
        }

        return new HtmlString(strtr(nl2br(e($line), false), $tokens));
    }

    /** A value on its own, such as a price, wrapped the same way. */
    public static function bdi(string|int $value): HtmlString
    {
        return new HtmlString('<bdi>'.e((string) $value).'</bdi>');
    }
}
