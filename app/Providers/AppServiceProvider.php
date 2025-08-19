<?php

namespace App\Providers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\PermissionRegistrar;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(PermissionRegistrar::class, function ($app) {
            return new PermissionRegistrar($app['cache']);
        });
    }

    public function boot()
    {
        // Bypass all permission checks
        Gate::before(function ($user, $ability) {
            return true;
        });
    }
}