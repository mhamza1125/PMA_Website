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

<section id="order" class="on-dark bg-forest pb-16 lg:pb-24">
    <div class="wrap">
        <div class="border-t border-white/15 pt-16 lg:pt-20">
            <div class="mx-auto max-w-4xl text-center text-white">
                <h2 class="title-2">{{ __('order.title') }}</h2>
                <p class="mt-3">{{ __('order.intro') }}</p>
                <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2">
                    @foreach (__('order.promises') as $promise)
                        <li class="flex items-center gap-2 font-semibold">
                            <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-leaf" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.500 4.500 4.500L19 7.500" /></svg>
                            {{ $promise }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <form method="post" action="{{ route('order.store') }}" x-data="orderForm(@js($form))" x-on:submit="submit" x-on:input="clear" x-on:change="check"
                class="on-light relative mx-auto mt-10 grid max-w-3xl gap-x-5 gap-y-5 rounded-card bg-white p-5 shadow-soft sm:grid-cols-2 sm:p-8">
                @csrf
                <input type="hidden" name="form_token" value="{{ $formToken }}">

                @if ($errors->any() || session('page_expired'))
                    <div x-ref="errors" tabindex="-1" role="alert" class="rounded-control border border-danger p-4 sm:col-span-2">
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

                <x-field name="phone" type="tel" :label="__('order.fields.phone')" :placeholder="__('order.fields.phone_placeholder')" ltr autocomplete="tel" inputmode="tel" maxlength="20"
                    :data-required="$messages['phone']" :data-format="$messages['phone_format']" />

                <div class="sm:col-span-2 sm:-mt-2">
                    <label class="flex min-h-12 cursor-pointer items-center gap-3">
                        <input type="checkbox" name="whatsapp_same" value="1" x-model="sameWhatsapp" @checked($sameWhatsapp) class="size-6 shrink-0 accent-forest">
                        {{ __('order.fields.whatsapp_same') }}
                    </label>
                    <div x-show="! sameWhatsapp" x-cloak class="mt-3 sm:w-[calc(50%-0.625rem)]">
                        <x-field name="whatsapp" type="tel" :label="__('order.fields.whatsapp')" :placeholder="__('order.fields.phone_placeholder')" optional ltr inputmode="tel" maxlength="20" x-bind:disabled="sameWhatsapp" :data-format="$messages['whatsapp']" />
                    </div>
                </div>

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

                <x-field name="area" :label="__('order.fields.area')" :placeholder="__('order.fields.area_placeholder')" maxlength="150" :data-required="$messages['area']" />

                <div class="sm:col-span-2">
                    <x-field name="address" :label="__('order.fields.address')" :placeholder="__('order.fields.address_placeholder')" autocomplete="street-address" maxlength="255" :data-required="$messages['address']" />
                </div>

                <x-field name="landmark" :label="__('order.fields.landmark')" :placeholder="__('order.fields.landmark_placeholder')" optional maxlength="150" />

                <div>
                    <label for="quantity" class="font-semibold">{{ __('order.fields.quantity') }}</label>
                    <div class="mt-2 flex gap-2">
                        @foreach ([-1 => 'fewer', 1 => 'more'] as $change => $name)
                            <button type="button" x-on:click="step({{ $change }})" x-bind:disabled="copies === {{ $change < 0 ? 1 : $maxQuantity }}" aria-label="{{ __("order.fields.{$name}") }}"
                                @class(['grid w-12 shrink-0 cursor-pointer place-items-center rounded-control border border-forest transition-colors hover:bg-mint disabled:cursor-default disabled:border-line disabled:bg-paper', 'order-last' => $change > 0])>
                                <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="{{ $change < 0 ? 'M5 12h14' : 'M12 5v14M5 12h14' }}" /></svg>
                            </button>
                        @endforeach
                        <input type="number" id="quantity" name="quantity" value="{{ $quantity }}" min="1" max="{{ $maxQuantity }}" step="1" inputmode="numeric" required x-model="quantity" x-on:blur="quantity = copies"
                            class="field numeral mt-0 min-w-0 grow [appearance:textfield] text-center text-xl font-semibold tabular-nums [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                    @error('quantity')
                        <p id="quantity-error" class="mt-2 font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Optional extras stay folded away unless the buyer used them. --}}
                <details class="group sm:col-span-2" @if (old('email') || old('notes') || $errors->hasAny(['email', 'notes'])) open @endif>
                    <summary class="inline-flex min-h-12 cursor-pointer list-none items-center gap-2 font-semibold [&::-webkit-details-marker]:hidden">
                        <svg viewBox="0 0 24 24" class="size-5 text-leaf transition-transform group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                        {{ __('order.fields.more_details') }} <span class="font-normal">({{ __('order.optional') }})</span>
                    </summary>
                    <div class="mt-3 grid gap-5 sm:grid-cols-2">
                        <x-field name="email" type="email" :label="__('order.fields.email')" :placeholder="__('order.fields.email_placeholder')" optional ltr autocomplete="email" maxlength="255" :data-format="$messages['email']" />
                        <x-field name="notes" type="textarea" :label="__('order.fields.notes')" optional maxlength="1000" />
                    </div>
                </details>

                <div class="grid gap-4 border-t border-line pt-5 sm:col-span-2 sm:grid-cols-2 sm:items-center" aria-live="polite">
                    <div class="tabular-nums">
                        <p class="flex items-center justify-between gap-3 rounded-control bg-lime px-4 py-2 font-bold">
                            <span>{{ __('order.summary.total') }}</span>
                            <span data-total class="shrink-0 text-xl whitespace-nowrap sm:text-2xl" x-text="money(books + deliveryCharge)">{{ Money::format($pricing->total($quantity)) }}</span>
                        </p>
                        <p class="small mt-2">
                            <span class="ltr inline-block">(<span x-text="copies">{{ $quantity }}</span> × {{ number_format($pricing->unitPrice) }})</span>
                            {{ __('order.summary.books') }} +
                            {{ $pricing->deliveryCharge > 0 ? __('order.summary.delivery').' '.Money::format($pricing->deliveryCharge) : __('order.summary.free') }}
                        </p>
                    </div>
                    <div>
                        <button type="submit" class="btn-order w-full" x-bind:disabled="sending">
                            <span x-show="! sending">{{ __('order.submit') }}</span>
                            <span x-show="sending" x-cloak>{{ __('order.sending') }}</span>
                        </button>
                        <p class="small mt-2 flex items-center justify-center gap-2 font-semibold"><x-cash-icon class="size-5 text-leaf" /> {{ __('home.hero.cod') }}</p>
                    </div>
                </div>
            </form>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-x-4 gap-y-3 text-white">
                <p>{{ __('order.questions') }}</p>
                <x-contact-links />
            </div>
        </div>
    </div>
</section>
