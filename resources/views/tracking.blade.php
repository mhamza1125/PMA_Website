<x-layouts.public :title="$order ? $order->order_number : __('tracking.title')" :index="false">
    <div class="section max-w-2xl py-10 md:py-12">
        @if ($order)
            <p class="text-ink-soft">{{ __('tracking.number') }} <span class="ltr inline-block font-semibold text-ink">{{ $order->order_number }}</span></p>
            <h1 class="mt-1 text-3xl text-mat-700 sm:text-4xl">{{ $order->status->label() }}</h1>

            @if ($order->courier_name || $order->tracking_number)
                <dl class="mt-6 grid gap-4 rounded-lg border border-mat-300 p-4 sm:grid-cols-2">
                    @if ($order->courier_name)
                        <div>
                            <dt class="text-sm text-ink-soft">{{ __('tracking.courier') }}</dt>
                            <dd class="font-semibold">{{ $order->courier_name }}</dd>
                        </div>
                    @endif
                    @if ($order->tracking_number)
                        <div>
                            <dt class="text-sm text-ink-soft">{{ __('tracking.tracking_number') }}</dt>
                            <dd class="font-semibold"><span class="ltr inline-block select-all">{{ $order->tracking_number }}</span></dd>
                        </div>
                    @endif
                </dl>
            @endif

            <h2 class="mt-10 text-xl">{{ __('tracking.history') }}</h2>
            <ol class="mt-4 border-s-2 border-mat-300">
                @foreach ($order->statusHistory as $change)
                    <li class="relative pb-6 ps-6 last:pb-0">
                        <span class="absolute -start-[9px] top-2 size-4 rounded-full border-2 border-white {{ $loop->last ? 'bg-kapton-400' : 'bg-mat-300' }}" aria-hidden="true"></span>
                        <p class="font-semibold">{{ $change->from_status ? $change->to_status->label() : __('tracking.placed') }}</p>
                        <p class="text-sm text-ink-soft"><time datetime="{{ $change->created_at->toIso8601String() }}">{{ $change->created_at->local() }}</time></p>
                    </li>
                @endforeach
            </ol>

            <h2 class="mt-10 text-xl">{{ __('tracking.summary') }}</h2>
            <x-order-summary :order="$order" class="mt-3 rounded-lg bg-mat-50 p-4" />

            <details class="mt-10 border-t border-slate-300 pt-4" @if ($errors->tracking->any()) open @endif>
                <summary class="cursor-pointer py-2 font-semibold text-mat-600">{{ __('tracking.another') }}</summary>
                <div class="mt-4"><x-tracking-form /></div>
            </details>
        @else
            <x-section-heading :title="__('tracking.title')" :intro="__('tracking.intro')" />
            <div class="mt-6"><x-tracking-form /></div>
        @endif

        <x-contact-links class="mt-10" :text="$order?->order_number" />
        <a href="{{ route('home') }}" class="mt-6 inline-block text-mat-600 underline underline-offset-4">{{ __('common.back_home') }}</a>
    </div>
</x-layouts.public>
