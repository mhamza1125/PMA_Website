@use('App\Support\Money')

@php
    $maxQuantity = config('site.order.max_quantity');
    $quantity = max(1, min((int) old('quantity', 1), $maxQuantity));
    $sameWhatsapp = old('form_token') === null || old('whatsapp_same') !== null;
    $messages = __('order.errors');
    $form = [
        'quantity' => $quantity,
        'maxQuantity' => $maxQuantity,
        'city' => old('city', ''),
        'sameWhatsapp' => $sameWhatsapp,
        'unitPrice' => $pricing->unitPrice,
        'deliveryCharge' => $pricing->deliveryCharge,
        'moneyFormat' => __('common.money'),
    ];
@endphp

<section id="order" class="section on-dark bg-forest">
    <div class="wrap grid gap-x-8 gap-y-10 lg:grid-cols-12">
        <div class="self-start text-white lg:sticky lg:top-28 lg:col-span-5 lg:pe-8">
            <x-section-heading :title="__('order.title')" :intro="__('order.intro')" />
            <ul class="mt-8 grid gap-4">
                @foreach (__('order.promises') as $promise)
                    <li class="flex gap-4 border-t border-leaf pt-4">
                        <svg viewBox="0 0 24 24" class="mt-0.5 size-6 shrink-0 text-leaf" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.500 4.500 4.500L19 7.500" /></svg>
                        {{ $promise }}
                    </li>
                @endforeach
            </ul>
            <div class="mt-10 max-lg:hidden">
                <p>{{ __('order.questions') }}</p>
                <x-contact-links class="mt-4" />
            </div>
        </div>

        <form method="post" action="{{ route('order.store') }}" x-data="orderForm(@js($form))" x-on:submit="submit" x-on:input="clear" x-on:change="check"
            class="on-light relative space-y-6 rounded-card bg-white p-5 shadow-soft sm:p-10 lg:col-span-7">
            @csrf
            <input type="hidden" name="form_token" value="{{ $formToken }}">

            @if ($errors->any() || session('page_expired'))
                <div x-ref="errors" tabindex="-1" role="alert" class="rounded-control border border-danger p-4">
                    <p class="font-semibold text-danger">{{ __('order.errors.heading') }}</p>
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

            <x-field name="name" :label="__('order.fields.name')" autocomplete="name" maxlength="100" :data-required="$messages['name']" />

            <x-field name="phone" type="tel" :label="__('order.fields.phone')" :hint="__('order.fields.phone_hint')" ltr autocomplete="tel" inputmode="tel" maxlength="20"
                :data-required="$messages['phone']" :data-format="$messages['phone_format']" />

            <div>
                <label class="flex min-h-12 cursor-pointer items-center gap-3">
                    <input type="checkbox" name="whatsapp_same" value="1" x-model="sameWhatsapp" @checked($sameWhatsapp) class="size-6 shrink-0 accent-forest">
                    {{ __('order.fields.whatsapp_same') }}
                </label>
                <div x-show="! sameWhatsapp" x-cloak class="mt-4">
                    <x-field name="whatsapp" type="tel" :label="__('order.fields.whatsapp')" optional ltr inputmode="tel" maxlength="20" x-bind:disabled="sameWhatsapp" :data-format="$messages['whatsapp']" />
                </div>
            </div>

            <x-field name="email" type="email" :label="__('order.fields.email')" :hint="__('order.fields.email_hint')" optional ltr autocomplete="email" maxlength="255" :data-format="$messages['email']" />

            <x-field name="city" type="select" :label="__('order.fields.city')" x-model="city" :data-required="$messages['city']">
                <option value="">{{ __('order.fields.city_choose') }}</option>
                @foreach (__('cities') as $key => $city)
                    <option value="{{ $key }}" @selected(old('city') === $key)>{{ $city }}</option>
                @endforeach
                <option value="other" @selected(old('city') === 'other')>{{ __('order.fields.city_other_option') }}</option>
            </x-field>

            <div x-show="city === 'other'" x-cloak>
                <x-field name="city_other" :label="__('order.fields.city_other')" :required="false" x-bind:required="city === 'other'" maxlength="80" :data-required="$messages['city_other']" />
            </div>

            <x-field name="area" :label="__('order.fields.area')" :hint="__('order.fields.area_hint')" maxlength="150" :data-required="$messages['area']" />
            <x-field name="address" :label="__('order.fields.address')" :hint="__('order.fields.address_hint')" autocomplete="street-address" maxlength="255" :data-required="$messages['address']" />
            <x-field name="landmark" :label="__('order.fields.landmark')" :hint="__('order.fields.landmark_hint')" optional maxlength="150" />

            <div>
                <label for="quantity" class="font-semibold">{{ __('order.fields.quantity') }}</label>
                <div class="mt-2 flex gap-2">
                    @foreach ([-1 => 'fewer', 1 => 'more'] as $change => $name)
                        <button type="button" x-on:click="step({{ $change }})" x-bind:disabled="copies === {{ $change < 0 ? 1 : $maxQuantity }}" aria-label="{{ __("order.fields.{$name}") }}"
                            @class(['grid size-[52px] shrink-0 cursor-pointer place-items-center rounded-control border border-forest transition-colors hover:bg-mint disabled:cursor-default disabled:border-line disabled:bg-paper', 'order-last' => $change > 0])>
                            <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="{{ $change < 0 ? 'M5 12h14' : 'M12 5v14M5 12h14' }}" /></svg>
                        </button>
                    @endforeach
                    <input type="number" id="quantity" name="quantity" value="{{ $quantity }}" min="1" max="{{ $maxQuantity }}" step="1" inputmode="numeric" required x-model="quantity" x-on:blur="quantity = copies"
                        class="field numeral max-w-24 [appearance:textfield] text-center text-xl font-semibold tabular-nums [&::-webkit-inner-spin-button]:appearance-none">
                </div>
                @error('quantity')
                    <p id="quantity-error" class="mt-2 font-semibold text-danger">{{ $message }}</p>
                @enderror
            </div>

            <x-field name="notes" type="textarea" :label="__('order.fields.notes')" optional maxlength="1000" />

            <dl class="rounded-card border border-line bg-paper p-2 tabular-nums" aria-live="polite">
                <div class="flex justify-between gap-4 px-3 py-2">
                    <dt>{{ __('order.summary.books') }} <span class="ltr inline-block">(<span x-text="copies">{{ $quantity }}</span> × {{ number_format($pricing->unitPrice) }})</span></dt>
                    <dd x-text="money(books)">{{ Money::format($quantity * $pricing->unitPrice) }}</dd>
                </div>
                <div class="flex justify-between gap-4 px-3 py-2">
                    <dt>{{ __('order.summary.delivery') }}</dt>
                    <dd>{{ $pricing->deliveryCharge > 0 ? Money::format($pricing->deliveryCharge) : __('order.summary.free') }}</dd>
                </div>
                <div class="mt-1 flex flex-wrap items-center justify-between gap-x-4 rounded-lg bg-lime px-3 py-3 font-bold">
                    <dt>{{ __('order.summary.total') }}</dt>
                    <dd data-total class="ms-auto text-xl sm:text-2xl" x-text="money(books + deliveryCharge)">{{ Money::format($pricing->total($quantity)) }}</dd>
                </div>
            </dl>

            <div>
                <button type="submit" class="btn-order w-full" x-bind:disabled="sending">
                    <span x-show="! sending">{{ __('order.submit') }}</span>
                    <span x-show="sending" x-cloak>{{ __('order.sending') }}</span>
                </button>
                <p class="mt-4 flex items-center justify-center gap-3 font-semibold"><x-cash-icon class="text-leaf" /> {{ __('home.hero.cod') }}</p>
            </div>
        </form>
    </div>
</section>
