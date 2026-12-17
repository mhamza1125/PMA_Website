<?php

namespace App\Support;

/**
 * Each language of the book page has its own address: / is Urdu, /en is English.
 */
class Locale
{
    /** The route of the book page in each language. */
    public const HOME_ROUTES = ['ur' => 'home', 'en' => 'home.en'];

    /**
     * The book page in a language, by default the one in use.
     *
     * @param  array<string, mixed>  $query  Kept on the address, e.g. ad tracking parameters.
     */
    public static function home(?string $locale = null, array $query = []): string
    {
        $route = self::HOME_ROUTES[$locale ?? app()->getLocale()] ?? self::HOME_ROUTES['ur'];

        return route($route, $query);
    }

    /** The language whose book page this route is, or null. */
    public static function ofRoute(?string $name): ?string
    {
        $locale = array_search($name, self::HOME_ROUTES, true);

        return $locale === false ? null : $locale;
    }
}
