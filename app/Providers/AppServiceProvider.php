<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        RateLimiter::for('admin-login', function (Request $request) {
            $email = $request->input('email');
            $identity = hash('sha256', is_string($email) ? strtolower(trim($email)) : '');
            return [
                Limit::perMinute(5)->by('admin-ip:'.$request->ip()),
                Limit::perMinute(3)->by('admin-account-ip:'.$identity.'|'.$request->ip()),
            ];
        });
    }
}
