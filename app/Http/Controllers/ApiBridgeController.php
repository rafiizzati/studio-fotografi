<?php

namespace App\Http\Controllers;

use App\Services\StudioApiService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ApiBridgeController extends Controller
{
    public function loginForm(): View
    {
        return view('api-bridge.login');
    }

    public function login(
        Request $request,
        StudioApiService $api
    ): RedirectResponse {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $data = $api->login(
                $validated['email'],
                $validated['password']
            );

            $request->session()->regenerate();

            return redirect()
                ->route('api-bridge.dashboard')
                ->with('success', 'Berhasil terhubung ke API.');
        } catch (Throwable $e) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Login API gagal. Periksa email dan password.',
                ]);
        }
    }

    public function dashboard(
        StudioApiService $api
    ): View|RedirectResponse {
        try {
            return view('api-bridge.dashboard', [
                'profile' => $api->profile(),
                'studios' => $api->studios(),
                'services' => $api->services(),
                'equipment' => $api->equipment(),
                'bookings' => $api->bookings(),
            ]);
        } catch (Throwable $e) {
            return redirect()
                ->route('api-bridge.login')
                ->withErrors([
                    'email' => 'Sesi API tidak tersedia. Silakan login ulang.',
                ]);
        }
    }

    public function storeBooking(
        Request $request,
        StudioApiService $api
    ): RedirectResponse {
        $validated = $request->validate([
            'service_id' => ['required', 'integer'],
            'studio_id' => ['required', 'integer'],
            'scheduled_at' => ['required', 'date'],
        ]);

        try {
            $api->createBooking($validated);

            return back()->with(
                'success',
                'Pemesanan berhasil dikirim ke API.'
            );
        } catch (Throwable $e) {
            return back()->withErrors([
                'booking' => 'Pemesanan gagal dikirim.',
            ]);
        }
    }

    public function logout(
        Request $request,
        StudioApiService $api
    ): RedirectResponse {
        $api->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('api-bridge.login');
    }
}