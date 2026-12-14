<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderNumberGenerator;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function show(Request $request): View
    {
        return view('tracking', [
            'order' => Order::with('statusHistory')->find($request->session()->get('tracked_order_id')),
        ]);
    }

    public function find(Request $request): RedirectResponse
    {
        $request->session()->forget('tracked_order_id');

        $number = $request->input('track_number');
        $phone = $request->input('track_phone');

        if (! is_string($number) || ! is_string($phone) || trim($number) === '' || trim($phone) === '') {
            return $this->failed($request, 'required');
        }

        $order = Order::where('order_number', $this->normalizeOrderNumber($number))
            ->where('phone', (string) PhoneNumber::normalize($phone))
            ->first();

        // One message for every mismatch, so nobody can find out which order numbers or phones exist.
        if (! $order) {
            return $this->failed($request, 'not_found');
        }

        $request->session()->put('tracked_order_id', $order->id);

        return redirect()->route('track');
    }

    /** Accepts "bk 10001" and "10001" as well as "BK-10001". */
    private function normalizeOrderNumber(string $input): string
    {
        return OrderNumberGenerator::PREFIX.preg_replace('/\D+/', '', PhoneNumber::latinDigits($input));
    }

    private function failed(Request $request, string $error): RedirectResponse
    {
        return redirect()->route('track')
            ->withInput(array_filter($request->only('track_number', 'track_phone'), is_string(...)))
            ->withErrors(['tracking' => __("tracking.errors.{$error}")], 'tracking');
    }
}
