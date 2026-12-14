<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct-password']);
    }

    public function test_every_admin_route_except_login_needs_a_login(): void
    {
        $order = Order::factory()->create();
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'admin') || $route->uri() === 'admin/login') {
                continue;
            }

            foreach (array_diff($route->methods(), ['HEAD', 'OPTIONS']) as $method) {
                $this->call($method, '/'.str_replace('{order}', $order->order_number, $route->uri()))->assertRedirect(route('admin.login'));
                $checked++;
            }
        }

        $this->assertGreaterThan(8, $checked);
    }

    public function test_there_is_no_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_the_admin_can_log_in_and_out(): void
    {
        $this->admin();

        $this->get('/admin/login?lang=ur')->assertOk()->assertSee('lang="en"', false);
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct-password'])->assertRedirect(route('admin.orders.index'));
        $this->assertAuthenticated();
        $this->get('/admin/login')->assertRedirect(route('admin.orders.index'));

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_details_are_refused_with_one_message(): void
    {
        $this->admin();
        $message = ['email' => 'The email or password is wrong.'];

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors($message);
        $this->post('/admin/login', ['email' => 'other@example.com', 'password' => 'wrong'])->assertSessionHasErrors($message);
        $this->post('/admin/login', ['email' => ['x'], 'password' => ['y']])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_limited(): void
    {
        $this->admin();

        foreach (range(1, 5) as $ignored) {
            $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => 'ADMIN@example.com', 'password' => 'correct-password'])
            ->assertSessionHasErrors(['email' => 'Too many attempts. Wait a minute and try again.']);
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct-password']);
        $this->assertAuthenticated();
    }

    public function test_the_password_can_be_changed(): void
    {
        $admin = $this->admin();
        $new = ['password' => 'a-new-password', 'password_confirmation' => 'a-new-password'];
        $this->actingAs($admin);

        $this->put('/admin/password', ['current_password' => 'wrong', ...$new])->assertSessionHasErrors('current_password');
        $this->put('/admin/password', ['current_password' => 'correct-password', 'password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('correct-password', $admin->fresh()->password));

        $this->put('/admin/password', ['current_password' => 'correct-password', ...$new])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('a-new-password', $admin->fresh()->password));
        $this->get('/admin/orders')->assertOk();
    }

    public function test_a_changed_password_logs_out_other_sessions(): void
    {
        $admin = $this->admin();
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct-password']);
        $this->get('/admin/orders')->assertOk();

        // The same change made from another device.
        User::whereKey($admin->id)->update(['password' => Hash::make('changed-elsewhere')]);
        $this->app['auth']->forgetGuards();

        $this->get('/admin/orders')->assertRedirect(route('admin.login'));
    }

    public function test_the_command_creates_one_admin_only(): void
    {
        $ask = fn (string $options, string $password) => $this->artisan("admin:create {$options}")
            ->expectsQuestion('Name', 'Admin')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password (at least 10 characters)', $password)
            ->expectsQuestion('Type the password again', $password);

        $ask('', 'short')->assertFailed();
        $this->assertSame(0, User::count());

        $ask('', 'first-password')->assertSuccessful();
        $this->artisan('admin:create')->assertFailed();

        $ask('--reset', 'second-password')->assertSuccessful();
        $this->assertTrue(Hash::check('second-password', User::sole()->password));
    }
}
