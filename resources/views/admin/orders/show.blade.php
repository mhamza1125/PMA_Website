@use('App\Enums\CancelReason')
@use('App\Enums\OrderStatus')
@use('App\Support\Money')
@use('App\Support\PhoneNumber')

@php
    $card = 'rounded-xl bg-white p-5 shadow-sm';
    $next = collect($order->status->next());
    $usual = $next->first();
    $others = $next->slice(1)->reject(fn ($status) => $status === OrderStatus::Cancelled);
@endphp

<x-layouts.admin :title="$order->order_number">
    <a href="{{ route('admin.orders.index') }}" class="text-forest underline underline-offset-4">All orders</a>

    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">
        <h1 class="text-3xl">{{ $order->order_number }}</h1>
        <x-status-badge :status="$order->status" />
        @if ($order->cancel_reason)
            <span>{{ $order->cancel_reason->label() }}</span>
        @endif
        <span class="text-forest/80">{{ $order->created_at->local() }}</span>
    </div>

    @if ($order->duplicateOf || $order->duplicates->isNotEmpty())
        <p class="mt-4 rounded-md border-s-4 border-red-700 bg-red-50 p-4">
            Possible duplicate. The same phone number also placed
            @foreach (collect([$order->duplicateOf])->filter()->concat($order->duplicates) as $other)
                <a href="{{ route('admin.orders.show', $other) }}" class="font-semibold text-forest underline">{{ $other->order_number }}</a>
                ({{ Str::lcfirst($other->status->label()) }}){{ $loop->last ? '.' : ',' }}
            @endforeach
        </p>
    @endif

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[3fr_2fr]">
        <div class="space-y-5">
            <section class="{{ $card }}">
                <h2 class="text-xl">Buyer</h2>
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="tel:+{{ $order->phone }}" class="btn-secondary">Call {{ PhoneNumber::display($order->phone) }}</a>
                    <a href="{{ $order->whatsappConfirmationUrl() }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center rounded-md bg-green-700 px-4 py-2 font-semibold text-white hover:bg-green-800">WhatsApp confirmation message</a>
                </div>
                <dl class="mt-5 grid gap-x-6 gap-y-3 sm:grid-cols-[auto_1fr] [&_dt]:text-forest/80">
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
                        <dt>{{ $label }}</dt>
                        <dd dir="auto" class="text-left break-words whitespace-pre-line max-sm:-mt-3">{{ $value ?: '-' }}</dd>
                    @endforeach
                </dl>
            </section>

            <section class="{{ $card }}">
                <h2 class="text-xl">Payment</h2>
                <x-order-summary :order="$order" class="mt-3" />
            </section>

            <section class="{{ $card }}">
                <h2 class="text-xl">Internal notes</h2>
                <p class="text-sm text-forest/80">Only you can see these.</p>
                <form method="post" action="{{ route('admin.orders.notes', $order) }}" class="mt-3 space-y-3">
                    @csrf
                    <x-field name="body" type="textarea" label="New note" maxlength="2000" dir="auto" />
                    <button class="btn-secondary">Add note</button>
                </form>
                <ul class="mt-4 divide-y divide-slate-200">
                    @foreach ($order->internalNotes as $note)
                        <li class="py-3">
                            <p dir="auto" class="text-left break-words whitespace-pre-line">{{ $note->body }}</p>
                            <p class="text-sm text-forest/80">{{ $note->created_at->local() }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <div class="space-y-5">
            <section class="{{ $card }}">
                <h2 class="text-xl">Change status</h2>
                @error('status')
                    <p class="mt-2 font-semibold text-red-700">{{ $message }}</p>
                @enderror
                <div class="mt-3 flex flex-wrap gap-3">
                    @foreach ([$usual, ...$others] as $status)
                        <form method="post" action="{{ route('admin.orders.status', $order) }}">
                            @csrf
                            @method('patch')
                            <input type="hidden" name="status" value="{{ $status->value }}">
                            <button class="{{ $loop->first && $order->status !== OrderStatus::Cancelled && $order->status !== OrderStatus::Returned ? 'btn-primary' : 'btn-secondary' }}">{{ $loop->first ? 'Mark as '.Str::lcfirst($status->label()) : 'Change to '.Str::lcfirst($status->label()) }}</button>
                        </form>
                    @endforeach
                </div>

                @if ($next->contains(OrderStatus::Cancelled))
                    <form method="post" action="{{ route('admin.orders.status', $order) }}" class="mt-5 space-y-3 border-t border-slate-200 pt-4">
                        @csrf
                        @method('patch')
                        <input type="hidden" name="status" value="{{ OrderStatus::Cancelled->value }}">
                        <x-field name="cancel_reason" type="select" label="Cancel this order">
                            <option value="">Choose a reason</option>
                            @foreach (CancelReason::cases() as $reason)
                                <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                            @endforeach
                        </x-field>
                        <button class="btn-secondary text-red-700">Cancel order</button>
                    </form>
                @endif
            </section>

            <section class="{{ $card }}">
                <h2 class="text-xl">Courier</h2>
                <p class="text-sm text-forest/80">The buyer sees this on the tracking page.</p>
                <form method="post" action="{{ route('admin.orders.courier', $order) }}" class="mt-3 space-y-3">
                    @csrf
                    @method('patch')
                    <x-field name="courier_name" label="Courier name" :value="old('courier_name', $order->courier_name)" optional maxlength="100" />
                    <x-field name="tracking_number" label="Tracking number" :value="old('tracking_number', $order->tracking_number)" optional maxlength="100" />
                    <button class="btn-secondary">Save courier details</button>
                </form>
            </section>

            <section class="{{ $card }}">
                <h2 class="text-xl">History</h2>
                <ol class="mt-3 space-y-3">
                    @foreach ($order->statusHistory as $change)
                        <li>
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
                <form method="post" action="{{ route('admin.orders.print') }}" target="_blank" class="mt-4 border-t border-slate-200 pt-4">
                    @csrf
                    <input type="hidden" name="orders[]" value="{{ $order->id }}">
                    <button class="btn-secondary">{{ $order->printed_at ? 'Print slip again' : 'Print slip' }}</button>
                    <p class="mt-2 text-sm">{{ $order->printed_at ? 'Last printed '.$order->printed_at->local() : 'Not printed yet' }}</p>
                </form>
            </section>
        </div>
    </div>
</x-layouts.admin>
