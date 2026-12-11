
<?php

use App\Http\Controllers\Admin\StudioProfileController;
use App\Http\Controllers\Admin\OrderController;
use App\Modules\Admin\Http\Controllers\PhotographerController;
use App\Modules\Admin\Http\Controllers\PhotographerCommissionController;
use App\Http\Controllers\Admin\PhotographerBankAccountController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// DASHBOARD ADMIN
Route::get('/dashboard', [
    DashboardController::class,
    'index',
])->name('dashboard');

// MANAJEMEN LAYANAN
Route::get('/services', function () {
    return view('photography::admin.services');
})->name('services');

// MANAJEMEN PERALATAN
Route::get('/equipment', function () {
    return view('photography::admin.equipment');
})->name('equipment');

// PROFIL STUDIO
Route::get('/studio', [
    StudioProfileController::class,
    'edit',
])->name('studio.edit');

Route::put('/studio', [
    StudioProfileController::class,
    'update',
])->name('studio.update');

// MANAJEMEN PESANAN
Route::get('/orders', [
    OrderController::class,
    'index',
])->name('orders.index');

Route::patch('/orders/{order}/status', [
    OrderController::class,
    'updateStatus',
])->name('orders.status');

// MANAJEMEN FOTOGRAFER
Route::get('/photographers', [
    PhotographerController::class,
    'index',
])->name('photographers.index');

Route::post('/photographers', [
    PhotographerController::class,
    'store',
])->name('photographers.store');

Route::patch('/photographers/{photographer}', [
    PhotographerController::class,
    'update',
])->name('photographers.update');

Route::delete('/photographers/{photographer}', [
    PhotographerController::class,
    'destroy',
])->name('photographers.destroy');

// MANAJEMEN KOMISI FOTOGRAFER
Route::get('/commissions', [
    PhotographerCommissionController::class,
    'index',
])->name('commissions.index');

Route::post('/commissions', [
    PhotographerCommissionController::class,
    'store',
])->name('commissions.store');

// MANAJEMEN REKENING BANK FOTOGRAFER
Route::get('/bank-accounts', [
    PhotographerBankAccountController::class,
    'index',
])->name('bank-accounts.index');

Route::patch('/bank-accounts/{bankAccount}/verify', [
    PhotographerBankAccountController::class,
    'verify',
])->name('bank-accounts.verify');

// RIWAYAT AUDIT LOG
Route::get('/audit-logs', [
    AuditLogController::class,
    'index',
])->name('audit-logs.index');
