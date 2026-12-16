@use('App\Support\Money')

<section id="hero" class="overflow-hidden bg-paper">
    <div class="wrap grid gap-x-8 pt-5 pb-12 lg:grid-cols-12 lg:content-center lg:py-16">
        <h1 class="title-1 relative z-10 lg:col-span-6 lg:col-start-1 lg:row-start-1 lg:self-end">{{ __('home.hero.headline') }}</h1>

        <div class="relative my-5 grid place-items-center lg:col-span-6 lg:col-start-7 lg:row-span-2 lg:row-start-1 lg:my-4">
            <div class="absolute h-4/5 w-[min(100%,22rem)] rounded-[50%] bg-mint lg:h-[500px] lg:w-[112%]" aria-hidden="true"></div>
            <x-book sizes="(min-width: 64rem) 400px, 164px" class="relative w-[164px] lg:w-[392px]" />
        </div>

        <div class="lg:col-span-5 lg:col-start-1 lg:row-start-2">
            <p class="lg:mt-6">{{ __('home.hero.line', $book) }}</p>

            <p class="mt-5 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <strong class="numeral text-[36px] leading-[44px] font-semibold tabular-nums lg:text-[48px] lg:leading-[56px]">{{ Money::format($pricing->unitPrice) }}</strong>
                <span class="tabular-nums">{{ $pricing->deliveryCharge > 0 ? __('home.hero.delivery_fixed', ['charge' => Money::format($pricing->deliveryCharge)]) : __('home.hero.delivery_free') }}</span>
            </p>
            <p class="mt-3 w-fit rounded-full bg-lime px-5 py-1.5 font-bold tabular-nums">{{ __('home.hero.total', ['total' => Money::format($pricing->total(1))]) }}</p>

            <a href="#order" class="btn-order mt-5 w-full lg:w-auto lg:px-14">{{ __('common.order_now') }}</a>
            <p class="mt-4 flex items-center gap-3 font-semibold"><x-cash-icon class="text-leaf" /> {{ __('home.hero.cod') }}</p>
        </div>
    </div>
</section>
