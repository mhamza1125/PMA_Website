<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * The book page takes its language from its address (/ or /en). Other pages
     * use ?lang= when it names a language we have, else the last one chosen.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('lang');
        $requested = is_string($requested) && $this->isSupported($requested) ? $requested : null;
        $page = Locale::ofRoute($request->route()?->getName());

        if ($page !== null && $request->isMethod('GET') && $request->query->has('lang')) {
            // Old ?lang= links lead to the page's own address. Ad parameters stay on it.
            $request->session()->put('locale', $requested ?? $page);

            return redirect()->to(Locale::home($requested ?? $page, $request->except('lang')), 301);
        }

        if ($locale = $page ?? $requested) {
            $request->session()->put('locale', $locale);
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
