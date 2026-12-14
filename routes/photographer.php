
<?php

use App\Http\Controllers\PhotographerDashboardController;
use App\Http\Controllers\PhotographerScheduleController;
use Illuminate\Support\Facades\Route;

// Dashboard fotografer.
Route::get('/dashboard', [
    PhotographerDashboardController::class,
    'index',
])->name('dashboard');

// Menampilkan jadwal fotografer.
Route::get('/schedules', [
    PhotographerScheduleController::class,
    'index',
])->name('schedules.index');

// Menambahkan jadwal fotografer.
Route::post('/schedules', [
    PhotographerScheduleController::class,
    'store',
])->name('schedules.store');

// Menghapus jadwal fotografer.
Route::delete('/schedules/{schedule}', [
    PhotographerScheduleController::class,
    'destroy',
])->name('schedules.destroy');
