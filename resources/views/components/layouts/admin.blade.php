@props(['title'])
@use('App\Enums\OrderStatus')

@php
    $pending = auth()->check() ? \App\Models\Order::where('status', OrderStatus::Pending)->count() : 0;
    $menu = [
        ['admin.orders.index', 'admin.orders.*', 'Orders', 'orders'],
        ['admin.settings', 'admin.settings', 'Settings', 'settings'],
        ['admin.password', 'admin.password', 'Password', 'password'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-paper">
    @auth
        <div x-data="{ menu: false }" x-on:keydown.escape="menu = false" class="lg:flex">
            {{-- Phones and tablets: a bar with a menu button. --}}
            <header class="on-dark sticky top-0 z-30 flex h-14 items-center gap-3 bg-forest px-3 text-white lg:hidden">
                <button type="button" x-on:click="menu = true" aria-label="Open menu" class="grid size-11 cursor-pointer place-items-center rounded-lg hover:bg-white/10">
                    <x-admin.icon name="menu" class="size-6" />
                </button>
                <span class="font-semibold">{{ $title }}</span>
            </header>
            <div x-show="menu" x-cloak x-transition.opacity x-on:click="menu = false" class="fixed inset-0 z-40 bg-forest/60 lg:hidden"></div>

            <aside x-bind:class="menu ? 'translate-x-0' : '-translate-x-full'"
                class="on-dark fixed inset-y-0 start-0 z-50 flex w-64 -translate-x-full flex-col bg-forest text-white transition-transform lg:sticky lg:top-0 lg:h-dvh lg:translate-x-0 lg:transition-none">
                <div class="flex items-center gap-3 px-5 py-5">
                    <img src="{{ asset('images/logo.svg') }}" alt="" class="size-10">
                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ trans('book.business', [], 'en') }}</p>
                        <p class="text-sm text-white/80">Admin</p>
                    </div>
                    <button type="button" x-on:click="menu = false" aria-label="Close menu" class="ms-auto grid size-10 cursor-pointer place-items-center rounded-lg hover:bg-white/10 lg:hidden">
                        <x-admin.icon name="close" />
                    </button>
                </div>

                <nav class="grid gap-1 px-3" aria-label="Admin">
                    @foreach ($menu as [$route, $pattern, $label, $icon])
                        <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                            class="flex min-h-11 items-center gap-3 rounded-lg px-3 hover:bg-white/10 aria-[current]:bg-white aria-[current]:font-semibold aria-[current]:text-forest">
                            <x-admin.icon :name="$icon" />
                            {{ $label }}
                            @if ($icon === 'orders' && $pending)
                                <span class="ms-auto rounded-full bg-amber-300 px-2 text-sm font-semibold text-forest" title="Waiting for a call">{{ $pending }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto grid gap-1 border-t border-white/15 px-3 py-4">
                    <a href="{{ \App\Support\Locale::home('ur') }}" target="_blank" class="flex min-h-11 items-center gap-3 rounded-lg px-3 hover:bg-white/10">
                        <x-admin.icon name="site" /> View the website
                    </a>
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="flex min-h-11 w-full cursor-pointer items-center gap-3 rounded-lg px-3 text-start hover:bg-white/10">
                            <x-admin.icon name="logout" /> Log out
                        </button>
                    </form>
                </div>
            </aside>

            <main class="min-w-0 flex-1 px-4 py-6 lg:px-10 lg:py-10">
                <div class="mx-auto max-w-6xl">
                    <x-admin.flash />
                    {{ $slot }}
                </div>
            </main>
        </div>
    @else
        <main class="grid min-h-dvh place-items-center px-4 py-10">
            <div class="w-full max-w-sm">
                <x-admin.flash />
                {{ $slot }}
            </div>
        </main>
    @endauth
</body>
</html>
