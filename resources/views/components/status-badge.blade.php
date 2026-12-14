@props(['status'])

@php
    $colors = match ($status->value) {
        'pending' => 'bg-amber-100 text-amber-900',
        'confirmed' => 'bg-sky-100 text-sky-900',
        'dispatched' => 'bg-indigo-100 text-indigo-900',
        'delivered' => 'bg-green-100 text-green-900',
        'cancelled' => 'bg-slate-200 text-slate-700',
        'returned' => 'bg-red-100 text-red-900',
    };
@endphp

<span class="inline-block rounded px-2 py-0.5 text-sm font-semibold whitespace-nowrap {{ $colors }}">{{ $status->label() }}</span>
