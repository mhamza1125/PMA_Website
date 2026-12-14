@props(['title' => null, 'index' => true, 'purchase' => null])

@php
    $locale = app()->getLocale();
    $pageTitle = $title ?? __('home.meta.title', $book);
    $description = __('home.meta.description', $book);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ config("site.locales.{$locale}.dir") }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#07334f">
    @if ($index)
        <link rel="canonical" href="{{ route('home', ['lang' => $locale]) }}">
        @foreach (array_keys(config('site.locales')) as $code)
            <link rel="alternate" hreflang="{{ $code }}" href="{{ route('home', ['lang' => $code]) }}">
        @endforeach
    @else
        <meta name="robots" content="noindex">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $book['business'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ route('home', ['lang' => $locale]) }}">
    <meta property="og:locale" content="{{ $locale === 'ur' ? 'ur_PK' : 'en_US' }}">
    <meta property="og:image" content="{{ asset('images/share.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ __('home.hero.image_alt', $book) }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-meta-pixel :purchase="$purchase" />
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">{{ __('common.skip') }}</a>

    <header class="bg-mat-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-bold">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="40" height="40" class="size-10">
                <span>{{ $book['business'] }}</span>
            </a>
            <nav aria-label="{{ __('common.language') }}" class="flex shrink-0 rounded-md bg-white/10 p-1 text-sm">
                @foreach (config('site.locales') as $code => $language)
                    <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}"
                        @if ($code === $locale) aria-current="true" @endif
                        class="grid min-h-9 min-w-16 place-items-center rounded px-3 aria-[current]:bg-white aria-[current]:font-semibold aria-[current]:text-mat-900">{{ $language['name'] }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer />
</body>
</html>
