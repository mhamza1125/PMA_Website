<x-layouts.admin title="Log in">
    <x-admin.card class="p-6 sm:p-8">
        <img src="{{ asset('images/logo.svg') }}" alt="" class="size-12">
        <h1 class="mt-4 text-2xl font-bold">Admin log in</h1>
        <p class="text-forest/80">{{ trans('book.business', [], 'en') }}</p>
        <form method="post" action="{{ route('admin.login') }}" class="mt-6 space-y-4">
            @csrf
            <x-field name="email" type="email" label="Email" autocomplete="username" autofocus />
            <x-field name="password" type="password" label="Password" autocomplete="current-password" />
            <button class="btn-primary w-full">Log in</button>
        </form>
    </x-admin.card>
</x-layouts.admin>
