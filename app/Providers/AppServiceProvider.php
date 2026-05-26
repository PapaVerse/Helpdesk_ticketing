<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Pagination\Paginator;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1. Setup Pagination for Tailwind
        Paginator::useTailwind();

        // 2. Setup Routes
        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}