<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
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

        // Facts about the book (title, author, ...) that the other lang files use as :title, :author, ...
        View::composer('*', fn ($view) => $view->with('book', trans('book')));
    }
}
