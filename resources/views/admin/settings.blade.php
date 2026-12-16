<x-layouts.admin title="Settings">
    <h1 class="text-3xl font-bold">Settings</h1>
    <p class="mt-1 text-forest/80">Changes apply to new orders only. Orders already placed keep their prices.</p>

    <form method="post" action="{{ route('admin.settings') }}" class="mt-6 max-w-2xl space-y-5" x-data="{ mode: @js(old('delivery_mode', $settings['delivery_mode'])) }">
        @csrf
        @method('put')

        <x-admin.card title="Price" note="Shown on the website in both languages.">
            <div class="mt-4 space-y-6">
                <x-field name="book_price" type="number" label="Book price (rupees)" :value="old('book_price', $settings['book_price'])" min="1" max="1000000" step="1" inputmode="numeric" />

                <fieldset>
                    <legend class="font-semibold">Delivery charge</legend>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach (['free' => 'Free delivery', 'fixed' => 'Fixed amount per order'] as $mode => $label)
                            <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-lg border border-line px-3 has-checked:border-forest has-checked:bg-mint/40">
                                <input type="radio" name="delivery_mode" value="{{ $mode }}" x-model="mode" class="size-5 accent-forest">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <div class="mt-4" x-show="mode === 'fixed'">
                        <x-field name="delivery_charge" type="number" label="Amount (rupees)" :value="old('delivery_charge', $settings['delivery_charge'] ?: '')" :required="false"
                            x-bind:required="mode === 'fixed'" x-bind:disabled="mode !== 'fixed'" min="1" max="100000" step="1" inputmode="numeric" />
                    </div>
                </fieldset>
            </div>
        </x-admin.card>

        <x-admin.card title="Advertising">
            <div class="mt-4">
                <x-field name="meta_pixel_id" label="Meta Pixel ID" hint="Leave empty to switch Meta tracking off." :value="old('meta_pixel_id', $settings['meta_pixel_id'])" optional inputmode="numeric" maxlength="20" />
            </div>
        </x-admin.card>

        <button class="btn-primary">Save settings</button>
    </form>
</x-layouts.admin>
