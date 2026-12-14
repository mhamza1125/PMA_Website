@props(['title', 'intro' => null])

<div class="max-w-2xl">
    <h2 class="text-3xl sm:text-4xl">{{ $title }}</h2>
    @if ($intro)
        <p class="mt-2 text-lg text-ink-soft">{{ $intro }}</p>
    @endif
</div>
