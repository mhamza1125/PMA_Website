<form method="post" action="{{ route('track.find') }}" class="space-y-5">
    @csrf
    @error('tracking', 'tracking')
        <p role="alert" class="rounded-md border-s-4 border-red-700 bg-red-50 p-4 font-semibold text-red-800">{{ $message }}</p>
    @enderror
    <div class="grid gap-5 sm:grid-cols-2 sm:items-end">
        <x-field name="track_number" :label="__('tracking.number')" :hint="__('tracking.number_hint')" ltr autocomplete="off" maxlength="20" />
        <x-field name="track_phone" type="tel" :label="__('tracking.phone')" ltr autocomplete="tel" inputmode="tel" maxlength="20" />
    </div>
    <button type="submit" class="btn-secondary w-full sm:w-auto sm:px-10">{{ __('tracking.submit') }}</button>
</form>
