<?php

namespace App\Providers;

use App\Models\SocialMedia;
use App\Observers\SocialMediaObserver;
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
        SocialMedia::observe(SocialMediaObserver::class);
    }
}
