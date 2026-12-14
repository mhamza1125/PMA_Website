<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
    }
}
