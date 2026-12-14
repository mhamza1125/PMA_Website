<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SubmitsOrders;
use Tests\TestCase;

class MetaPixelTest extends TestCase
{
    use RefreshDatabase;
    use SubmitsOrders;

    private const PURCHASE = "fbq('track', 'Purchase', { value: 3200, currency: 'PKR' }, { eventID: 'BK-10001' });";

    public function test_nothing_is_output_without_a_pixel_id(): void
    {
        $this->submitOrder();

        foreach (['/', '/track', '/thank-you'] as $uri) {
            $this->get($uri)->assertOk()->assertDontSee('fbq', false)->assertDontSee('facebook.com/tr', false);
        }
    }

    public function test_page_view_on_public_pages_only(): void
    {
        Setting::store(['meta_pixel_id' => '123456789012345']);

        $this->get('/')->assertSee("fbq('init', '123456789012345');", false)->assertSee("fbq('track', 'PageView');", false)->assertDontSee('Purchase', false);
        $this->get('/track')->assertSee("fbq('track', 'PageView');", false);

        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct-password']));
        $this->get('/admin/orders')->assertDontSee('fbq', false);
    }

    public function test_a_purchase_is_reported_once_per_order(): void
    {
        Setting::store(['meta_pixel_id' => '123456789012345']);
        $token = $this->formToken();

        $this->submitOrder(['quantity' => '2', 'form_token' => $token]);
        $this->get('/thank-you')->assertSee(self::PURCHASE, false);

        $this->get('/thank-you')->assertDontSee('Purchase', false)->assertSee("fbq('track', 'PageView');", false);

        $this->submitOrder(['quantity' => '2', 'form_token' => $token]);
        $this->get('/thank-you')->assertDontSee('Purchase', false);
    }

    public function test_switching_the_pixel_on_later_still_reports_an_unseen_purchase(): void
    {
        $this->submitOrder(['quantity' => '2']);
        $this->get('/thank-you');

        Setting::store(['meta_pixel_id' => '123456789012345']);

        $this->get('/thank-you')->assertSee(self::PURCHASE, false);
    }
}
