@props(['links'])
@use('App\Support\Contact')
@use('App\Support\Text')

<footer class="site-footer">
    <div class="shell footer-grid">
        <div class="footer-logo">
            <img src="{{ asset('images/logo-stacked.svg') }}" alt="" width="138" height="140" loading="lazy">
        </div>

        {{-- The design shows the name in English in both languages, as on the logo. --}}
        <p class="footer-name" lang="en" dir="ltr">{{ trans('book.business', [], 'en') }}</p>

        <ul class="footer-contact">
            <li>
                @if ($url = Contact::phoneUrl())
                    <a href="{{ $url }}">{{ Text::html('common.footer.phone', ['phone' => Contact::phone()]) }}</a>
                @else
                    {{ Text::html('common.footer.phone', ['phone' => Contact::phone()]) }}
                @endif
            </li>
            <li>
                @if ($url = Contact::whatsappUrl())
                    <a href="{{ $url }}" target="_blank" rel="noopener">{{ Text::html('common.footer.whatsapp', ['whatsapp' => Contact::whatsapp()]) }}</a>
                @else
                    {{ Text::html('common.footer.whatsapp', ['whatsapp' => Contact::whatsapp()]) }}
                @endif
            </li>
            <li>{{ Text::html('common.footer.address', ['address' => $book['address']]) }}</li>
        </ul>

        <nav class="footer-links" aria-label="{{ __('common.links_title') }}">
            <ul>
                @foreach (['learn', 'inside', 'how', 'faq'] as $key)
                    <li><a href="{{ $links[$key] }}">{{ __("common.nav.{$key}") }}</a></li>
                @endforeach
                <li><a href="{{ route('track') }}">{{ __('common.nav.track') }}</a></li>
            </ul>
        </nav>

        <p class="footer-privacy">{{ __('common.footer.privacy') }}</p>
    </div>
</footer>
