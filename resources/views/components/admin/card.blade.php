@props(['title' => null, 'note' => null])

<section {{ $attributes->class('rounded-xl border border-line bg-white p-5 sm:p-6') }}>
    @if ($title)
        <h2 class="text-lg font-semibold">{{ $title }}</h2>
        @if ($note)
            <p class="text-sm text-forest/80">{{ $note }}</p>
        @endif
    @endif
    {{ $slot }}
</section>
