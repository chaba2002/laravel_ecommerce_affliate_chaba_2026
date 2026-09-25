<?php

namespace App\Providers;
use App\Models\Setting;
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
        // Share settings na views zote
        try {
            $settings = Setting::all()->pluck('value', 'key')->toArray();
            View::share('settings', $settings);
        } catch (\Exception $e) {
            View::share('settings', []);
        }
    }

}
