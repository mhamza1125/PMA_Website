@use('App\Support\Money')

{{-- Phones only: keeps the order button within reach until the form is on screen. --}}
<div x-data="orderBar('hero-order', 'order')" x-show="shown" x-cloak class="fixed inset-x-0 bottom-0 z-40 flex items-center justify-between gap-4 border-t border-slate-300 bg-white px-4 py-2.5 shadow-[0_-4px_16px_rgb(0_0_0/0.12)] md:hidden">
    <strong class="font-display text-2xl">{{ Money::format($pricing->unitPrice) }}</strong>
    <a href="#order" class="btn-primary grow">{{ __('common.order_now') }}</a>
</div>
