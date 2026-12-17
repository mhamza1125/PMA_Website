@use('App\Support\Contact')
@use('App\Support\Money')
@use('App\Support\Text')

@php
    $maxQuantity = config('site.order.max_quantity');
    $quantity = max(1, min((int) old('quantity', 1), $maxQuantity));
    $sameWhatsapp = old('form_token') === null || old('whatsapp_same') !== null;
    $messages = __('order.errors');
    $breakdownKey = $pricing->deliveryCharge > 0 ? 'order.breakdown' : 'order.breakdown_free';
    $breakdown = fn (int $copies) => Text::html($breakdownKey, [
        'book' => number_format($pricing->unitPrice).($copies > 1 ? " × {$copies}" : ''),
        'delivery' => number_format($pricing->deliveryCharge),
    ]);
    $form = [
        'quantity' => $quantity,
        'maxQuantity' => $maxQuantity,
        'city' => old('city', ''),
        'sameWhatsapp' => $sameWhatsapp,
        'moreOpen' => filled(old('email')) || filled(old('notes')) || $errors->hasAny(['email', 'notes']),
        'unitPrice' => $pricing->unitPrice,
        'deliveryCharge' => $pricing->deliveryCharge,
        'moneyFormat' => __('common.money'),
        'breakdownFormat' => __($breakdownKey),
        'sendError' => __('order.errors.send', ['phone' => Contact::phone()]),
        'pageExpired' => __('common.page_expired'),
    ];
    $formError = session('page_expired') ? __('common.page_expired') : ($errors->first('form') ?: ($errors->any() ? __('order.errors.heading') : null));
@endphp

