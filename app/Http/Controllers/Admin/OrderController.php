<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(OrderFilter $filter): View
    {
        return view('admin.orders.index', [
            'filter' => $filter,
            'orders' => $filter->query()->with('duplicateOf')->paginate(25)->withQueryString(),
            'unprinted' => Order::where('status', OrderStatus::Confirmed)->whereNull('printed_at')->count(),
            'counts' => Order::query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('duplicateOf', 'duplicates', 'statusHistory', 'internalNotes'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'cancel_reason' => ['exclude_unless:status,'.OrderStatus::Cancelled->value, 'required', Rule::enum(CancelReason::class)],
        ], ['cancel_reason.required' => 'Choose why the order is cancelled.']);

        $status = OrderStatus::from($data['status']);

        if (! $order->changeStatus($status, CancelReason::tryFrom($data['cancel_reason'] ?? ''))) {
            return back()->with('error', "This order cannot be changed to \"{$status->label()}\" any more. It may have been updated in another window.");
        }

        return back()->with('success', "Status changed to \"{$status->label()}\".");
    }

    public function updateCourier(Request $request, Order $order): RedirectResponse
    {
        $order->update($request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]));

        return back()->with('success', 'Courier details saved. The buyer can see them on the tracking page.');
    }

    public function storeNote(Request $request, Order $order): RedirectResponse
    {
        $order->internalNotes()->create($request->validate(['body' => ['required', 'string', 'max:2000']], attributes: ['body' => 'note']));

        return back()->with('success', 'Note added.');
    }
}
