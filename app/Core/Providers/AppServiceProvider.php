<?php

namespace App\Core\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('boilerplate.security.force_https')) {
            $this->app['request']->server->set('HTTPS', 'on');
        }
    }
}
