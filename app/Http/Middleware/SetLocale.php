<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Use ?lang= when it names a language we have, and remember it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('lang');

        if (is_string($requested) && $this->isSupported($requested)) {
            $request->session()->put('locale', $requested);
        }

        $locale = $request->session()->get('locale');

        if ($this->isSupported($locale)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    private function isSupported(?string $locale): bool
    {
        return $locale !== null && array_key_exists($locale, config('site.locales'));
    }
}
