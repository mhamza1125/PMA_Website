@use('App\Support\PhoneNumber')
@use('Illuminate\Support\HtmlString')

@php
    $steps = array_map(fn ($step) => [$step[0], new HtmlString($step[1])], __('order.thanks.steps', [
        ...array_map('e', $book),
        'phone' => '<span class="ltr inline-block">'.e(PhoneNumber::display($order->phone)).'</span>',
        'total' => e($order->formattedTotal()),
    ]));
@endphp

<x-layouts.public :title="__('order.thanks.page_title')" :index="false" :purchase="$reportPurchase ? $order : null">
    <section class="on-dark bg-forest py-12 text-white lg:py-20">
        <div class="wrap">
            <h1 class="title-2">{{ __('order.thanks.title', ['name' => $order->name]) }}</h1>
            <p class="mt-2">{{ session('already_placed') ? __('order.thanks.already') : __('order.thanks.received', ['phone' => PhoneNumber::display($order->phone)]) }}</p>

            <div class="mt-8 border-t border-leaf pt-6">
                <p>{{ __('order.thanks.number') }}</p>
                <p class="numeral mt-1 text-[44px] leading-[52px] font-semibold tabular-nums lg:text-[72px] lg:leading-[80px]"><span class="ltr inline-block select-all">{{ $order->order_number }}</span></p>
                <p class="mt-2">{{ __('order.thanks.keep') }}</p>
            </div>
        </div>
    </section>

    <div class="wrap grid gap-x-8 gap-y-12 py-12 lg:grid-cols-12 lg:py-20">
        <section class="lg:col-span-6">
            <h2 class="title-2">{{ __('order.thanks.steps_title') }}</h2>
            <x-steps :steps="$steps" class="mt-8" />

            @if ($order->duplicateOf)
                <p class="mt-8 rounded-control border border-leaf p-4">{!! __('order.thanks.duplicate', ['number' => '<strong class="ltr inline-block">'.e($order->duplicateOf->order_number).'</strong>']) !!}</p>
            @endif
        </section>

        <div class="space-y-8 lg:col-span-5 lg:col-start-8">
            <x-order-summary :order="$order" />

            <div>
                <h2 class="title-3">{{ __('order.thanks.deliver_to') }}</h2>
                <p class="mt-2"><span dir="auto" class="inline-block">{{ $order->name }}</span></p>
                <p><span dir="auto" class="inline-block">{{ $order->fullAddress() }}</span></p>
            </div>

            <div class="border-t border-line pt-6">
                <p>{{ __('order.thanks.help') }}</p>
                <x-contact-links class="mt-4" :text="$order->order_number" />
                <a href="{{ \App\Support\Locale::home() }}" class="link mt-4 inline-flex min-h-12 items-center">{{ __('common.back_home') }}</a>
            </div>
        </div>
    </div>
</x-layouts.public>
