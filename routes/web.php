<?php

use App\Http\Controllers\StudioApiController;
use App\Services\NodeApiService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Daftar Studio
|--------------------------------------------------------------------------
*/

Route::get('/studios', [StudioApiController::class, 'index'])
    ->name('studios.index');

/*
|--------------------------------------------------------------------------
| Daftar Layanan Fotografi
|--------------------------------------------------------------------------
*/

Route::get('/services', [StudioApiController::class, 'services'])
    ->name('services.index');

/*
|--------------------------------------------------------------------------
| Daftar Peralatan Fotografi
|--------------------------------------------------------------------------
*/

Route::get('/equipment', [StudioApiController::class, 'equipment'])
    ->name('equipment.index');

/*
|--------------------------------------------------------------------------
| Test Koneksi Laravel ke Node.js API
|--------------------------------------------------------------------------
*/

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
