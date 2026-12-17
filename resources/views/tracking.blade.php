<x-layouts.public :title="$order ? $order->order_number : __('tracking.title')" :index="false">
    <div class="mx-auto max-w-2xl px-4 py-12 lg:py-20">
        @if ($order)
            <p>{{ __('tracking.number') }} <span class="ltr inline-block font-semibold">{{ $order->order_number }}</span></p>
            <h1 class="title-2 mt-2">{{ $order->status->label() }}</h1>

            @if ($order->courier_name || $order->tracking_number)
                <dl class="mt-6 grid gap-4 rounded-card border border-line p-5 sm:grid-cols-2">
                    @if ($order->courier_name)
                        <div>
                            <dt class="small">{{ __('tracking.courier') }}</dt>
                            <dd class="font-semibold">{{ $order->courier_name }}</dd>
                        </div>
                    @endif
                    @if ($order->tracking_number)
                        <div>
                            <dt class="small">{{ __('tracking.tracking_number') }}</dt>
                            <dd class="font-semibold"><span class="ltr inline-block select-all">{{ $order->tracking_number }}</span></dd>
                        </div>
                    @endif
                </dl>
            @endif

            <h2 class="title-3 mt-12">{{ __('tracking.history') }}</h2>
            <ol class="mt-4 border-s-2 border-leaf">
                @foreach ($order->statusHistory as $change)
                    <li class="relative pb-6 ps-6 last:pb-0">
                        <span class="absolute -start-[9px] top-2 size-4 rounded-full border-2 border-leaf {{ $loop->last ? 'bg-leaf' : 'bg-white' }}" aria-hidden="true"></span>
                        <p class="font-semibold">{{ $change->from_status ? $change->to_status->label() : __('tracking.placed') }}</p>
                        <p class="small"><time datetime="{{ $change->created_at->toIso8601String() }}">{{ $change->created_at->local() }}</time></p>
                    </li>
                @endforeach
            </ol>

            <h2 class="title-3 mt-12">{{ __('tracking.summary') }}</h2>
            <x-order-summary :order="$order" class="mt-4" />

            <details class="mt-10 border-t border-line pt-4" @if ($errors->tracking->any()) open @endif>
                <summary class="cursor-pointer py-3 font-semibold">{{ __('tracking.another') }}</summary>
                <div class="mt-4"><x-tracking-form /></div>
            </details>
        @else
            <x-section-heading :title="__('tracking.title')" :intro="__('tracking.intro')" />
            <div class="mt-6"><x-tracking-form /></div>
        @endif

        <x-contact-links class="mt-10" :text="$order?->order_number" />
        <a href="{{ \App\Support\Locale::home() }}" class="link mt-4 inline-flex min-h-12 items-center">{{ __('common.back_home') }}</a>
    </div>
</x-layouts.public>
