<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Jobs\SendOrderConfirmation;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderLimiter;
use App\Services\PlaceOrder;
use App\Services\Pricing;
use App\Support\Locale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(private PlaceOrder $placeOrder, private OrderLimiter $limiter) {}

    /**
     * The page sends the form with fetch() and asks for JSON, so that a failure keeps
     * everything typed. Without JavaScript the browser posts it and is redirected.
     */
    public function store(StoreOrderRequest $request): RedirectResponse|JsonResponse
    {
        // Repeated clicks on one form wait here, so the later ones find the finished order.
        $result = Cache::lock('order-form:'.$request->formToken()->id, 30)
            ->block(15, fn () => $this->placeOnce($request));

        if (is_string($result)) {
            $message = __("order.errors.{$result}");

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'errors' => ['form' => [$message]]], 422)
                : redirect()->to(Locale::home().'#order')->withInput()->withErrors(['form' => $message]);
        }

        $request->session()->put('placed_order_id', $result->id);
        $request->session()->flash('already_placed', ! $result->wasRecentlyCreated);

        // Only an order that is saved answers with the thank-you address.
        return $request->expectsJson()
            ? response()->json(['redirect' => route('order.thanks')], $result->wasRecentlyCreated ? 201 : 200)
            : redirect()->route('order.thanks');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $order = Order::with('duplicateOf')->find($request->session()->get('placed_order_id'));

        if (! $order) {
            return redirect()->to(Locale::home());
        }

        return view('thank-you', [
            'order' => $order,
            // The Pixel reports the purchase once, not again when the page is refreshed.
            'reportPurchase' => Setting::values()['meta_pixel_id'] !== '' && $order->claimPurchaseEvent(),
        ]);
    }

    /**
     * The order, or the key of the error that stopped it.
     */
    private function placeOnce(StoreOrderRequest $request): Order|string
    {
        $token = $request->formToken();
        $details = $request->details();

        // A double click, a refresh or the back button: show the order that exists.
        if ($existing = Order::firstWhere('form_token', $token->id)) {
            return $existing;
        }

        $pricing = Pricing::current();

        if (! $token->showed($pricing)) {
            return 'price_changed';
        }

        if (! $this->limiter->take($request->ip(), $details['phone'])) {
            return 'limit';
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

        return $order;
    }
}
