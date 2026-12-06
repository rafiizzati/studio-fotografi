<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudioController extends Controller
{
    /** Daftar semua studio beserta ringkasannya. */
    public function index(): View
    {
        $studios = Studio::query()
            ->withCount(['services', 'equipment', 'photographers', 'orders'])
            ->orderBy('name')
            ->get();

        return view('super.studios', compact('studios'));
    }

    /** Detail satu studio (hanya baca). */
    public function show(Studio $studio): View
    {
        $studio->load(['admins', 'photographers', 'services', 'equipment']);

        $recentOrders = Order::with('customer')
            ->where('studio_id', $studio->id)
            ->latest()
            ->take(10)
            ->get();

        return view('super.studio-show', compact('studio', 'recentOrders'));
    }

    /** Aktifkan atau nonaktifkan studio. */
    public function toggle(Studio $studio): RedirectResponse
    {
        $studio->update([
            'status' => $studio->isActive() ? 'inactive' : 'active',
        ]);

        return back()->with(
            'success',
            $studio->isActive()
                ? "Studio {$studio->name} diaktifkan."
                : "Studio {$studio->name} dinonaktifkan. Admin dan fotografernya tidak bisa masuk."
        );
    }
}