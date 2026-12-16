@use('App\Support\Money')

{{-- Always within reach, except while the first order button or the form itself is on screen. --}}
<div x-data="orderBar('hero', 'order')" x-show="shown" x-cloak x-transition.opacity>
    <div class="fixed inset-x-0 bottom-0 z-40 flex items-center justify-between gap-4 border-t border-line bg-white px-4 py-2 md:hidden">
        <p class="text-[15px] leading-6">
            <strong class="numeral block text-xl font-semibold tabular-nums">{{ Money::format($pricing->total(1)) }}</strong>
            {{ __('common.pay_on_delivery') }}
        </p>
        <a href="#order" class="btn-order min-h-12 px-6">{{ __('common.order_now') }}</a>
    </div>

    <a href="#order" class="btn-order fixed end-8 bottom-8 z-40 hidden gap-3 shadow-soft md:inline-flex">
        {{ __('common.order_now') }}
        <span class="font-semibold tabular-nums">{{ Money::format($pricing->total(1)) }}</span>
    </a>
</div>
