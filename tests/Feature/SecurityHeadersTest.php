<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_response_carries_the_security_headers(): void
    {
        foreach (['/', '/missing-page'] as $uri) {
            $this->get($uri)
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
    }

    public function test_admin_pages_are_not_indexed_or_cached(): void
    {
        $response = $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_error_pages_are_in_both_languages_and_reveal_nothing(): void
    {
        config(['app.debug' => false]);

        $this->get('/missing-page')->assertNotFound()
            ->assertSee(trans('errors.4xx.title', [], 'ur'))
            ->assertSee(trans('errors.4xx.title', [], 'en'));

        $this->app['router']->get('/broken', fn () => throw new \RuntimeException('secret detail'));

        $this->get('/broken')->assertInternalServerError()
            ->assertSee(trans('errors.5xx.title', [], 'ur'))
            ->assertDontSee('secret detail');
    }

    public function test_session_cookies_are_secure_in_production(): void
    {
        $original = $_SERVER;

        foreach (['production' => true, 'local' => false] as $environment => $secure) {
            $_SERVER['APP_ENV'] = $environment;
            $this->assertSame($secure, (require config_path('session.php'))['secure']);
        }

        $_SERVER = $original;
    }
}
