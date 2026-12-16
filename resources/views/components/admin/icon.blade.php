@props(['name'])

@php
    $paths = [
        'orders' => 'M4 13h4l1.5 3h5L16 13h4M4 13l2.5-7h11L20 13v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z',
        'settings' => 'M4 7h9M17 7h3M15 5v4M4 17h3M11 17h9M9 15v4',
        'password' => 'M6 11h12a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1zM8 11V8a4 4 0 0 1 8 0v3',
        'site' => 'M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5',
        'logout' => 'M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10',
        'menu' => 'M4 7h16M4 12h16M4 17h16',
        'close' => 'M6 6l12 12M18 6 6 18',
        'search' => 'M11 17a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM20 20l-4.500-4.500',
        'print' => 'M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z',
        'download' => 'M12 4v11M7 10l5 5 5-5M5 20h14',
        'phone' => 'M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1',
        'chat' => 'M4 20l1.300-3.900A8 8 0 1 1 8 19.200z',
        'back' => 'M15 6l-6 6 6 6',
        'filter' => 'M4 6h16M7 12h10M10 18h4',
        'warning' => 'M12 4 2.500 20h19zM12 10v4M12 17v.01',
        'check' => 'm5 12.500 4.500 4.500L19 7.500',
    ];
@endphp

<svg viewBox="0 0 24 24" {{ $attributes->class('size-5 shrink-0') }} fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}" /></svg>
