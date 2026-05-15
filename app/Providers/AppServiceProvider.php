<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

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
        // Share website settings globally so updates reflect across all views
        try {
            $s = Setting::where('id', 1)->first();
            View::share('site_name', $s?->site_name ?? null);
            View::share('contact_email', $s?->contact_email ?? null);
            View::share('university_name', $s?->university_name ?? null);
            View::share('time_zone', $s?->time_zone ?? null);
            View::share('site_description', $s?->site_description ?? null);
            View::share('session_timeout_minutes', $s?->session_timeout_minutes ?? 30);
        } catch (\Throwable $e) {
            // Ignore during early setup when DB may not be available
        }
    }
}
