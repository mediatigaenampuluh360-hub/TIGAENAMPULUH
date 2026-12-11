<?php

namespace App\Providers;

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
        // Share categories globally with all views
        if (class_exists(\App\Models\Category::class)) {
            try {
                view()->share('categories', \App\Models\Category::all());
            } catch (\Exception $e) {
                // Prevent migration/installation crashes
            }
        }
    }
}
