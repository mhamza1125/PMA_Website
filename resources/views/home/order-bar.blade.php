@use('App\Support\Money')

{{-- Always on screen, so the way to order is never more than one tap away.
     A full-width bar until the page is wide enough for a floating button that never covers the form. --}}
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white py-2 min-[1400px]:hidden">
    <div class="wrap flex items-center justify-between gap-4">
        <p class="text-[15px] leading-6">
            <strong class="numeral block text-xl font-semibold tabular-nums">{{ Money::format($pricing->total(1)) }}</strong>
            {{ __('common.pay_on_delivery') }}
        </p>
        <a href="#order" class="btn-order min-h-12 px-6">{{ __('common.order_now') }}</a>
    </div>
</div>

<a href="#order" class="btn-order fixed end-8 bottom-8 z-40 hidden gap-3 shadow-soft min-[1400px]:inline-flex">
    {{ __('common.order_now') }}
    <span class="font-semibold tabular-nums">{{ Money::format($pricing->total(1)) }}</span>
</a>
