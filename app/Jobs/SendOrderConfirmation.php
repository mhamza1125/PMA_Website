<?php

namespace App\Jobs;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Use dispatchAfterResponse(): the buyer already has the thank-you page when
 * this runs. The order stands whatever happens here, so errors are only logged.
 */
class SendOrderConfirmation
{
    use Dispatchable;

    public function __construct(private Order $order) {}

    public function handle(): void
    {
        try {
            Mail::to($this->order->email)->send(new OrderConfirmation($this->order));
        } catch (Throwable $e) {
            Log::error("Confirmation email for order {$this->order->order_number} was not sent.", ['exception' => $e]);
        }
    }
}
