
<?php

use App\Http\Controllers\PhotographerBankAccountController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Khusus akun fotografer
    Route::middleware([EnsureUserHasRole::class . ':photographer'])->group(function () {
        Route::get('/photographer/bank-accounts', [
            PhotographerBankAccountController::class,
            'index',
        ])->name('photographer.bank-accounts.index');

        Route::post('/photographer/bank-accounts', [
            PhotographerBankAccountController::class,
            'store',
        ])->name('photographer.bank-accounts.store');
    });
});

require __DIR__.'/settings.php';
    