<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * One email with the order in Urdu and again in English.
 */
class OrderConfirmation extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $number = ['number' => $this->order->order_number];

        return new Envelope(subject: __('email.subject', $number, 'en').' | '.__('email.subject', $number, 'ur'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-confirmation');
    }
}
