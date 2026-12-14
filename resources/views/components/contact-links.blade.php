@props(['text' => null])
@use('App\Support\Contact')

<div {{ $attributes->class('flex flex-wrap gap-3') }}>
    <a @if ($url = Contact::phoneUrl()) href="{{ $url }}" @endif class="btn-secondary">
        {{ __('common.call') }} <span class="ltr">{{ Contact::phone() }}</span>
    </a>
    <a @if ($url = Contact::whatsappUrl($text)) href="{{ $url }}" target="_blank" rel="noopener" @endif class="btn-secondary">
        {{ __('common.whatsapp') }} <span class="ltr">{{ Contact::whatsapp() }}</span>
    </a>
</div>
