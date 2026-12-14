<?php

namespace App\Http\Controllers;

use App\Services\NodeApiService;
use Illuminate\Http\Client\ConnectionException;

class StudioApiController extends Controller
{
    /**
     * Menampilkan daftar studio.
     */
    public function index(NodeApiService $api)
    {
        try {
            $response = $api->get('/studios');

            if (! $response->successful()) {
                return view('studio.index', [
                    'studios' => [],
                    'error' => 'Gagal mengambil data studio dari server.',
                ]);
            }

            return view('studio.index', [
                'studios' => $response->json('data', []),
                'error' => null,
            ]);

        } catch (ConnectionException $e) {
            return view('studio.index', [
                'studios' => [],
                'error' => 'Server Node.js tidak dapat dihubungi.',
            ]);
        }
    }

    /**
     * Menampilkan daftar layanan fotografi.
     */
    public function services(NodeApiService $api)
    {
        try {
            $response = $api->get('/services');

            if (! $response->successful()) {
                return view('studio.services', [
                    'services' => [],
                    'error' => 'Gagal mengambil data layanan.',
                ]);
            }

            return view('studio.services', [
                'services' => $response->json('data', []),
                'error' => null,
            ]);

        } catch (ConnectionException $e) {
            return view('studio.services', [
                'services' => [],
                'error' => 'Server Node.js tidak dapat dihubungi.',
            ]);
        }
    }

    /**
     * Menampilkan daftar peralatan fotografi.
     */
    public function equipment(NodeApiService $api)
    {
        try {
            $response = $api->get('/equipment');

            if (! $response->successful()) {
                return view('studio.equipment', [
                    'equipment' => [],
                    'error' => 'Gagal mengambil data peralatan.',
                ]);
            }

            return view('studio.equipment', [
                'equipment' => $response->json('data', []),
                'error' => null,
            ]);

        } catch (ConnectionException $e) {
            return view('studio.equipment', [
                'equipment' => [],
                'error' => 'Server Node.js tidak dapat dihubungi.',
            ]);
        }
    }
}
