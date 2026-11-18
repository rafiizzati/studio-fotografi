<?php
use App\Http\Controllers\PhotographerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [
    PhotographerDashboardController::class,
    'index',
])->name('dashboard');
