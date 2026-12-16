@props(['label', 'track' => '', 'controls' => ''])

{{-- A row that slides sideways: swipe on phones, arrows everywhere. Without JavaScript it still scrolls. --}}
<div x-data="slider" {{ $attributes }}>
    <ul x-ref="track" tabindex="0" aria-label="{{ $label }}" x-on:scroll.passive="update()"
        @class(['-mx-4 flex snap-x snap-mandatory scroll-px-4 gap-4 overflow-x-auto px-4 pb-1 [scrollbar-width:none] focus-visible:-outline-offset-2 md:mx-0 md:scroll-px-0 md:gap-6 md:px-0 [&::-webkit-scrollbar]:hidden', $track])>
        {{ $slot }}
    </ul>
    <div x-show="! (start && end)" x-cloak @class(['mt-6 flex justify-end gap-3', $controls])>
        @foreach ([-1 => 'previous', 1 => 'next'] as $step => $name)
            <button type="button" x-on:click="move({{ $step }})" x-bind:disabled="{{ $step < 0 ? 'start' : 'end' }}" aria-label="{{ __("common.{$name}") }}"
                class="grid size-12 cursor-pointer place-items-center rounded-full border border-forest transition-colors hover:bg-mint disabled:cursor-default disabled:border-line disabled:text-forest/40 disabled:hover:bg-transparent">
                <svg viewBox="0 0 24 24" class="size-6 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $step < 0 ? 'M15 6l-6 6 6 6' : 'M9 6l6 6-6 6' }}" /></svg>
            </button>
        @endforeach
    </div>
</div>
