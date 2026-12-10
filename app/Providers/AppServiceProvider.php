<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Pagination au format Bootstrap 5 (les Policies et Listeners sont auto-découverts)
        Paginator::useBootstrapFive();
    }
}
