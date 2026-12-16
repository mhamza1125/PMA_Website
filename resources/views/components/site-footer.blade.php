@props(['orderBar' => false])
@use('App\Support\Contact')

<footer id="contact" @class(['on-dark bg-forest pt-16 text-white lg:pt-24', $orderBar ? 'pb-32 min-[1400px]:pb-16' : 'pb-16'])>
    <div class="wrap grid gap-x-8 gap-y-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="title-3 flex items-center gap-4 font-semibold">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="56" height="56" loading="lazy" class="size-14">
                {{ $book['business'] }}
            </p>
            <dl class="mt-8 grid gap-6 sm:grid-cols-2">
                <div>
                    <dt class="small">{{ __('common.phone_label') }}</dt>
                    <dd><a @if ($url = Contact::phoneUrl()) href="{{ $url }}" @endif class="inline-flex min-h-12 items-center text-xl font-semibold tabular-nums"><span class="ltr">{{ Contact::phone() }}</span></a></dd>
                </div>
                <div>
                    <dt class="small">{{ __('common.whatsapp') }}</dt>
                    <dd><a @if ($url = Contact::whatsappUrl()) href="{{ $url }}" target="_blank" rel="noopener" @endif class="inline-flex min-h-12 items-center text-xl font-semibold tabular-nums"><span class="ltr">{{ Contact::whatsapp() }}</span></a></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="small">{{ __('common.address_label') }}</dt>
                    <dd class="font-semibold">{{ $book['address'] }}</dd>
                </div>
            </dl>
        </div>
        <div class="lg:col-span-5">
            <nav aria-labelledby="footer-links" class="border-t border-leaf pt-6">
                <h2 id="footer-links" class="title-3">{{ __('common.links_title') }}</h2>
                <ul class="mt-2 grid grid-cols-2 gap-x-6">
                    @foreach (['topics' => '#topics', 'gallery' => '#gallery', 'how' => '#how', 'faq' => '#faq'] as $key => $hash)
                        <li><a href="{{ request()->routeIs('home') ? '' : route('home') }}{{ $hash }}" class="inline-flex min-h-12 items-center hover:underline">{{ __("common.nav.{$key}") }}</a></li>
                    @endforeach
                    <li><a href="{{ route('track') }}" class="inline-flex min-h-12 items-center font-semibold hover:underline">{{ __('common.track_order') }}</a></li>
                </ul>
            </nav>
        <div class="mt-8 max-w-prose border-t border-leaf pt-6">
            <h2 class="title-3">{{ __('common.footer.privacy_title') }}</h2>
            <p class="small mt-2">{{ __('common.footer.privacy') }}</p>
        </div>
        </div>
    </div>
</footer>
