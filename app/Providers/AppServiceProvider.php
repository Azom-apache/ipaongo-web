<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // The admin panel is styled with Bootstrap (and its BS3 `.hidden { display:none !important }` hides
        // Laravel's default Tailwind pagination), so render Bootstrap pagination there. The website keeps Tailwind.
        if (request()->is('dashboard', 'dashboard/*')) {
            Paginator::useBootstrapFour();
        }
    }
}
