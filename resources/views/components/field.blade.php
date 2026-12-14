@props(['name', 'label', 'type' => 'text', 'hint' => null, 'optional' => false, 'ltr' => false, 'value' => null])

@php
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "{$name}-hint " : '').($error ? "{$name}-error" : ''));
    $control = $attributes->class(['field mt-1.5', 'text-left' => $ltr])->merge([
        'id' => $name,
        'name' => $name,
        'required' => ! $optional,
        'dir' => $ltr ? 'ltr' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]);
@endphp

<div>
    <label for="{{ $name }}" class="font-semibold">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-ink-soft">({{ __('order.optional') }})</span>
        @endif
    </label>
    @if ($hint)
        <p id="{{ $name }}-hint" class="text-sm text-ink-soft">{{ $hint }}</p>
    @endif

    @if ($type === 'select')
        <select {{ $control }}>{{ $slot }}</select>
    @elseif ($type === 'textarea')
        <textarea rows="3" {{ $control }}>{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" @if ($type !== 'password') value="{{ $value ?? old($name) }}" @endif {{ $control }}>
    @endif

    @if ($error)
        <p id="{{ $name }}-error" class="mt-1 font-semibold text-red-700">{{ $error }}</p>
    @endif
</div>
