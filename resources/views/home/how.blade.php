@use('App\Support\Money')

<section id="how">
    <div class="section">
        <x-section-heading :title="__('home.how.title')" />

        <ol class="mt-8 grid gap-6 md:grid-cols-4">
            @foreach (__('home.how.steps') as [$step, $detail])
                <li class="flex gap-4 border-kapton-400 max-md:border-s-4 max-md:ps-4 md:block md:border-t-4 md:pt-4">
                    <div>
                        <h3 class="text-xl"><span class="me-1 text-mat-600">{{ $loop->iteration }}</span> {{ $step }}</h3>
                        <p class="mt-1 text-ink-soft">{{ $detail }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <dl class="mt-8 grid gap-4 rounded-lg bg-mat-50 p-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-ink-soft">{{ __('home.how.time_label') }}</dt>
                <dd class="text-lg font-semibold">{{ $book['delivery_time'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">{{ __('home.how.charge_label') }}</dt>
                <dd class="text-lg font-semibold">
                    {{ $pricing->deliveryCharge > 0 ? __('home.how.charge_fixed', ['charge' => Money::format($pricing->deliveryCharge)]) : __('home.how.charge_free') }}
                </dd>
            </div>
        </dl>
    </div>
</section>
