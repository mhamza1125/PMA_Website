@use('App\Enums\OrderStatus')
@use('App\Support\PhoneNumber')

@php
    $total = $counts->sum();
    $queue = [
        [null, 'All orders', 'Everything, newest first'],
        [OrderStatus::Pending, 'To confirm', 'Call the buyer'],
        [OrderStatus::Confirmed, 'To send', 'Pack and hand to the courier'],
        [OrderStatus::Dispatched, 'With the courier', 'Waiting for delivery'],
    ];
    $extra = array_filter(['from' => $filter->from, 'to' => $filter->to, 'printed' => $filter->printed, 'duplicates' => $filter->duplicates ?: null]);
    $chips = array_filter([
        'q' => $filter->search ? "Search: {$filter->search}" : null,
        'status' => $filter->status ? 'Status: '.$filter->status->label() : null,
        'from' => $filter->from ? "From {$filter->from}" : null,
        'to' => $filter->to ? "To {$filter->to}" : null,
        'printed' => $filter->printed ? ($filter->printed === 'yes' ? 'Slip printed' : 'Slip not printed') : null,
        'duplicates' => $filter->duplicates ? 'Possible duplicates' : null,
    ]);
@endphp

<x-layouts.admin title="Orders">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Orders</h1>
            <p class="text-forest/80">{{ number_format($total) }} {{ Str::plural('order', $total) }} so far</p>
        </div>
        <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto">
            <form method="post" action="{{ route('admin.orders.print') }}" target="_blank" class="grid">
                @csrf
                <input type="hidden" name="scope" value="unprinted">
                <button class="btn-secondary min-h-11 disabled:cursor-not-allowed disabled:opacity-50" @disabled($unprinted === 0)
                    title="Slips for every confirmed order that has no slip yet"><x-admin.icon name="print" /> New slips ({{ $unprinted }})</button>
            </form>
            @if ($orders->total())
                <a href="{{ route('admin.orders.export', $filter->parameters()) }}" class="btn-secondary min-h-11"><x-admin.icon name="download" /> Export CSV</a>
            @endif
        </div>
    </div>

    {{-- What needs doing. Delivered, cancelled and returned orders are in the status list below. --}}
    <nav class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Orders by status">
        @foreach ($queue as [$status, $label, $hint])
            <a href="{{ route('admin.orders.index', $status ? ['status' => $status->value] : []) }}" @if ($status ? $filter->status === $status : ! $chips) aria-current="true" @endif
                class="rounded-xl border border-line bg-white p-4 transition-colors hover:border-forest aria-[current]:border-forest aria-[current]:ring-2 aria-[current]:ring-forest">
                <span class="block font-semibold">{{ $label }}</span>
                <strong class="mt-1 block text-3xl font-bold tabular-nums">{{ number_format($status ? $counts[$status->value] ?? 0 : $total) }}</strong>
                <span class="block text-sm text-forest/80">{{ $hint }}</span>
            </a>
        @endforeach
    </nav>

    <form method="get" action="{{ route('admin.orders.index') }}" x-data="{ more: @js((bool) $extra) }" class="mt-6 rounded-xl border border-line bg-white p-3">
        <div class="flex flex-wrap gap-2">
            <label class="relative min-w-0 grow basis-72">
                <span class="sr-only">Search</span>
                <x-admin.icon name="search" class="pointer-events-none absolute start-3 top-1/2 -translate-y-1/2 text-forest/70" />
                <input type="search" name="q" value="{{ $filter->search }}" placeholder="Order number, name, phone or city" class="field-sm mt-0 min-h-11 ps-10">
            </label>
            <label class="basis-48 grow sm:grow-0">
                <span class="sr-only">Status</span>
                <select name="status" x-on:change="$el.form.requestSubmit()" class="field-sm mt-0 min-h-11">
                    <option value="">All statuses ({{ number_format($total) }})</option>
                    @foreach (OrderStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($filter->status === $status)>{{ $status->label() }} ({{ number_format($counts[$status->value] ?? 0) }})</option>
                    @endforeach
                </select>
            </label>
            <button type="button" x-on:click="more = ! more" x-bind:aria-expanded="more.toString()" class="btn-secondary min-h-11">
                <x-admin.icon name="filter" /> More filters
                @if ($extra)
                    <span class="rounded-full bg-forest px-2 text-sm text-white">{{ count($extra) }}</span>
                @endif
            </button>
            <button class="btn-primary min-h-11">Search</button>
        </div>

        <div x-show="more" x-cloak class="mt-3 grid gap-4 border-t border-line pt-3 sm:grid-cols-2 lg:grid-cols-4">
            <label class="text-sm font-semibold">Placed from <input type="date" name="from" value="{{ $filter->from }}" class="field-sm min-h-11 font-normal"></label>
            <label class="text-sm font-semibold">Placed until <input type="date" name="to" value="{{ $filter->to }}" class="field-sm min-h-11 font-normal"></label>
            <label class="text-sm font-semibold">Slip
                <select name="printed" class="field-sm min-h-11 font-normal">
                    <option value="">Printed or not</option>
                    <option value="no" @selected($filter->printed === 'no')>Not printed yet</option>
                    <option value="yes" @selected($filter->printed === 'yes')>Already printed</option>
                </select>
            </label>
            <label class="flex min-h-11 items-center gap-3 self-end">
                <input type="checkbox" name="duplicates" value="1" @checked($filter->duplicates) class="size-5 accent-forest"> Possible duplicates only
            </label>
        </div>
    </form>

    @if ($chips)
        <div class="mt-3 flex flex-wrap items-center gap-2">
            @foreach ($chips as $key => $label)
                <a href="{{ route('admin.orders.index', Arr::except($filter->parameters(), $key)) }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-forest bg-white ps-3 pe-2 text-sm hover:bg-mint" title="Remove this filter">
                    {{ $label }} <x-admin.icon name="close" class="size-4" />
                </a>
            @endforeach
            <a href="{{ route('admin.orders.index') }}" class="px-2 text-sm font-semibold underline underline-offset-4">Clear all</a>
        </div>
    @endif

    @if ($orders->isEmpty())
        <p class="mt-6 rounded-xl border border-line bg-white p-10 text-center">
            {{ $filter->parameters() ? 'No orders match this search. Change or clear the filters.' : 'No orders yet. New orders appear here as soon as they are placed.' }}
        </p>
    @else
        <div x-data="{ selected: 0, count() { this.selected = document.querySelectorAll('[name=\'orders[]\']:checked').length } }" x-on:change="count()" class="mt-4">
            {{-- Appears once orders are ticked. The checkboxes belong to this form. --}}
            <form id="print-selected" method="post" action="{{ route('admin.orders.print') }}" target="_blank" x-show="selected > 0" x-cloak
                class="on-dark sticky top-16 z-20 mb-3 flex flex-wrap items-center gap-3 rounded-xl bg-forest px-4 py-2 text-white lg:top-4">
                @csrf
                <span class="font-semibold"><span x-text="selected"></span> selected</span>
                <button class="ms-auto inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-lg bg-white px-4 font-semibold text-forest"><x-admin.icon name="print" /> Print slips</button>
                <button type="button" class="min-h-10 cursor-pointer px-2 underline" x-on:click="document.querySelectorAll('[name=\'orders[]\'], [data-all]').forEach((box) => (box.checked = false)); count()">Clear</button>
            </form>
            @error('orders')
                <p class="mb-3 font-semibold text-danger">{{ $message }}</p>
            @enderror

            <div class="overflow-hidden rounded-xl border border-line bg-white">
                <table class="w-full text-start">
                    <thead class="border-b border-line bg-paper text-sm max-md:hidden">
                        <tr class="*:px-4 *:py-3 *:text-start *:font-semibold">
                            <th class="w-10"><input type="checkbox" data-all aria-label="Select all orders on this page" class="size-5 accent-forest"
                                x-on:click="document.querySelectorAll('[name=\'orders[]\']').forEach((box) => (box.checked = $el.checked))"></th>
                            <th>Order</th>
                            <th>Buyer</th>
                            <th>City</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th>Slip</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($orders as $order)
                            {{-- The whole row opens the order. On phones each row becomes a small card. --}}
                            <tr class="relative grid grid-cols-[auto_1fr_auto] gap-x-3 px-4 py-3 hover:bg-mint/40 md:table-row md:p-0 md:*:px-4 md:*:py-3 md:*:align-middle">
                                <td class="relative z-10 row-span-3 pt-0.5 md:w-10"><input type="checkbox" name="orders[]" value="{{ $order->id }}" form="print-selected" aria-label="Select {{ $order->order_number }}" class="size-5 accent-forest"></td>
                                <td class="whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold underline-offset-4 after:absolute after:inset-0 hover:underline">{{ $order->order_number }}</a>
                                    <span class="block text-sm text-forest/80">{{ $order->created_at->local('j M, g:i a') }}</span>
                                </td>
                                <td class="col-start-2 min-w-0">
                                    <span class="block truncate font-semibold md:font-normal"><bdi>{{ $order->name }}</bdi></span>
                                    <span class="block text-sm whitespace-nowrap text-forest/80">{{ PhoneNumber::display($order->phone) }}</span>
                                </td>
                                <td class="col-start-2 text-sm md:text-base"><bdi>{{ $order->city }}</bdi></td>
                                <td class="col-start-3 row-start-1 text-end whitespace-nowrap tabular-nums">
                                    {{ $order->formattedTotal() }}
                                    <span class="block text-sm text-forest/80">{{ $order->quantity }} {{ Str::plural('copy', $order->quantity) }}</span>
                                </td>
                                <td class="col-start-3 row-span-2 row-start-2 justify-self-end md:justify-self-auto">
                                    <x-status-badge :status="$order->status" />
                                    @if ($order->duplicateOf)
                                        <span class="mt-1 flex items-center gap-1 text-sm font-semibold text-danger"><x-admin.icon name="warning" class="size-4" /> Duplicate of {{ $order->duplicateOf->order_number }}</span>
                                    @endif
                                </td>
                                <td class="text-sm whitespace-nowrap max-md:hidden">{{ $order->printed_at ? 'Printed '.$order->printed_at->local('j M') : 'Not printed' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    @endif
</x-layouts.admin>
