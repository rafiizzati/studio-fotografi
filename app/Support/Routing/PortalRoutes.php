<?php

namespace App\Support\Routing;

use Closure;
use Illuminate\Support\Facades\Route;

final class PortalRoutes
{
    /** Portal pelanggan (publik). */
    public static function customer(Closure|string $routes): void
    {
        Route::middleware('web')
            ->prefix('studio')
            ->name('customer.')
            ->group($routes);
    }

    /** Portal operator/fotografer (internal). */
    public static function photographer(Closure|string $routes): void
    {
        Route::middleware(['web', 'auth', 'verified', 'role:photographer'])
            ->prefix('photographer')
            ->name('photographer.')
            ->group($routes);
    }

    /** Portal admin/pengelola (internal). */
    public static function admin(Closure|string $routes): void
    {
        Route::middleware(['web', 'auth', 'verified', 'role:admin'])
            ->prefix('admin')
            ->name('admin.')
            ->group($routes);
    }
}