<section class="hero" aria-labelledby="hero-title">
    <div class="shell hero-grid">
        <div class="hero-intro">
            <h1 id="hero-title" class="hero-title">{{ Text::html('home.hero.headline') }}</h1>
            <p class="hero-sub">{{ __('home.hero.sub') }}</p>

            <div class="hero-offer">
                <x-book-cover class="hero-cover" />

                <div class="hero-details">
                    <p class="hero-price"><span class="visually-hidden">{{ __('home.hero.total_price') }}: </span>{{ Text::bdi(Money::format($pricing->total(1))) }}</p>
                    <p class="hero-breakdown">{{ $breakdown(1) }}</p>

                    <ul class="hero-checks">
                        @foreach (__('home.hero.checks') as $check)
                            <li>
                                <svg viewBox="0 0 22 18" width="22" height="18" aria-hidden="true" focusable="false"><path d="M2 9.5 8 15.5 20 2.5" fill="none" stroke="currentColor" stroke-width="4" /></svg>
                                {{ $check }}
                            </li>
                        @endforeach
                    </ul>
                    <p class="hero-questions">{{ Text::html('home.hero.questions', ['phone' => Contact::phone()]) }}</p>

                    <p class="hero-note">{{ __('home.hero.mobile_note') }}</p>
                </div>
            </div>

            <a href="#order" class="button button-lime hero-order">{{ __('common.order_now') }}</a>
        </div>

        <div id="order" class="order-card" tabindex="-1">
            <h2 class="order-title">{{ __('order.title') }}</h2>

            <form method="post" action="{{ route('order.store') }}" novalidate
                x-data="orderForm(@js($form))" x-on:submit.prevent="submit" x-on:input="clear" x-on:focusout="check" class="order-form">
                @csrf
                <input type="hidden" name="form_token" value="{{ $formToken }}">

                {{-- Hidden from people. Robots that fill in every field give themselves away here. --}}
                <div class="trap" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div x-ref="formError" class="form-error" role="alert" tabindex="-1" @if (! $formError) hidden @endif>
                    <p x-ref="formErrorText">{{ $formError }}</p>
                </div>

                <x-order-field name="name" :label="__('order.fields.name')" :placeholder="__('order.fields.name_placeholder')"
                    autocomplete="name" maxlength="100" :required-message="$messages['name']" />

                <x-order-field name="phone" type="tel" :label="__('order.fields.phone')" :placeholder="__('order.fields.phone_placeholder')" ltr
                    autocomplete="tel" inputmode="numeric" maxlength="20" :required-message="$messages['phone']" :format-message="$messages['phone_format']" />

                <div class="field-whatsapp-same">
                    <label class="check">
                        <input type="checkbox" name="whatsapp_same" value="1" x-model="sameWhatsapp" @checked($sameWhatsapp)>
                        <span class="check-box" aria-hidden="true"><svg viewBox="0 0 16 14" width="16" height="14" focusable="false"><path d="M1.5 7.5 6 12 14.5 2" fill="none" stroke="currentColor" stroke-width="3" /></svg></span>
                        <span>{{ __('order.fields.whatsapp_same') }}</span>
                    </label>
                </div>

                <div class="field-whatsapp" x-show="! sameWhatsapp" @if ($sameWhatsapp) style="display: none" @endif>
                    <x-order-field name="whatsapp" type="tel" :label="__('order.fields.whatsapp')" :placeholder="__('order.fields.phone_placeholder')" ltr
                        inputmode="numeric" maxlength="20" x-bind:disabled="sameWhatsapp" :required-message="$messages['phone']" :format-message="$messages['whatsapp']" />
                </div>

                <x-order-field name="city" type="select" :label="__('order.fields.city')" x-model="city" :required-message="$messages['city']">
                    <option value="">{{ __('order.fields.city_choose') }}</option>
                    @foreach (__('cities') as $key => $city)
                        <option value="{{ $key }}" @selected(old('city') === $key)>{{ $city }}</option>
                    @endforeach
                    <option value="other" @selected(old('city') === 'other')>{{ __('order.fields.city_other_option') }}</option>
                </x-order-field>

                <x-order-field name="area" :label="__('order.fields.area')" :placeholder="__('order.fields.area_placeholder')"
                    maxlength="150" :required-message="$messages['area']" />

                <div class="field-city-other" x-show="city === 'other'" @if (old('city') !== 'other') style="display: none" @endif>
                    <x-order-field name="city_other" :label="__('order.fields.city_other')" maxlength="80" x-bind:disabled="city !== 'other'" :required-message="$messages['city_other']" />
                </div>

                <x-order-field name="address" :label="__('order.fields.address')" :placeholder="__('order.fields.address_placeholder')"
                    autocomplete="street-address" maxlength="255" :required-message="$messages['address']" />

                <x-order-field name="landmark" :label="__('order.fields.landmark')" :placeholder="__('order.fields.landmark_placeholder')"
                    maxlength="150" :required="false" />

                <div class="form-field field-quantity">
                    <label for="quantity" class="field-label">{{ __('order.fields.quantity') }}</label>
                    <div class="stepper">
                        <button type="button" class="stepper-button" x-on:click="step(-1)" x-bind:disabled="copies <= 1" @disabled($quantity <= 1) aria-label="{{ __('order.fields.fewer') }}">
                            <svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M0 10h20" stroke="currentColor" stroke-width="3" /></svg>
                        </button>
                        <input type="number" id="quantity" name="quantity" value="{{ $quantity }}" min="1" max="{{ $maxQuantity }}" step="1" inputmode="numeric" required
                            x-model="quantity" x-on:blur="quantity = copies" class="input stepper-input" @error('quantity') aria-invalid="true" aria-describedby="quantity-error" @enderror>
                        <button type="button" class="stepper-button" x-on:click="step(1)" x-bind:disabled="copies >= maxQuantity" aria-label="{{ __('order.fields.more') }}">
                            <svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M0 10h20M10 0v20" stroke="currentColor" stroke-width="3" /></svg>
                        </button>
                    </div>
                    <p id="quantity-error" class="field-error" @error('quantity') @else hidden @enderror>{{ $errors->first('quantity') }}</p>
                </div>

                <div class="field-more">
                    <button type="button" class="more-toggle" x-on:click="moreOpen = ! moreOpen" x-bind:aria-expanded="moreOpen.toString()" aria-expanded="false" aria-controls="more-fields"
                        @if ($form['moreOpen']) hidden @endif x-show="! moreOpen">{{ __('order.fields.more_details') }}</button>
                    <div id="more-fields" class="more-fields" x-show="moreOpen" @if (! $form['moreOpen']) x-cloak @endif>
                        <x-order-field name="email" type="email" :label="__('order.fields.email')" ltr autocomplete="email" maxlength="255" :required="false" :format-message="$messages['email']" />
                        <x-order-field name="notes" type="textarea" :label="__('order.fields.notes')" maxlength="1000" :required="false" />
                    </div>
                </div>

                <div class="order-total" aria-live="polite">
                    <p class="order-total-row">
                        <span class="order-total-label">{{ __('order.total') }}</span>
                        <span class="order-total-amount"><bdi x-text="money(total)">{{ Money::format($pricing->total($quantity)) }}</bdi></span>
                    </p>
                    <p class="order-breakdown" x-html="breakdown">{{ $breakdown($quantity) }}</p>
                </div>

                <div class="order-submit">
                    <button type="submit" class="button button-order submit-button" x-bind:disabled="sending" x-bind:aria-busy="sending.toString()">
                        <span x-show="! sending">{{ __('order.submit') }}</span>
                        <span x-show="sending" x-cloak>{{ __('order.sending') }}</span>
                    </button>
                    <p class="order-cod">
                        <strong>{{ __('order.cod') }}</strong>
                        <span>{{ __('order.call_first') }}</span>
                    </p>
                    <p class="order-mobile-note">{{ __('order.mobile_note') }}</p>
                </div>
            </form>
        </div>
    </div>
</section>
