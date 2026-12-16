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

    @php
        // On the book page the links only scroll; elsewhere they lead back to it.
        $home = request()->routeIs('home') ? '' : route('home');
        $links = [
            'topics' => "{$home}#topics",
            'gallery' => "{$home}#gallery",
            'videos' => "{$home}#videos",
            'how' => "{$home}#how",
            'faq' => "{$home}#faq",
            'track' => route('track'),
        ];
        $other = collect(config('site.locales'))->except($locale);
    @endphp

    <header x-data="siteNav" x-on:keydown.escape="open = false" class="sticky top-0 z-30 border-b border-line bg-white">
        <div class="wrap flex h-16 items-center gap-2">
            <a href="{{ $home ?: '#main' }}" class="me-auto flex min-h-12 min-w-0 items-center gap-3 font-semibold xl:me-0">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="40" height="40" class="size-10 shrink-0">
                <span class="truncate text-[17px]">{{ $book['business'] }}</span>
            </a>

            <nav aria-label="{{ __('common.sections') }}" class="mx-auto hidden h-full xl:flex">
                <x-site-nav-links :links="$links" item="grid h-full place-items-center border-b-2 border-transparent px-3 text-base hover:border-line aria-[current]:border-leaf aria-[current]:font-semibold" />
            </nav>

            @foreach ($other as $code => $language)
                <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}"
                    class="grid h-12 min-w-12 shrink-0 place-items-center rounded-control px-3 text-base hover:bg-paper">{{ $language['name'] }}</a>
            @endforeach

            <a href="{{ $home }}#order" class="btn-order hidden min-h-12 shrink-0 px-6 text-base sm:inline-flex">{{ __('common.order_now') }}</a>

            <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open.toString()" aria-controls="site-menu" aria-label="{{ __('common.menu') }}"
                class="grid size-12 shrink-0 cursor-pointer place-items-center rounded-control hover:bg-paper xl:hidden">
                <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path x-show="! open" d="M4 7h16M4 12h16M4 17h16" />
                    <path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <div id="site-menu" x-show="open" x-cloak x-transition.opacity class="absolute inset-x-0 top-full border-b border-line bg-white xl:hidden">
            <nav aria-label="{{ __('common.sections') }}" class="wrap grid py-2">
                <x-site-nav-links :links="$links" item="flex min-h-14 items-center border-b border-line text-lg last:border-0 aria-[current]:font-semibold" />
            </nav>
            <div class="wrap pb-4 sm:hidden">
                <a href="{{ $home }}#order" x-on:click="open = false" class="btn-order w-full">{{ __('common.order_now') }}</a>
            </div>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer :order-bar="$orderBar" />
</body>
</html>
