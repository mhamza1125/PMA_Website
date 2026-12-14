@use('App\Support\PhoneNumber')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Order slips</title>
    @vite('resources/css/app.css')
    <style>
        @page { size: A4 portrait; margin: 0; }
        .sheet { width: 210mm; height: 296mm; margin: 0 auto; background: #fff; overflow: hidden; break-after: page; }
        .sheet:last-child { break-after: auto; }
        .slip { height: 98.6mm; padding: 6mm 12mm; display: flex; flex-direction: column; overflow: hidden; }
        .slip + .slip { border-top: 1px dashed #000; }
        .slip dl { display: grid; grid-template-columns: 22mm 1fr; gap: .5mm 4mm; font-size: 12pt; line-height: 1.45; }
        .slip dt { font-size: 10pt; color: #333; padding-top: .5mm; }
        .slip dd { text-align: left; overflow-wrap: anywhere; }
        .slip :is(.name, .address) { line-height: 1.75; }
        .slip .address.long { font-size: 10pt; line-height: 1.5; }
        @media screen { body { background: #e9eef2; } .sheet { margin-block: 6mm; box-shadow: 0 2px 10px rgb(0 0 0 / .2); } }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body>
    <div class="no-print flex flex-wrap items-center justify-center gap-3 bg-mat-900 p-3 text-white">
        <button type="button" class="btn-primary" onclick="window.print()">Print</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Back to orders</a>
        <p>{{ $orders->count() }} {{ Str::plural('slip', $orders->count()) }}, 3 per A4 page. In the print window choose A4, scale 100% and no headers or footers.</p>
    </div>

    @foreach ($orders->chunk(3) as $sheet)
        <div class="sheet">
            @foreach ($sheet as $order)
                <article class="slip">
                    <header class="flex items-center justify-between gap-4 border-b border-black pb-[2mm]">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.svg') }}" alt="" class="h-[12mm] w-auto">
                            <strong class="text-lg">{{ $book['business'] }}</strong>
                        </div>
                        <div class="text-right">
                            <strong class="block font-display text-2xl leading-tight">{{ $order->order_number }}</strong>
                            <span class="text-sm">{{ $order->created_at->local('j M Y') }}</span>
                        </div>
                    </header>
                    <dl class="mt-[2mm] grow content-start">
                        <dt>Name</dt>
                        <dd class="name font-semibold" dir="auto">{{ $order->name }}</dd>
                        <dt>Phone</dt>
                        <dd class="font-semibold">{{ PhoneNumber::display($order->phone) }}</dd>
                        <dt>City</dt>
                        <dd class="font-semibold" dir="auto">{{ $order->city }}</dd>
                        <dt>Address</dt>
                        <dd @class(['address', 'long' => mb_strlen($order->fullAddress()) > 160]) dir="auto">{{ $order->streetAddress() }}</dd>
                    </dl>
                    <footer class="flex items-center justify-between gap-4 border-2 border-black px-[4mm] py-[1.5mm]">
                        <span>Copies: <strong>{{ $order->quantity }}</strong></span>
                        <span class="text-lg">Cash to collect: <strong class="font-display text-2xl">{{ $order->formattedTotal() }}</strong></span>
                    </footer>
                </article>
            @endforeach
        </div>
    @endforeach

    @if (session('print_now'))
        <script>
            window.addEventListener('load', () => document.fonts.ready.then(() => window.print()));
        </script>
    @endif
</body>
</html>
