@use('App\Enums\CancelReason')
@use('App\Enums\OrderStatus')
@use('App\Support\PhoneNumber')

@php
    $next = collect($order->status->next());
    $closed = in_array($order->status, [OrderStatus::Delivered, OrderStatus::Cancelled, OrderStatus::Returned], true);
    // The usual next step gets the big button; going back a step is a smaller one.
    $usual = $closed ? null : $next->first();
    $others = $next->reject(fn ($status) => $status === $usual || $status === OrderStatus::Cancelled);
    $flow = [OrderStatus::Pending, OrderStatus::Confirmed, OrderStatus::Dispatched, OrderStatus::Delivered];
    $reached = array_search($order->status, $flow, true);
    $help = [
        'pending' => 'Call the buyer to confirm the order and the address.',
        'confirmed' => 'Pack the book, print the slip and hand it to the courier.',
        'dispatched' => 'The courier has it. Mark it delivered once the cash is collected.',
        'delivered' => 'Done. The buyer has the book and has paid.',
        'cancelled' => 'This order will not be sent.',
        'returned' => 'The book came back. It was not paid for.',
    ][$order->status->value];
@endphp

<x-layouts.admin :title="$order->order_number">
    <a href="{{ url()->previous() !== url()->current() && str_contains(url()->previous(), '/admin/orders') ? url()->previous() : route('admin.orders.index') }}" class="inline-flex min-h-10 items-center gap-1 font-semibold hover:underline">
        <x-admin.icon name="back" /> All orders
    </a>

    <div class="mt-2 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-bold tabular-nums">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
                @if ($order->cancel_reason)
                    <span class="font-semibold">{{ $order->cancel_reason->label() }}</span>
                @endif
            </div>
            <p class="mt-1 text-forest/80">Placed {{ $order->created_at->local() }}</p>
        </div>
        <div class="grid w-full grid-cols-3 gap-2 sm:flex sm:w-auto sm:flex-wrap">
            <a href="tel:+{{ $order->phone }}" class="btn-secondary min-h-11 px-3"><x-admin.icon name="phone" /> Call<span class="max-sm:hidden"> {{ PhoneNumber::display($order->phone) }}</span></a>
            <a href="{{ $order->whatsappConfirmationUrl() }}" target="_blank" rel="noopener" class="btn-secondary min-h-11 px-3"><x-admin.icon name="chat" /> WhatsApp<span class="max-sm:hidden"> confirmation message</span></a>
            <form method="post" action="{{ route('admin.orders.print') }}" target="_blank">
                @csrf
                <input type="hidden" name="orders[]" value="{{ $order->id }}">
                <button class="btn-secondary min-h-11 w-full px-3" title="{{ $order->printed_at ? 'Last printed '.$order->printed_at->local() : 'Not printed yet' }}"><x-admin.icon name="print" /> {{ $order->printed_at ? 'Reprint' : 'Print' }}<span class="max-sm:hidden"> slip</span></button>
            </form>
        </div>
    </div>

    @if ($order->duplicateOf || $order->duplicates->isNotEmpty())
        <p class="mt-5 flex gap-3 rounded-xl border border-danger bg-white p-4">
            <x-admin.icon name="warning" class="mt-0.5 text-danger" />
            <span>
                <strong>Possible duplicate.</strong> The same phone number also placed
                @foreach (collect([$order->duplicateOf])->filter()->concat($order->duplicates) as $other)
                    <a href="{{ route('admin.orders.show', $other) }}" class="font-semibold underline">{{ $other->order_number }}</a>
                    ({{ Str::lcfirst($other->status->label()) }}){{ $loop->last ? '.' : ',' }}
                @endforeach
            </span>
        </p>
    @endif

    {{-- Where the order is now, and the one button that moves it on. --}}
    <x-admin.card class="mt-5">
        <ol class="grid grid-cols-4 gap-2" aria-label="Progress">
            @foreach ($flow as $step)
                @php($done = $reached !== false && $loop->index <= $reached)
                <li class="text-sm">
                    <span @class(['block h-1.5 rounded-full', 'bg-leaf' => $done, 'bg-line' => ! $done])></span>
                    <span @class(['mt-2 block', 'font-semibold' => $order->status === $step, 'text-forest/70' => ! $done])>{{ $step->label() }}</span>
                </li>
            @endforeach
        </ol>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
            <p class="font-semibold">{{ $help }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($usual ? [$usual, ...$others] : $others as $status)
                    <form method="post" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('patch')
                        <input type="hidden" name="status" value="{{ $status->value }}">
                        <button class="{{ $status === $usual ? 'btn-primary' : 'btn-secondary' }} min-h-11">{{ $status === $usual ? 'Mark as '.Str::lcfirst($status->label()) : 'Change to '.Str::lcfirst($status->label()) }}</button>
                    </form>
                @endforeach
            </div>
        </div>
        @error('status')
            <p class="mt-3 font-semibold text-danger">{{ $message }}</p>
        @enderror

        @if ($next->contains(OrderStatus::Cancelled))
            <details class="mt-4 border-t border-line pt-3" @if ($errors->has('cancel_reason')) open @endif>
                <summary class="inline-flex min-h-10 cursor-pointer items-center font-semibold text-danger">Cancel this order…</summary>
                <form method="post" action="{{ route('admin.orders.status', $order) }}" class="mt-3 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('patch')
                    <input type="hidden" name="status" value="{{ OrderStatus::Cancelled->value }}">
                    <div class="grow basis-64">
                        <x-field name="cancel_reason" type="select" label="Reason">
                            <option value="">Choose a reason</option>
                            @foreach (CancelReason::cases() as $reason)
                                <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                            @endforeach
                        </x-field>
                    </div>
                    <button class="btn-secondary min-h-[52px] border-danger text-danger">Cancel order</button>
                </form>
            </details>
        @endif
    </x-admin.card>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[3fr_2fr]">
        <div class="space-y-5">
            <x-admin.card title="Buyer and address">
                <dl class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-[9rem_1fr]">
                    @foreach ([
                        'Name' => $order->name,
                        'Mobile' => PhoneNumber::display($order->phone),
                        'WhatsApp' => PhoneNumber::display($order->whatsapp),
                        'Email' => $order->email,
                        'City' => $order->city,
                        'Area' => $order->area,
                        'Address' => $order->address,
                        'Landmark' => $order->landmark,
                        'Notes from buyer' => $order->notes,
                    ] as $label => $value)
                        <dt class="text-sm text-forest/80 sm:pt-0.5">{{ $label }}</dt>
                        <dd dir="auto" @class(['text-left break-words whitespace-pre-line max-sm:-mt-3', 'font-semibold' => $label === 'Name', 'rounded-lg bg-amber-50 px-2' => $label === 'Notes from buyer' && $value])>{{ $value ?: '-' }}</dd>
                    @endforeach
                </dl>
            </x-admin.card>

            <x-admin.card title="Payment" note="Cash on delivery">
                <x-order-summary :order="$order" class="mt-4" />
            </x-admin.card>
        </div>

        <div class="space-y-5">
            <x-admin.card title="Courier" note="The buyer sees this on the tracking page.">
                <form method="post" action="{{ route('admin.orders.courier', $order) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('patch')
                    <x-field name="courier_name" label="Courier name" :value="old('courier_name', $order->courier_name)" optional maxlength="100" />
                    <x-field name="tracking_number" label="Tracking number" :value="old('tracking_number', $order->tracking_number)" optional maxlength="100" />
                    <button class="btn-secondary">Save courier details</button>
                </form>
            </x-admin.card>

            <x-admin.card title="Internal notes" note="Only you can see these.">
                <form method="post" action="{{ route('admin.orders.notes', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    <x-field name="body" type="textarea" label="New note" maxlength="2000" dir="auto" />
                    <button class="btn-secondary">Add note</button>
                </form>
                @if ($order->internalNotes->isNotEmpty())
                    <ul class="mt-4 divide-y divide-line border-t border-line">
                        @foreach ($order->internalNotes as $note)
                            <li class="py-3">
                                <p dir="auto" class="text-left break-words whitespace-pre-line">{{ $note->body }}</p>
                                <p class="text-sm text-forest/80">{{ $note->created_at->local() }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>

            <x-admin.card title="History">
                <ol class="mt-4 border-s-2 border-line">
                    @foreach ($order->statusHistory as $change)
                        <li class="relative pb-4 ps-5 last:pb-0">
                            <span class="absolute -start-[7px] top-1.5 size-3 rounded-full bg-leaf" aria-hidden="true"></span>
                            <p class="font-semibold">
                                {{ $change->from_status ? $change->from_status->label().' → '.$change->to_status->label() : 'Order placed' }}
                                @if ($change->cancel_reason)
                                    ({{ Str::lcfirst($change->cancel_reason->label()) }})
                                @endif
                            </p>
                            <p class="text-sm text-forest/80">{{ $change->created_at->local() }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-4 border-t border-line pt-3 text-sm">{{ $order->printed_at ? 'Slip last printed '.$order->printed_at->local() : 'Slip not printed yet' }}</p>
            </x-admin.card>
        </div>
    </div>
</x-layouts.admin>
