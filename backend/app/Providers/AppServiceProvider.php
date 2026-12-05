<?php

namespace App\Providers;

use App\Models\Pelanggan;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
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
        // Daftarkan direktori pages agar dapat di-render langsung oleh Blade
        if (is_dir(resource_path('views/pages'))) {
            View::addLocation(resource_path('views/pages'));
        }
        if (is_dir(base_path('../pages'))) {
            View::addLocation(base_path('../pages'));
        }

        RateLimiter::for('login', function (Request $request) {
            $identifier = mb_strtolower(trim((string)($request->input('login') ?: $request->input('email') ?: '')));
            $identifierKey = $identifier !== '' ? hash('sha256', $identifier) : 'empty';

            return [
                Limit::perMinute(5)->by($request->ip() . '|' . $identifierKey),
                Limit::perMinute(20)->by((string)$request->ip()),
            ];
        });

        RateLimiter::for('otp-request', function (Request $request) {
            $normWa = Pelanggan::normalizeWaNumber((string)$request->input('no_wa', ''));
            $key = $normWa !== '' ? hash('sha256', $normWa) : 'empty';

            return [
                Limit::perMinute(5)->by($request->ip() . '|' . $key),
                Limit::perMinute(20)->by((string)$request->ip()),
            ];
        });

        RateLimiter::for('otp-verify', function (Request $request) {
            $normWa = Pelanggan::normalizeWaNumber((string)$request->input('no_wa', ''));
            $key = $normWa !== '' ? hash('sha256', $normWa) : 'empty';

            return [
                Limit::perMinute(10)->by($request->ip() . '|' . $key),
                Limit::perMinute(30)->by((string)$request->ip()),
            ];
        });
    }
}
