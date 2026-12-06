<?php

use App\Http\Controllers\Super\DashboardController;
use App\Http\Controllers\Super\StudioController;
use Illuminate\Support\Facades\Route;

// Prefix "super" dan nama "super." dipasang oleh PortalRoutes::superAdmin()
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/studios', [StudioController::class, 'index'])->name('studios.index');
Route::get('/studios/{studio}', [StudioController::class, 'show'])->name('studios.show');
Route::patch('/studios/{studio}/status', [StudioController::class, 'toggle'])->name('studios.toggle');