<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
    }
}
