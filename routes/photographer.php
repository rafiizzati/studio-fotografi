<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('photographer.dashboard');
})->name('dashboard');