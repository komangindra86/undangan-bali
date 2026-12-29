<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Keyed by email + IP so guessing is slowed without blocking users who share a carrier-NAT IP.
        RateLimiter::for('mobile-login', fn (Request $request) => Limit::perMinute(5)->by(
            strtolower(trim((string) $request->input('email'))).'|'.$request->ip()
        ));
        // Unnamed limits count every throttled page of the site together. Guests at one venue share an address, so
        // answers are counted by themselves and per invitation.
        RateLimiter::for('rsvp', fn (Request $request) => Limit::perMinute($request->isMethod('GET') ? 120 : 40)
            ->by($request->method().'|'.$request->ip().'|'.$request->route('slug')));
        RateLimiter::for('rsvp-monitor', fn (Request $request) => Limit::perMinute(90)->by($request->ip().'|'.$request->route('token')));

        RateLimiter::for('mobile-register', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
