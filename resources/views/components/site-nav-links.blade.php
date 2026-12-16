@props(['links', 'item' => ''])

{{-- The same links for the wide header and the phone menu. --}}
@foreach ($links as $key => $href)
    <a href="{{ $href }}" x-on:click="open = false" @if (str_starts_with($href, '#')) x-bind:aria-current="current === @js(substr($href, 1)) ? 'true' : null" @endif
        class="{{ $item }}">{{ __("common.nav.{$key}") }}</a>
@endforeach
