<form method="post" action="{{ route('track.find') }}" class="space-y-6">
    @csrf
    @error('tracking', 'tracking')
        <p role="alert" class="rounded-control border border-danger bg-white p-4 font-semibold text-danger">{{ $message }}</p>
    @enderror
    <div class="grid gap-6 sm:grid-cols-2 sm:items-end">
        <x-field name="track_number" :label="__('tracking.number')" :hint="__('tracking.number_hint')" ltr autocomplete="off" maxlength="20" />
        <x-field name="track_phone" type="tel" :label="__('tracking.phone')" ltr autocomplete="tel" inputmode="tel" maxlength="20" />
    </div>
    <button type="submit" class="btn-secondary w-full sm:w-auto sm:px-10">{{ __('tracking.submit') }}</button>
</form>
