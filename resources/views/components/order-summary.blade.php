@props(['order'])
@use('App\Support\Money')

<dl {{ $attributes->class('rounded-card border border-line bg-paper p-2 tabular-nums') }}>
    <div class="flex justify-between gap-4 px-3 py-2">
        <dt>{{ __('order.summary.books') }} <span class="ltr inline-block">({{ $order->quantity }} × {{ number_format($order->unit_price) }})</span></dt>
        <dd>{{ Money::format($order->quantity * $order->unit_price) }}</dd>
    </div>
    <div class="flex justify-between gap-4 px-3 py-2">
        <dt>{{ __('order.summary.delivery') }}</dt>
        <dd>{{ $order->delivery_charge > 0 ? Money::format($order->delivery_charge) : __('order.summary.free') }}</dd>
    </div>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-x-4 rounded-lg bg-lime px-3 py-3 font-bold">
        <dt>{{ __('order.summary.total') }}</dt>
        <dd class="ms-auto text-xl sm:text-2xl">{{ $order->formattedTotal() }}</dd>
    </div>
</dl>
