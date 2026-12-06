<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\PhotographyService;
use App\Models\Studio;
use App\Support\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman publik multi-studio.
 * Query memakai withoutGlobalScopes() supaya admin yang sedang login
 * tetap melihat semua studio saat menjelajah situs, bukan hanya studionya.
 */
class StudioPageController extends Controller
{
    /** Beranda: daftar studio, bisa disaring dengan ?kategori=Prewedding */
    public function index(Request $request): View
    {
        $kategori = in_array($request->query('kategori'), ServiceCategory::ALL, true)
            ? $request->query('kategori')
            : null;

        $activeStudios = Studio::active()->orderBy('name')->get();
        $studioIds = $activeStudios->pluck('id')->all();

        $services = PhotographyService::withoutGlobalScopes()
            ->whereIn('studio_id', $studioIds)
            ->where('status', 'active')
            ->orderBy('price')
            ->get()
            ->groupBy('studio_id');

        $equipment = Equipment::withoutGlobalScopes()
            ->whereIn('studio_id', $studioIds)
            ->where('stock', '>', 0)
            ->get()
            ->groupBy('studio_id');

        // Studio tampil hanya jika punya layanan aktif (dan cocok dengan kategori yang dipilih)
        $studios = $activeStudios->filter(function (Studio $studio) use ($services, $kategori) {
            $list = $services->get($studio->id);

            if (! $list) {
                return false;
            }

            return $kategori === null || $list->contains('category', $kategori);
        })->values();

        return view('welcome', compact('studios', 'services', 'equipment', 'kategori'));
    }

    /** Halaman satu studio: paket dan alat sewanya. */
    public function show(Studio $studio): View
    {
        abort_unless($studio->isActive(), 404);

        $services = PhotographyService::withoutGlobalScopes()
            ->where('studio_id', $studio->id)
            ->where('status', 'active')
            ->orderBy('price')
            ->get();

        $equipment = Equipment::withoutGlobalScopes()
            ->where('studio_id', $studio->id)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('studio.show', compact('studio', 'services', 'equipment'));
    }
}