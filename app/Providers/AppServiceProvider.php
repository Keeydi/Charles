<?php

namespace App\Providers;

use App\Helpers\SettingsHelper;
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
        // Share church info with all views
        View::composer('*', function ($view) {
            $view->with('churchInfo', SettingsHelper::getChurchInfo());
        });
    }
}
