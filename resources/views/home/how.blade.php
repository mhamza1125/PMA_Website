@use('App\Support\Money')

<section id="how" class="section on-dark bg-forest text-white">
    <div class="wrap">
        <x-section-heading :title="__('home.how.title')" />
        <x-steps :steps="__('home.how.steps')" row class="mt-10 lg:mt-16" />

        <dl class="mt-12 grid gap-6 border-t border-leaf pt-8 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4 lg:gap-8">
            <div>
                <dt class="small">{{ __('home.how.time_label') }}</dt>
                <dd class="font-semibold">{{ $book['delivery_time'] }}</dd>
            </div>
            <div class="lg:col-span-2">
                <dt class="small">{{ __('home.how.charge_label') }}</dt>
                <dd class="font-semibold">
                    {{ $pricing->deliveryCharge > 0 ? __('home.how.charge_fixed', ['charge' => Money::format($pricing->deliveryCharge)]) : __('home.how.charge_free') }}
                </dd>
            </div>
        </dl>
    </div>
</section>
