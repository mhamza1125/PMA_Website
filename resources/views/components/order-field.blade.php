@props(['name', 'label', 'type' => 'text', 'placeholder' => null, 'ltr' => false, 'required' => true, 'requiredMessage' => null, 'formatMessage' => null])

{{--
    One field of the order form: a real label above, the box, and room for an error under it.
    The script checks the field when the buyer leaves it; the server checks everything again.
--}}
@php
    $error = $errors->first($name);
    $control = $attributes->class(['input', 'input-ltr' => $ltr])->merge([
        'id' => $name,
        'name' => $name,
        'placeholder' => $placeholder,
        'required' => $required,
        'dir' => $ltr ? 'ltr' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $error ? "{$name}-error" : null,
        'data-required' => $required ? $requiredMessage : null,
        'data-format' => $formatMessage,
    ]);
@endphp

<div class="form-field field-{{ $name }}">
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>

    @if ($type === 'select')
        <div class="select-box">
            <select {{ $control }}>{{ $slot }}</select>
            <svg class="select-arrow" viewBox="0 0 16 10" width="16" height="10" aria-hidden="true" focusable="false"><path d="M0 0h16L8 10z" fill="currentColor" /></svg>
        </div>
    @elseif ($type === 'textarea')
        <textarea rows="3" {{ $control }}>{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" value="{{ old($name) }}" {{ $control }}>
    @endif

    <p id="{{ $name }}-error" class="field-error" @if (! $error) hidden @endif>{{ $error }}</p>
</div>
