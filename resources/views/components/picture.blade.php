@props(['name', 'alt' => '', 'sizes' => '100vw', 'first' => false])

@php
    $picture = new \App\Support\Picture($name);
    [$width, $height] = $picture->size();
@endphp

<picture>
    <source type="image/avif" srcset="{{ $picture->srcset('avif') }}" sizes="{{ $sizes }}">
    <img src="{{ $picture->url(540) }}" srcset="{{ $picture->srcset('webp') }}" sizes="{{ $sizes }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
        @if ($first) fetchpriority="high" @else loading="lazy" decoding="async" @endif {{ $attributes->class('block h-auto w-full') }}>
</picture>
