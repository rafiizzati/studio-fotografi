<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Order;
use App\Models\PhotographyService;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public const SESI = [
        'pagi'  => ['label' => 'Pagi',  'jam' => '09:00'],
        'siang' => ['label' => 'Siang', 'jam' => '13:00'],
        'sore'  => ['label' => 'Sore',  'jam' => '16:30'],
    ];

    /** Layanan aktif milik satu studio (tanpa pembatasan akun yang login). */
    private function servicesOf(Studio $studio)
    {
        return PhotographyService::withoutGlobalScopes()
            ->where('studio_id', $studio->id)
            ->where('status', 'active');
    }

    /** Alat yang masih tersedia milik satu studio. */
    private function equipmentOf(Studio $studio)
    {
        return Equipment::withoutGlobalScopes()
            ->where('studio_id', $studio->id)
            ->where('stock', '>', 0);
    }

    public function create(Request $request, Studio $studio)
    {
        abort_unless($studio->isActive(), 404);

        return view('booking', [
            'studio'       => $studio,
            'services'     => $this->servicesOf($studio)->orderBy('price')->get(),
            'equipment'    => $this->equipmentOf($studio)->orderBy('name')->get(),
            'sesi'         => self::SESI,
            'pilihLayanan' => (int) $request->query('layanan'),
            'pilihAlat'    => array_map('intval', (array) $request->query('alat', [])),
        ]);
    }

    public function store(Request $request, Studio $studio)
    {
        abort_unless($studio->isActive(), 404);

        $data = $request->validate([
            'service_id'      => ['required', 'exists:photography_services,id'],
            'tanggal'         => ['required', 'date', 'after_or_equal:today'],
            'sesi'            => ['required', 'in:pagi,siang,sore'],
            'equipment_ids'   => ['nullable', 'array'],
            'equipment_ids.*' => ['integer', 'exists:equipment,id'],
        ]);

        // Layanan dan alat harus milik studio ini (404 jika dimanipulasi)
        $service   = $this->servicesOf($studio)->findOrFail($data['service_id']);
        $equipment = $this->equipmentOf($studio)->whereIn('id', $data['equipment_ids'] ?? [])->get();
        $jadwal    = Carbon::parse($data['tanggal'] . ' ' . self::SESI[$data['sesi']]['jam']);

        $order = DB::transaction(function () use ($request, $studio, $service, $equipment, $jadwal) {
            // Satu sesi hanya untuk satu pesanan di studio yang sama
            $terisi = Order::withoutGlobalScopes()
                ->where('studio_id', $studio->id)
                ->where('scheduled_at', $jadwal)
                ->where('status', '!=', 'cancelled')
                ->lockForUpdate()
                ->exists();

            if ($terisi) {
                throw ValidationException::withMessages([
                    'sesi' => 'Sesi ini sudah terisi. Pilih sesi atau tanggal lain.',
                ]);
            }

            $total = $service->price + $equipment->sum('rental_price_per_day');

            $order = Order::create([
                'studio_id'    => $studio->id,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'customer_id'  => $request->user()->id,
                'type'         => 'service',
                'status'       => 'pending',
                'total_amount' => $total,
                'scheduled_at' => $jadwal,
            ]);

            $order->items()->create([
                'item_type'      => 'service',
                'item_id'        => $service->id,
                'name_snapshot'  => $service->name,
                'price_snapshot' => $service->price,
                'quantity'       => 1,
                'line_total'     => $service->price,
            ]);

            foreach ($equipment as $e) {
                $order->items()->create([
                    'item_type'      => 'equipment',
                    'item_id'        => $e->id,
                    'name_snapshot'  => $e->name,
                    'price_snapshot' => $e->rental_price_per_day,
                    'quantity'       => 1,
                    'line_total'     => $e->rental_price_per_day,
                ]);
            }

            return $order;
        });

        return redirect()->route('booking.show', $order);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->customer_id === $request->user()->id, 403);

        return view('booking-sukses', ['order' => $order->load('items', 'studio')]);
    }
}