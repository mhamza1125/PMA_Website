<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Jobs\SendOrderConfirmation;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderLimiter;
use App\Services\PlaceOrder;
use App\Services\Pricing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(private PlaceOrder $placeOrder, private OrderLimiter $limiter) {}

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        // Repeated clicks on one form wait here, so the later ones find the finished order.
        return Cache::lock('order-form:'.$request->formToken()->id, 30)
            ->block(15, fn () => $this->placeOnce($request));
    }

    public function show(Request $request): View|RedirectResponse
    {
        $order = Order::with('duplicateOf')->find($request->session()->get('placed_order_id'));

        if (! $order) {
            return redirect()->route('home');
        }

        return view('thank-you', [
            'order' => $order,
            // The Pixel reports the purchase once, not again when the page is refreshed.
            'reportPurchase' => Setting::values()['meta_pixel_id'] !== '' && $order->claimPurchaseEvent(),
        ]);
    }

    private function placeOnce(StoreOrderRequest $request): RedirectResponse
    {
        $token = $request->formToken();
        $details = $request->details();

        // A double click, a refresh or the back button: show the order that exists.
        if ($existing = Order::firstWhere('form_token', $token->id)) {
            return $this->thankYou($request, $existing);
        }

        $pricing = Pricing::current();

        if (! $token->showed($pricing)) {
            return $this->backToForm('price_changed');
        }

        if (! $this->limiter->take($request->ip(), $details['phone'])) {
            return $this->backToForm('limit');
        }

        try {
            $order = $this->placeOrder->handle($details, $token, $pricing);
        } catch (Throwable $e) {
            $this->limiter->giveBack();

            throw $e;
        }

        if ($order->wasRecentlyCreated && $order->email) {
            SendOrderConfirmation::dispatchAfterResponse($order);
        }

        return $this->thankYou($request, $order);
    }

    private function thankYou(Request $request, Order $order): RedirectResponse
    {
        $request->session()->put('placed_order_id', $order->id);

        return redirect()->route('order.thanks')->with('already_placed', ! $order->wasRecentlyCreated);
    }

    private function backToForm(string $error): RedirectResponse
    {
        return redirect()->to(route('home').'#order')
            ->withInput()
            ->withErrors(['form' => __("order.errors.{$error}")]);
    }
}
