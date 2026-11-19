<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PhotographerBankAccountController;
use App\Http\Middleware\EnsureUserHasRole;
use App\Models\Equipment;
use App\Models\PhotographyService;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    return view('welcome', [
        'services' => PhotographyService::where('status', 'active')
            ->orderBy('price')
            ->get(),
        'equipment' => Equipment::where('stock', '>', 0)->get(),
    ]);
})->name('home');

// Layanan
Route::get('/layanan', function () {
    return view('layanan', [
        'services' => PhotographyService::where('status', 'active')
            ->orderBy('price')
            ->get(),
    ]);
})->name('layanan');

// Sewa Alat
Route::get('/sewa-alat', function () {
    return view('sewa-alat', [
        'equipment' => Equipment::where('stock', '>', 0)
            ->orderBy('name')
            ->get(),
    ]);
})->name('sewa-alat');

// Route untuk pengguna yang sudah login dan terverifikasi
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard: arahkan ke dashboard sesuai peran akun
    Route::get('/dashboard', function () {
        $user = request()->user();

        return redirect()->route(match (true) {
            $user->isAdmin()        => 'admin.dashboard',
            $user->isPhotographer() => 'photographer.dashboard',
            default                 => 'home',
        });
    })->name('dashboard');

    // Booking
    Route::get('/booking', [BookingController::class, 'create'])
        ->name('booking');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/booking/{order}', [BookingController::class, 'show'])
        ->name('booking.show');

    // Khusus akun fotografer
    Route::middleware([EnsureUserHasRole::class . ':photographer'])->group(function () {

        // Rekening Bank Fotografer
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

require __DIR__ . '/settings.php';