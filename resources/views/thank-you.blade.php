@use('App\Support\PhoneNumber')

<x-layouts.public :title="__('order.thanks.page_title')" :index="false" :purchase="$reportPurchase ? $order : null">
    <section class="mat text-white">
        <div class="section max-w-2xl py-10 md:py-12">
            <h1 class="text-3xl sm:text-4xl">{{ __('order.thanks.title', ['name' => $order->name]) }}</h1>
            <p class="mt-2 text-lg">{{ session('already_placed') ? __('order.thanks.already') : __('order.thanks.received') }}</p>

            <div class="mt-6 rounded-lg bg-white p-5 text-ink">
                <p>{{ __('order.thanks.number') }}</p>
                <p class="font-display text-4xl font-bold text-mat-700"><span class="ltr inline-block">{{ $order->order_number }}</span></p>
                <p class="mt-1 text-ink-soft">{{ __('order.thanks.keep') }}</p>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-2xl space-y-8 px-4 py-10">
        <p class="text-lg font-semibold">{!! __('order.thanks.next', ['phone' => '<span class="ltr inline-block">'.e(PhoneNumber::display($order->phone)).'</span>']) !!}</p>

        @if ($order->duplicateOf)
            <p class="rounded-md border-s-4 border-kapton-400 bg-amber-50 p-4">{!! __('order.thanks.duplicate', ['number' => '<strong class="ltr inline-block">'.e($order->duplicateOf->order_number).'</strong>']) !!}</p>
        @endif

        <x-order-summary :order="$order" class="rounded-lg bg-mat-50 p-4" />

        <div>
            <h2 class="text-xl">{{ __('order.thanks.deliver_to') }}</h2>
            <p class="mt-1" dir="auto">{{ $order->name }}</p>
            <p dir="auto">{{ $order->fullAddress() }}</p>
        </div>

        <div class="border-t border-slate-300 pt-6">
            <p>{{ __('order.thanks.help') }}</p>
            <x-contact-links class="mt-3" :text="$order->order_number" />
            <a href="{{ route('home') }}" class="mt-6 inline-block text-mat-600 underline underline-offset-4">{{ __('common.back_home') }}</a>
        </div>
    </div>
</x-layouts.public>
