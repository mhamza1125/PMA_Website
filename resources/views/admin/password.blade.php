<x-layouts.admin title="Change password">
    <h1 class="text-3xl font-bold">Change password</h1>
    <x-admin.card class="mt-6 max-w-md">
        <form method="post" action="{{ route('admin.password') }}" class="space-y-4">
            @csrf
            @method('put')
            <x-field name="current_password" type="password" label="Current password" autocomplete="current-password" />
            <x-field name="password" type="password" label="New password" hint="At least 10 characters" autocomplete="new-password" />
            <x-field name="password_confirmation" type="password" label="New password again" autocomplete="new-password" />
            <button class="btn-primary">Change password</button>
        </form>
    </x-admin.card>
</x-layouts.admin>
