<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrintController extends Controller
{
    /** Keeps the page address and the print job to a sensible size. */
    private const MAX_SLIPS = 150;

    /**
     * Mark the chosen orders as printed, then open their slips.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'scope' => ['nullable', 'in:unprinted'],
            'orders' => ['exclude_with:scope', 'required', 'array', 'max:'.self::MAX_SLIPS],
            'orders.*' => ['integer'],
        ], ['orders.required' => 'Select at least one order to print.']);

        $ids = isset($data['scope'])
            ? Order::where('status', OrderStatus::Confirmed)->whereNull('printed_at')->oldest('id')->limit(self::MAX_SLIPS)->pluck('id')
            : Order::whereKey($data['orders'])->oldest('id')->pluck('id');

        if ($ids->isEmpty()) {
            return redirect()->route('admin.orders.index')->with('error', 'There are no confirmed orders waiting to be printed.');
        }

        Order::whereKey($ids)->update(['printed_at' => now()]);

        return redirect()->route('admin.orders.print', ['orders' => $ids->implode(',')])->with('print_now', true);
    }

    /**
     * The slips themselves. Opening or refreshing this page changes nothing.
     */
    public function show(Request $request): View
    {
        $ids = is_string($request->query('orders')) ? explode(',', $request->query('orders')) : [];
        $orders = Order::whereKey(array_slice($ids, 0, self::MAX_SLIPS))->oldest('id')->get();

        abort_if($orders->isEmpty(), 404);

        return view('admin.orders.print', ['orders' => $orders]);
    }
}
