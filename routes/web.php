<?php

use App\Http\Controllers\StudioApiController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PhotographerBankAccountController;
use App\Http\Controllers\StudioPageController;
use App\Http\Controllers\StudioRegistrationController;
use App\Http\Middleware\EnsureUserHasRole;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Daftar Studio
Route::get('/studios', [StudioApiController::class, 'index'])
    ->name('studios.index');

// Daftar Layanan Fotografi
Route::get('/services', [StudioApiController::class, 'services'])
    ->name('services.index');

// Daftar Peralatan Fotografi
Route::get('/equipment', [StudioApiController::class, 'equipment'])
    ->name('equipment.index');

// Test Koneksi Laravel ke Node.js API
Route::get('/test-node-api', function (NodeApiService $api) {
    try {
        $response = $api->get('/studios');

        return response()->json([
            'connected' => $response->successful(),
            'status' => $response->status(),
            'response' => $response->json(),
        ], $response->successful() ? 200 : 502);

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json([
            'connected' => false,
            'message' => 'Tidak dapat terhubung ke server Node.js.',
        ], 503);
    }
});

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

    // Dashboard berdasarkan peran akun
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

// Pengaturan akun
require __DIR__ . '/settings.php';
