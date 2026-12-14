@props(['kind'])

{{-- Shown in both languages and without touching the database or session, which may be what failed. --}}
<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __("errors.{$kind}.title", [], 'ur') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-bench">
    <main class="mx-auto max-w-lg space-y-6 px-4 py-12">
        @foreach (config('site.locales') as $locale => $language)
            <section lang="{{ $locale }}" dir="{{ $language['dir'] }}" class="rounded-xl bg-white p-6 shadow-sm">
                <h1 class="text-2xl">{{ __("errors.{$kind}.title", [], $locale) }}</h1>
                <p class="mt-2">{{ __("errors.{$kind}.text", [], $locale) }}</p>
                <a href="{{ url('/?lang='.$locale) }}" class="mt-4 inline-block text-mat-600 underline underline-offset-4">{{ __('common.back_home', [], $locale) }}</a>
            </section>
        @endforeach
        <x-contact-links />
    </main>
</body>
</html>
