<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::useBootstrapFive();

        try {
            if (Schema::hasTable('settings')) {
                View::share('appSetting', Setting::first());
            }
        } catch (\Throwable) {
            // Aman saat migrasi atau perintah CLI sebelum database siap
        }

        View::composer('*', function ($view) {
            if (! array_key_exists('appSetting', $view->getData())) {
                try {
                    if (Schema::hasTable('settings')) {
                        $view->with('appSetting', Setting::first());
                    }
                } catch (\Throwable) {
                    $view->with('appSetting', null);
                }
            }
        });
    }
}
