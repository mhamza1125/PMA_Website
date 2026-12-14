<x-layouts.admin title="Change password">
    <div class="max-w-md rounded-xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl">Change password</h1>
        <form method="post" action="{{ route('admin.password') }}" class="mt-5 space-y-4">
            @csrf
            @method('put')
            <x-field name="current_password" type="password" label="Current password" autocomplete="current-password" />
            <x-field name="password" type="password" label="New password" hint="At least 10 characters" autocomplete="new-password" />
            <x-field name="password_confirmation" type="password" label="New password again" autocomplete="new-password" />
            <button class="btn-primary">Change password</button>
        </form>
    </div>
</x-layouts.admin>
