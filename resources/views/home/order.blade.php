@use('App\Support\Money')

@php
    $quantity = max(1, min((int) old('quantity', 1), config('site.order.max_quantity')));
    $sameWhatsapp = old('form_token') === null || old('whatsapp_same') !== null;
    $form = [
        'quantity' => (string) $quantity,
        'city' => old('city', ''),
        'sameWhatsapp' => $sameWhatsapp,
        'unitPrice' => $pricing->unitPrice,
        'deliveryCharge' => $pricing->deliveryCharge,
        'moneyFormat' => __('common.money'),
    ];
@endphp

<section id="order" class="mat scroll-mt-0">
    <div class="mat-ruler h-3" aria-hidden="true"></div>
    <div class="section max-w-3xl">
        <div class="text-white">
            <h2 class="text-3xl sm:text-4xl">{{ __('order.title') }}</h2>
            <p class="mt-2 text-lg text-mat-100">{{ __('order.intro') }}</p>
        </div>

        <form method="post" action="{{ route('order.store') }}" x-data="orderForm(@js($form))" x-on:submit="sending = true"
            class="mt-8 space-y-5 rounded-xl bg-white p-5 shadow-xl sm:p-8">
            @csrf
            <input type="hidden" name="form_token" value="{{ $formToken }}">

            @if ($errors->any() || session('page_expired'))
                <div x-ref="errors" tabindex="-1" role="alert" class="rounded-md border-s-4 border-red-700 bg-red-50 p-4">
                    <p class="font-semibold text-red-800">{{ __('order.errors.heading') }}</p>
                    <p>{{ session('page_expired') ? __('common.page_expired') : ($errors->first('form') ?: __('order.errors.check')) }}</p>
                    @error('form')
                        <x-contact-links class="mt-3" />
                    @enderror
                </div>
            @endif

            {{-- Hidden from people. Robots that fill in every field give themselves away here. --}}
            <div class="absolute h-px w-px overflow-hidden [clip-path:inset(50%)]" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <x-field name="name" :label="__('order.fields.name')" autocomplete="name" maxlength="100" />

            <x-field name="phone" type="tel" :label="__('order.fields.phone')" :hint="__('order.fields.phone_hint')" ltr autocomplete="tel" inputmode="tel" maxlength="20" />

            <div class="space-y-3">
                <label class="flex min-h-11 items-center gap-3">
                    <input type="checkbox" name="whatsapp_same" value="1" x-model="sameWhatsapp" @checked($sameWhatsapp) class="size-5 accent-mat-600">
                    {{ __('order.fields.whatsapp_same') }}
                </label>
                <div x-show="! sameWhatsapp" x-cloak>
                    <x-field name="whatsapp" type="tel" :label="__('order.fields.whatsapp')" optional ltr inputmode="tel" maxlength="20" />
                </div>
            </div>

            <x-field name="email" type="email" :label="__('order.fields.email')" :hint="__('order.fields.email_hint')" optional ltr autocomplete="email" maxlength="255" />

            <x-field name="city" type="select" :label="__('order.fields.city')" x-model="city">
                <option value="">{{ __('order.fields.city_choose') }}</option>
                @foreach (__('cities') as $key => $city)
                    <option value="{{ $key }}" @selected(old('city') === $key)>{{ $city }}</option>
                @endforeach
                <option value="other" @selected(old('city') === 'other')>{{ __('order.fields.city_other_option') }}</option>
            </x-field>

            <div x-show="city === 'other'" x-cloak>
                <x-field name="city_other" :label="__('order.fields.city_other')" :required="false" x-bind:required="city === 'other'" maxlength="80" />
            </div>

            <x-field name="area" :label="__('order.fields.area')" :hint="__('order.fields.area_hint')" maxlength="150" />
            <x-field name="address" :label="__('order.fields.address')" :hint="__('order.fields.address_hint')" autocomplete="street-address" maxlength="255" />
            <x-field name="landmark" :label="__('order.fields.landmark')" :hint="__('order.fields.landmark_hint')" optional maxlength="150" />

            <x-field name="quantity" type="select" :label="__('order.fields.quantity')" x-model="quantity">
                @foreach (range(1, config('site.order.max_quantity')) as $number)
                    <option value="{{ $number }}" @selected($number === $quantity)>{{ $number }}</option>
                @endforeach
            </x-field>

            <x-field name="notes" type="textarea" :label="__('order.fields.notes')" optional maxlength="1000" />

            <dl class="space-y-1 rounded-lg bg-mat-50 p-4" aria-live="polite">
                <div class="flex justify-between gap-4">
                    <dt>{{ __('order.summary.books') }} <span class="ltr inline-block">(<span x-text="quantity">{{ $quantity }}</span> × {{ number_format($pricing->unitPrice) }})</span></dt>
                    <dd x-text="money(books)">{{ Money::format($quantity * $pricing->unitPrice) }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt>{{ __('order.summary.delivery') }}</dt>
                    <dd>{{ $pricing->deliveryCharge > 0 ? Money::format($pricing->deliveryCharge) : __('order.summary.free') }}</dd>
                </div>
                <div class="flex items-baseline justify-between gap-4 border-t border-mat-300 pt-2 text-xl font-semibold">
                    <dt>{{ __('order.summary.total') }}</dt>
                    <dd data-total x-text="money(books + deliveryCharge)">{{ Money::format($pricing->total($quantity)) }}</dd>
                </div>
            </dl>

            <div>
                <button type="submit" class="btn-primary w-full text-lg" x-bind:disabled="sending">
                    <span x-show="! sending">{{ __('order.submit') }}</span>
                    <span x-show="sending" x-cloak>{{ __('order.sending') }}</span>
                </button>
                <p class="mt-3 text-center">{{ __('order.submit_note') }}</p>
            </div>
        </form>
    </div>
</section>
