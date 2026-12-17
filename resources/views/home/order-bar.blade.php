@use('App\Support\Money')
@use('App\Support\Text')

{{-- Phones and tablets only: always at the bottom of the screen, except while the form
     is on screen or the keyboard is open. --}}
<div class="order-bar" x-data="orderBar" x-bind:class="{ 'is-hidden': hidden }">
    <p class="order-bar-price">
        <strong>{{ Text::bdi(Money::format($pricing->total(1))) }}</strong>
        <span>{{ __('common.pay_on_delivery') }}</span>
    </p>
    <a href="#order" class="button button-order order-bar-button" x-bind:tabindex="hidden ? -1 : null">{{ __('common.order_now') }}</a>
</div>
