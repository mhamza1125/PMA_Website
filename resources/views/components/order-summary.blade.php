@props(['order'])
@use('App\Support\Money')

<dl {{ $attributes->class('space-y-1') }}>
    <div class="flex justify-between gap-4">
        <dt>{{ __('order.summary.books') }} <span class="ltr inline-block">({{ $order->quantity }} × {{ number_format($order->unit_price) }})</span></dt>
        <dd>{{ Money::format($order->quantity * $order->unit_price) }}</dd>
    </div>
    <div class="flex justify-between gap-4">
        <dt>{{ __('order.summary.delivery') }}</dt>
        <dd>{{ $order->delivery_charge > 0 ? Money::format($order->delivery_charge) : __('order.summary.free') }}</dd>
    </div>
    <div class="flex items-baseline justify-between gap-4 border-t border-mat-300 pt-2 text-xl font-semibold">
        <dt>{{ __('order.summary.total') }}</dt>
        <dd>{{ $order->formattedTotal() }}</dd>
    </div>
</dl>
