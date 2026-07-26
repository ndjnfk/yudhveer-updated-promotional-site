<?php

namespace App\Providers;

use App\Models\Marquee;
use App\Models\SiteSetting;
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
        // Share the active marquee messages and the admin-managed branding
        // (logo, brand name, tagline) with the main layout so they render on
        // every page, not just the home page.
        View::composer('layouts.app', function ($view) {
            $view->with('marquees', Marquee::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get());

            $view->with('siteSetting', SiteSetting::current());
        });
    }
}
