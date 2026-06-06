<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share([
            'globalSettings'=>app(\App\Services\Cache\BaseCacheService::class)->rememberSettings()
        ]);
        // Fix for MySQL older versions (index key length)
        Schema::defaultStringLength(191);

        // Force HTTPS if APP_URL starts with https
        if (str_contains(config('app.url'), 'https')) {
            URL::forceScheme('https');
        }
    }
}
