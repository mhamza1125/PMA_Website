<?php

namespace Tests\Concerns;

use App\Services\Pricing;
use App\Support\OrderFormToken;
use Illuminate\Testing\TestResponse;

trait SubmitsOrders
{
    protected function submitOrder(array $fields = []): TestResponse
    {
        return $this->post(route('order.store'), [
            'form_token' => $this->formToken(),
            'website' => '',
            'name' => 'Ali Raza',
            'phone' => '0300-1234567',
            'whatsapp_same' => '1',
            'email' => '',
            'city' => 'lahore',
            'area' => 'Model Town',
            'address' => 'House 12, Street 4',
            'landmark' => 'Near the park',
            'quantity' => '1',
            'notes' => '',
            ...$fields,
        ]);
    }

    /** A token as the form would hold it after being open for a while. */
    protected function formToken(int $secondsAgo = 60): string
    {
        $now = now();

        $this->travelTo($now->copy()->subSeconds($secondsAgo));
        $token = (string) OrderFormToken::issue(Pricing::current());
        $this->travelTo($now);

        return $token;
    }
}
