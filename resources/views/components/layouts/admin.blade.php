@props(['title'])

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
<body class="min-h-dvh bg-bench">
    @auth
        <header class="bg-mat-900 text-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-1 gap-y-1 px-4 py-2">
                <img src="{{ asset('images/logo.svg') }}" alt="" class="me-3 size-9">
                <nav class="flex grow flex-wrap items-center gap-1" aria-label="Admin">
                    @foreach (['admin.orders.index' => 'Orders', 'admin.settings' => 'Settings', 'admin.password' => 'Password'] as $route => $label)
                        <a href="{{ route($route) }}" @if (request()->routeIs($route === 'admin.orders.index' ? 'admin.orders.*' : $route)) aria-current="page" @endif
                            class="rounded px-3 py-2 hover:bg-white/10 aria-[current]:bg-white/15 aria-[current]:font-semibold">{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('home') }}" target="_blank" class="rounded px-3 py-2 hover:bg-white/10">View site</a>
                </nav>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="cursor-pointer rounded px-3 py-2 hover:bg-white/10">Log out</button>
                </form>
            </div>
        </header>
    @endauth

    <main class="mx-auto max-w-7xl px-4 py-6">
        @foreach (['success' => 'border-green-700 bg-green-50', 'error' => 'border-red-700 bg-red-50'] as $type => $colors)
            @if (session($type))
                <p role="status" class="mb-5 rounded-md border-s-4 p-4 {{ $colors }}">{{ session($type) }}</p>
            @endif
        @endforeach
        @if (session('page_expired'))
            <p role="status" class="mb-5 rounded-md border-s-4 border-red-700 bg-red-50 p-4">The page was open for too long. Please send the form again.</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
