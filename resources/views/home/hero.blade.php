@use('App\Support\Money')

<section class="mat relative overflow-hidden text-white">
    <div class="mat-ruler h-3" aria-hidden="true"></div>
    <div class="mx-auto grid max-w-6xl items-center gap-x-12 gap-y-7 px-4 pt-7 pb-12 md:grid-cols-[2fr_3fr] md:pt-12 md:pb-20">
        <img src="{{ asset('images/book.webp') }}" alt="{{ __('home.hero.image_alt', $book) }}" width="600" height="800" fetchpriority="high"
            class="mx-auto w-36 rotate-2 rounded-sm shadow-[0_18px_40px_rgb(0_0_0/0.5)] ring-1 ring-white/25 sm:w-56 md:w-full md:max-w-sm">

        <div>
            <h1 class="text-[2rem] leading-tight sm:text-5xl">{{ __('home.hero.headline') }}</h1>
            <p class="mt-3 max-w-prose text-lg text-mat-100">{{ __('home.hero.line', $book) }}</p>

            <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-4">
                <p>
                    <span class="sr-only">{{ __('home.hero.price_label') }}:</span>
                    <strong class="block font-display text-4xl text-kapton-300">{{ Money::format($pricing->unitPrice) }}</strong>
                    <span class="block text-mat-100">
                        {{ $pricing->deliveryCharge > 0 ? __('home.hero.delivery_fixed', ['charge' => Money::format($pricing->deliveryCharge)]) : __('home.hero.delivery_free') }}
                    </span>
                </p>
                <a id="hero-order" href="#order" class="btn-primary w-full text-lg sm:w-auto sm:px-12">{{ __('common.order_now') }}</a>
            </div>
            <p class="mt-4 font-semibold">{{ __('home.hero.cod') }}</p>

            <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-2 border-t border-white/25 pt-4">
                @foreach (__('home.hero.facts') as $fact => $label)
                    <div>
                        <dt class="text-sm text-mat-100">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $book[$fact] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
