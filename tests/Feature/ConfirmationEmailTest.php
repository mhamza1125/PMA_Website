<?php

namespace Tests\Feature;

use App\Jobs\SendOrderConfirmation;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\Concerns\SubmitsOrders;
use Tests\TestCase;

class ConfirmationEmailTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsOrders;

    public function test_a_buyer_with_an_email_gets_a_confirmation(): void
    {
        Mail::fake();

        $this->submitOrder(['email' => 'ali@example.com']);

        Mail::assertSentCount(1);
        Mail::assertSent(OrderConfirmation::class, fn ($mail) => $mail->hasTo('ali@example.com') && $mail->order->is(Order::sole()));
    }

    public function test_no_email_is_sent_without_an_address(): void
    {
        Mail::fake();

        $this->submitOrder(['email' => '']);

        Mail::assertNothingSent();
        $this->assertSame(1, Order::count());
    }

    public function test_it_is_sent_after_the_response_and_only_once_per_order(): void
    {
        Bus::fake();
        $token = $this->formToken();

        $this->submitOrder(['email' => 'ali@example.com', 'form_token' => $token]);
        $this->submitOrder(['email' => 'ali@example.com', 'form_token' => $token]);

        Bus::assertDispatchedAfterResponseTimes(SendOrderConfirmation::class, 1);
    }

    public function test_a_mail_failure_is_logged_and_does_not_hurt_the_order(): void
    {
        Mail::shouldReceive('to->send')->andThrow(new RuntimeException('SMTP is down'));
        Log::shouldReceive('error')->once()->withArgs(fn ($message) => str_contains($message, 'BK-10001'));

        $this->submitOrder(['email' => 'ali@example.com'])->assertRedirect(route('order.thanks'));

        $this->assertSame(1, Order::count());
    }

    public function test_the_email_has_the_order_in_both_languages(): void
    {
        $order = Order::factory()->create([
            'name' => 'محمد <علی>', 'quantity' => 2, 'area' => 'Model Town', 'address' => 'House 12', 'city' => 'Lahore', 'phone' => '923001234567',
        ]);

        (new OrderConfirmation($order))
            ->assertHasSubject('We received your order BK-10001 | آپ کا آرڈر BK-10001 مل گیا')
            ->assertSeeInHtml('BK-10001')
            ->assertSeeInHtml('محمد &lt;علی&gt;', false)
            ->assertSeeInHtml('Rs 3,200')
            ->assertSeeInHtml('3,200 روپے')
            ->assertSeeInHtml('House 12, Model Town, Lahore')
            ->assertSeeInHtml('0300-1234567')
            ->assertSeeInHtml('What happens next')
            ->assertSeeInHtml('اب کیا ہوگا')
            ->assertDontSeeInHtml(':total');
    }
}
