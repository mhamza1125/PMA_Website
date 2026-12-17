@props(['title' => null, 'index' => true, 'purchase' => null, 'orderBar' => false])
@use('App\Support\Locale')

@php
    $locale = app()->getLocale();
    $pageTitle = $title ?? __('home.meta.title', $book);
    $description = __('home.meta.description', $book);
    $onHome = Locale::ofRoute(request()->route()?->getName()) !== null;

    // Only the font the first screen needs is asked for early: the headline's.
    $preload = $locale === 'ur' ? 'gulzar-urdu-400' : 'barlow-semi-condensed-latin-700';

    // On the book page the links only scroll; elsewhere they lead back to it.
    $home = $onHome ? '' : Locale::home();
    $links = [
        'learn' => "{$home}#learn",
        'inside' => "{$home}#inside",
        'videos' => "{$home}#videos",
        'how' => "{$home}#how",
        'faq' => "{$home}#faq",
    ];

    // The other language of this page. Ad tracking parameters stay on the address.
    $languages = collect(config('site.locales'))->map(fn ($language, $code) => [
        'url' => $onHome ? Locale::home($code, request()->query()) : request()->fullUrlWithQuery(['lang' => $code]),
        'current' => $code === $locale,
    ]);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ config("site.locales.{$locale}.dir") }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#0B3B2A">
    @if ($index)
        <link rel="canonical" href="{{ Locale::home($locale) }}">
        @foreach (array_keys(config('site.locales')) as $code)
            <link rel="alternate" hreflang="{{ $code }}" href="{{ Locale::home($code) }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ Locale::home('en') }}">
    @else
        <meta name="robots" content="noindex">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $book['business'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ Locale::home($locale) }}">
    <meta property="og:locale" content="{{ $locale === 'ur' ? 'ur_PK' : 'en_US' }}">
    <meta property="og:image" content="{{ asset("images/share-{$locale}.jpg") }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ __('home.hero.image_alt', $book) }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preload" href="{{ Vite::asset("resources/fonts/{$preload}.woff2") }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-meta-pixel :purchase="$purchase" />
</head>
<body @class(['site', 'home' => $onHome, 'has-order-bar' => $orderBar])>
    <a href="#main" class="skip-link">{{ __('common.skip') }}</a>

    <header x-data="siteNav" x-on:keydown.escape="close()" class="site-header">
        <div class="shell header-row">
            <a href="{{ $home ?: '#main' }}" class="header-logo">
                <img src="{{ asset('images/logo-horizontal.svg') }}" alt="{{ $book['business'] }}" width="200" height="56">
            </a>

            <nav aria-label="{{ __('common.sections') }}" class="header-nav">
                @foreach ($links as $key => $href)
                    <a href="{{ $href }}">{{ __("common.nav.{$key}") }}</a>
                @endforeach
            </nav>

            <div class="lang-switch" role="group" aria-label="{{ __('common.language_switch') }}">
                @foreach ($languages as $code => $language)
                    @php($label = $code === 'ur' ? __('common.urdu') : __('common.english'))
                    @if ($language['current'])
                        <span class="lang-option is-current" lang="{{ $code }}" aria-current="true">
                            @if ($code === 'en')<span class="lang-long">{{ $label }}</span><span class="lang-short" aria-hidden="true">{{ __('common.english_short') }}</span>@else{{ $label }}@endif
                        </span>
                    @else
                        <a href="{{ $language['url'] }}" class="lang-option" lang="{{ $code }}" hreflang="{{ $code }}" data-keep-form>
                            @if ($code === 'en')<span class="lang-long">{{ $label }}</span><span class="lang-short" aria-hidden="true">{{ __('common.english_short') }}</span>@else{{ $label }}@endif
                        </a>
                    @endif
                @endforeach
            </div>

            <a href="{{ $home }}#order" class="button button-order header-order">{{ __('common.order_now') }}</a>

            <button type="button" x-on:click="toggle()" x-bind:aria-expanded="open.toString()" aria-expanded="false" aria-controls="site-menu" aria-label="{{ __('common.menu') }}" class="menu-button">
                <svg viewBox="0 0 28 20" width="28" height="20" aria-hidden="true" focusable="false">
                    <path x-show="! open" d="M0 1.5h28M0 10h28M0 18.5h28" stroke="currentColor" stroke-width="3" />
                    <path x-show="open" x-cloak d="M5 1l18 18M23 1 5 19" stroke="currentColor" stroke-width="3" />
                </svg>
            </button>
        </div>

        <div id="site-menu" x-show="open" x-cloak class="menu-panel">
            <nav aria-label="{{ __('common.sections') }}" class="shell menu-links">
                @foreach ($links as $key => $href)
                    <a href="{{ $href }}" x-on:click="close()">{{ __("common.nav.{$key}") }}</a>
                @endforeach
                <a href="{{ $home }}#order" x-on:click="close()" class="button button-order">{{ __('common.order_now') }}</a>
            </nav>
        </div>
    </header>

    <main id="main" tabindex="-1">
        {{ $slot }}
    </main>

    <x-site-footer :links="$links" />
</body>
</html>
