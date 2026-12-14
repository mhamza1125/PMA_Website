<x-layouts.admin title="Log in">
    <div class="mx-auto mt-10 max-w-sm rounded-xl bg-white p-6 shadow">
        <img src="{{ asset('images/logo.svg') }}" alt="" class="size-12">
        <h1 class="mt-3 text-2xl">Log in</h1>
        <form method="post" action="{{ route('admin.login') }}" class="mt-5 space-y-4">
            @csrf
            <x-field name="email" type="email" label="Email" autocomplete="username" autofocus />
            <x-field name="password" type="password" label="Password" autocomplete="current-password" />
            <button class="btn-primary w-full">Log in</button>
        </form>
    </div>
</x-layouts.admin>
