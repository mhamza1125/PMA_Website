@props(['status'])

@php
    $colors = match ($status->value) {
        'pending' => 'bg-amber-100 text-amber-900',
        'confirmed' => 'bg-sky-100 text-sky-900',
        'dispatched' => 'bg-teal-100 text-teal-900',
        'delivered' => 'bg-green-100 text-green-900',
        'cancelled' => 'bg-slate-200 text-slate-800',
        'returned' => 'bg-red-100 text-red-900',
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-sm font-semibold whitespace-nowrap {{ $colors }}"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $status->label() }}</span>
