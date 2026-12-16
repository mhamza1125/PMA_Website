@use('App\Enums\OrderStatus')
@use('App\Support\Money')
@use('App\Support\PhoneNumber')

<x-layouts.admin title="Orders">
    <h1 class="text-2xl">Orders</h1>

    <nav class="mt-4 flex flex-wrap gap-2" aria-label="Orders by status">
        @php($tab = 'rounded-md bg-white px-3 py-2 shadow-sm hover:bg-mint/50 aria-[current]:bg-forest aria-[current]:text-white')
        <a href="{{ route('admin.orders.index') }}" class="{{ $tab }}" @if (! $filter->status) aria-current="true" @endif>All <strong>{{ number_format($counts->sum()) }}</strong></a>
        @foreach (OrderStatus::cases() as $status)
            <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}" class="{{ $tab }}" @if ($filter->status === $status) aria-current="true" @endif>{{ $status->label() }} <strong>{{ number_format($counts[$status->value] ?? 0) }}</strong></a>
        @endforeach
    </nav>

    <form method="get" action="{{ route('admin.orders.index') }}" class="mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm">
        <label class="grow basis-56 text-sm">Order number, name, phone or city
            <input type="search" name="q" value="{{ $filter->search }}" class="field-sm">
        </label>
        <label class="text-sm">Status
            <select name="status" class="field-sm">
                <option value="">Any</option>
                @foreach (OrderStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($filter->status === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm">From <input type="date" name="from" value="{{ $filter->from }}" class="field-sm"></label>
        <label class="text-sm">To <input type="date" name="to" value="{{ $filter->to }}" class="field-sm"></label>
        <label class="text-sm">Slip
            <select name="printed" class="field-sm">
                <option value="">Any</option>
                <option value="no" @selected($filter->printed === 'no')>Not printed</option>
                <option value="yes" @selected($filter->printed === 'yes')>Printed</option>
            </select>
        </label>
        <label class="flex min-h-10 items-center gap-2 text-sm">
            <input type="checkbox" name="duplicates" value="1" @checked($filter->duplicates) class="size-5 accent-forest"> Duplicates only
        </label>
        <div class="flex gap-2">
            <button class="btn-secondary min-h-10 py-1.5">Search</button>
            @if ($filter->parameters())
                <a href="{{ route('admin.orders.index') }}" class="grid min-h-10 place-items-center px-2 text-forest underline">Clear</a>
            @endif
        </div>
    </form>

    @if ($orders->isEmpty())
        <p class="mt-6 rounded-xl bg-white p-8 text-center text-forest/80">
            {{ $filter->parameters() ? 'No orders match this search. Change or clear the filters.' : 'No orders yet. New orders appear here as soon as they are placed.' }}
        </p>
    @else
        {{-- The checkboxes in the table belong to the first form. --}}
        <div class="mt-4 flex flex-wrap items-center gap-3" x-data="{ selected: 0, count() { this.selected = document.querySelectorAll('[name=\'orders[]\']:checked').length } }" x-init="count()" x-on:change.window="count()">
            <form id="print-selected" method="post" action="{{ route('admin.orders.print') }}" target="_blank">
                @csrf
                <button class="btn-secondary disabled:cursor-not-allowed disabled:opacity-50" x-bind:disabled="selected === 0"><span>Print selected slips (<span x-text="selected">0</span>)</span></button>
            </form>
            <form method="post" action="{{ route('admin.orders.print') }}" target="_blank">
                @csrf
                <input type="hidden" name="scope" value="unprinted">
                <button class="btn-secondary disabled:cursor-not-allowed disabled:opacity-50" @disabled($unprinted === 0)>Print all confirmed, not printed yet ({{ $unprinted }})</button>
            </form>
            <a href="{{ route('admin.orders.export', $filter->parameters()) }}" class="btn-secondary">Export {{ number_format($orders->total()) }} {{ Str::plural('order', $orders->total()) }} to CSV</a>
            @error('orders')
                <p class="font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
            <table class="w-full text-start">
                <thead class="border-b border-slate-300 text-sm text-forest/80">
                    <tr class="*:px-3 *:py-2 *:text-start *:font-normal">
                        <th><input type="checkbox" aria-label="Select all orders on this page" class="size-5 accent-forest" x-data
                            x-on:click="document.querySelectorAll('[name=\'orders[]\']').forEach((box) => (box.checked = $el.checked))"></th>
                        <th>Order</th>
                        <th>Buyer</th>
                        <th>City</th>
                        <th>Copies</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Slip</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($orders as $order)
                        <tr class="align-top *:px-3 *:py-3 hover:bg-mint/50">
                            <td><input type="checkbox" name="orders[]" value="{{ $order->id }}" form="print-selected" aria-label="Select {{ $order->order_number }}" class="size-5 accent-forest"></td>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-forest underline underline-offset-2">{{ $order->order_number }}</a>
                                <span class="block text-sm text-forest/80">{{ $order->created_at->local('j M, g:i a') }}</span>
                                <span class="md:hidden"><x-status-badge :status="$order->status" /></span>
                            </td>
                            <td>
                                <span dir="auto">{{ $order->name }}</span>
                                <a href="tel:+{{ $order->phone }}" class="block text-sm whitespace-nowrap text-forest/80">{{ PhoneNumber::display($order->phone) }}</a>
                            </td>
                            <td dir="auto">{{ $order->city }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td class="whitespace-nowrap">{{ $order->formattedTotal() }}</td>
                            <td>
                                <x-status-badge :status="$order->status" />
                                @if ($order->duplicateOf)
                                    <span class="mt-1 block text-sm font-semibold text-red-700">Possible duplicate of {{ $order->duplicateOf->order_number }}</span>
                                @endif
                            </td>
                            <td class="text-sm whitespace-nowrap">{{ $order->printed_at ? 'Printed '.$order->printed_at->local('j M') : 'Not printed' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    @endif
</x-layouts.admin>
