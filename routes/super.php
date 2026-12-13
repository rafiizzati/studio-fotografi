<?php

use App\Http\Controllers\Super\DashboardController;
use App\Http\Controllers\Super\StudioController;
use App\Http\Controllers\Super\StudioApplicationController;
use Illuminate\Support\Facades\Route;

// Prefix "super" dan nama "super." dipasang oleh PortalRoutes::superAdmin()

// Dashboard Super Admin
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Manajemen Studio
Route::get('/studios', [StudioController::class, 'index'])
    ->name('studios.index');

Route::get('/studios/{studio}', [StudioController::class, 'show'])
    ->name('studios.show');

Route::patch('/studios/{studio}/status', [StudioController::class, 'toggle'])
    ->name('studios.toggle');

// Pengajuan Studio Baru
Route::get('/applications', [StudioApplicationController::class, 'index'])
    ->name('applications.index');

Route::post('/applications/{application}/approve', [StudioApplicationController::class, 'approve'])
    ->name('applications.approve');

Route::post('/applications/{application}/reject', [StudioApplicationController::class, 'reject'])
    ->name('applications.reject');

Route::post('/applications/{application}/reset-password', [StudioApplicationController::class, 'resetPassword'])
    ->name('applications.reset-password');
