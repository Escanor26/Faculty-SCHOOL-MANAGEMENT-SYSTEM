<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Opcodes\LogViewer\Facades\LogViewer;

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
        // Force password confirmation EVERY time
        Config::set('auth.password_timeout', 300);

        // Restrict Log Viewer access to Admins only
        LogViewer::auth(function ($request) {
            return auth()->check() && auth()->user()->role === 'Super Admin';
        });
    }
}
