<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        if ($proxies = config('app.trusted_proxies')) {
            TrustProxies::at($proxies);
        }

        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Stored in UTC, shown in Pakistan time and in the page's language.
        Carbon::macro('local', fn (string $format = 'j F Y, g:i a') => $this->copy()->timezone(config('site.timezone'))->translatedFormat($format));

        $this->defineRateLimits();

        // Facts about the book (title, author, ...) that the other lang files use as :title, :author, ...
        View::composer('*', fn ($view) => $view->with('book', trans('book')));
    }

    private function defineRateLimits(): void
    {
        // Used by OrderLimiter, which counts accepted orders only.
        foreach (['ip', 'phone'] as $type) {
            RateLimiter::for("orders-{$type}", function (string $subject) use ($type) {
                $limit = config("site.order.limits.{$type}");

                return Limit::perMinutes($limit['minutes'], $limit['max'])->by($subject);
            });
        }

        RateLimiter::for('admin-login', function (Request $request) {
            $tooMany = fn () => redirect()->route('admin.login')->withErrors(['email' => 'Too many attempts. Wait a minute and try again.']);

            return [
                Limit::perMinute(5)->by('account:'.Str::lower(is_string($request->input('email')) ? $request->input('email') : '').'|'.$request->ip())->response($tooMany),
                Limit::perMinute(20)->by('ip:'.$request->ip())->response($tooMany),
            ];
        });

        RateLimiter::for('tracking', function (Request $request) {
            $limit = config('site.tracking_limit');

            return Limit::perMinutes($limit['minutes'], $limit['max'])
                ->by($request->ip())
                ->response(fn () => redirect()->route('track')->withErrors(['tracking' => __('tracking.errors.limit')], 'tracking'));
        });
    }
}
