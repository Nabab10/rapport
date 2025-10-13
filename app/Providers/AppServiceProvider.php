<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
    
public function boot()
{
    // // Force HTTPS pour tous les URLs (ngrok, production, etc.)
    // if (config('app.env') !== 'local' || request()->header('X-Forwarded-Proto') === 'https') {
    //     URL::forceScheme('https');
    // }
    
    // // Force HTTPS pour les assets (CSS, JS, images)
    // if (request()->isSecure() || request()->header('X-Forwarded-Proto') === 'https') {
    //     $this->app['request']->server->set('HTTPS', 'on');
    // }
}
}
