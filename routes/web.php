
<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PhotographerBankAccountController;
use App\Http\Controllers\StudioPageController;
use App\Http\Controllers\StudioRegistrationController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

// Beranda: daftar studio
Route::get('/', [StudioPageController::class, 'index'])->name('home');

// Halaman satu studio
Route::get('/studio/{studio}', [StudioPageController::class, 'show'])
    ->name('studio.show');

// Pendaftaran studio baru
Route::get('/daftar-studio', [StudioRegistrationController::class, 'create'])
    ->name('studio.register');

Route::post('/daftar-studio', [StudioRegistrationController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('studio.register.store');

// Halaman pendaftaran studio berhasil dikirim
Route::get('/daftar-studio/terkirim', [StudioRegistrationController::class, 'done'])
    ->name('studio.register.done');

// Route untuk pengguna yang sudah login dan terverifikasi
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard: arahkan ke dashboard sesuai peran akun
    Route::get('/dashboard', function () {
        $user = request()->user();

        return redirect()->route(match (true) {
            $user->isSuperAdmin()   => 'super.dashboard',
            $user->isAdmin()        => 'admin.dashboard',
            $user->isPhotographer() => 'photographer.dashboard',
            default                 => 'home',
        });
    })->name('dashboard');

    // Booking per studio
    Route::get('/studio/{studio}/booking', [BookingController::class, 'create'])
        ->name('studio.booking');

    Route::post('/studio/{studio}/booking', [BookingController::class, 'store'])
        ->name('studio.booking.store');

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
