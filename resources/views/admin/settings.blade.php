<x-layouts.admin title="Settings">
    <div class="max-w-xl rounded-xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl">Settings</h1>
        <p class="mt-1 text-forest/80">Changes apply to new orders only. Orders already placed keep their prices.</p>

        <form method="post" action="{{ route('admin.settings') }}" class="mt-6 space-y-6" x-data="{ mode: @js(old('delivery_mode', $settings['delivery_mode'])) }">
            @csrf
            @method('put')

            <x-field name="book_price" type="number" label="Book price (rupees)" :value="old('book_price', $settings['book_price'])" min="1" max="1000000" step="1" inputmode="numeric" />

            <fieldset>
                <legend class="font-semibold">Delivery charge</legend>
                @foreach (['free' => 'Free delivery', 'fixed' => 'Fixed amount per order'] as $mode => $label)
                    <label class="mt-2 flex items-center gap-3">
                        <input type="radio" name="delivery_mode" value="{{ $mode }}" x-model="mode" class="size-5 accent-forest">
                        {{ $label }}
                    </label>
                @endforeach
                <div class="mt-3" x-show="mode === 'fixed'">
                    <x-field name="delivery_charge" type="number" label="Amount (rupees)" :value="old('delivery_charge', $settings['delivery_charge'] ?: '')" :required="false"
                        x-bind:required="mode === 'fixed'" x-bind:disabled="mode !== 'fixed'" min="1" max="100000" step="1" inputmode="numeric" />
                </div>
            </fieldset>

            <x-field name="meta_pixel_id" label="Meta Pixel ID" hint="Leave empty to switch Meta tracking off." :value="old('meta_pixel_id', $settings['meta_pixel_id'])" optional inputmode="numeric" maxlength="20" />

            <button class="btn-primary">Save settings</button>
        </form>
    </div>
</x-layouts.admin>
