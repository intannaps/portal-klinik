<?php

namespace App\Providers;

use App\Models\SiteLink;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        // Index pada MySQL/MariaDB lama terbatas 767 byte (utf8mb4).
        Schema::defaultStringLength(191);

        // Di balik proxy HTTPS (Vercel) paksa skema URL agar form login dan
        // redirect memakai https, bukan http.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('components.footer', function ($view) {
            try {
                $view->with('siteLinks', SiteLink::active()->ordered()->get());
            } catch (\Throwable) {
                $view->with('siteLinks', collect());
            }
        });
    }
}
