@props(['kind'])

{{-- Shown in both languages and without touching the database or session, which may be what failed. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __("errors.{$kind}.title", [], 'en') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="site bg-paper">
    <main class="mx-auto max-w-lg space-y-6 px-4 py-12">
        @foreach (collect(config('site.locales'))->sortKeys() as $locale => $language)
            <section lang="{{ $locale }}" dir="{{ $language['dir'] }}" class="rounded-card border border-line bg-white p-6">
                <h1 class="title-2">{{ __("errors.{$kind}.title", [], $locale) }}</h1>
                <p class="mt-2">{{ __("errors.{$kind}.text", [], $locale) }}</p>
                <a href="{{ url('/?lang='.$locale) }}" class="mt-4 inline-block link">{{ __('common.back_home', [], $locale) }}</a>
            </section>
        @endforeach
        <x-contact-links />
    </main>
</body>
</html>
