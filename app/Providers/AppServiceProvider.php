<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    /**
     * Initialise l'application.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();
    }
}
