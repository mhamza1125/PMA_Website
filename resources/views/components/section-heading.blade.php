@props(['title', 'intro' => null])

<div {{ $attributes->class('max-w-2xl') }}>
    <h2 class="title-2">{{ $title }}</h2>
    @if ($intro)
        <p class="mt-4">{{ $intro }}</p>
    @endif
</div>
