@props(['title' => null, 'index' => true, 'purchase' => null, 'orderBar' => false])

@php
    $locale = app()->getLocale();
    $pageTitle = $title ?? __('home.meta.title', $book);
    $description = __('home.meta.description', $book);
    $fonts = $locale === 'ur'
        ? ['noto-nastaliq-urdu-400', 'noto-nastaliq-urdu-700', 'inter-latin-400-normal', 'inter-latin-600-normal']
        : ['bricolage-grotesque-latin-800-normal', 'bricolage-grotesque-latin-700-normal', 'inter-latin-400-normal', 'inter-latin-600-normal'];
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ config("site.locales.{$locale}.dir") }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#0f3a29">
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
    <meta property="og:image" content="{{ asset("images/share-{$locale}.jpg") }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ __('home.hero.image_alt', $book) }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Asked for together: each font that arrives late makes a slow phone lay out the page again. --}}
    @foreach ($fonts as $font)
        <link rel="preload" href="{{ Vite::asset("resources/fonts/{$font}.woff2") }}" as="font" type="font/woff2" crossorigin>
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-meta-pixel :purchase="$purchase" />
</head>
<body class="site">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">{{ __('common.skip') }}</a>

    <header class="sticky top-0 z-30 border-b border-line bg-white">
        <div class="wrap flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex min-h-12 min-w-0 items-center gap-3 font-semibold">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="40" height="40" class="size-10 shrink-0">
                <span class="truncate text-[17px]">{{ $book['business'] }}</span>
            </a>
            <nav aria-label="{{ __('common.language') }}" class="flex shrink-0">
                @foreach (config('site.locales') as $code => $language)
                    <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}"
                        @if ($code === $locale) aria-current="true" @endif
                        class="grid h-12 min-w-12 place-items-center border-b-2 border-transparent px-3 text-base hover:border-line aria-[current]:border-leaf aria-[current]:font-semibold">{{ $language['name'] }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer :order-bar="$orderBar" />
</body>
</html>
