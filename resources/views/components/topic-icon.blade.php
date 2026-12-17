@props(['name'])

{{-- One of the nine topic icons from resources/icons, drawn in the current text colour. --}}
@php
    // Read once per request, not once per icon.
    if (! app()->bound('topic-icons')) {
        app()->instance('topic-icons', collect(glob(resource_path('icons/*.svg')))
            ->mapWithKeys(fn ($file) => [basename($file, '.svg') => file_get_contents($file)]));
    }
@endphp

<span {{ $attributes->class('topic-icon') }} aria-hidden="true">{!! str_replace('<svg ', '<svg focusable="false" ', app('topic-icons')[$name]) !!}</span>
