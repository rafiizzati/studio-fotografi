<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Order;
use App\Models\PhotographyService;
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

    public function create(Request $request)
    {
        return view('booking', [
            'services'     => PhotographyService::where('status', 'active')->orderBy('price')->get(),
            'equipment'    => Equipment::where('stock', '>', 0)->orderBy('name')->get(),
            'sesi'         => self::SESI,
            'pilihLayanan' => (int) $request->query('layanan'),
            'pilihAlat'    => array_map('intval', (array) $request->query('alat', [])),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'      => ['required', 'exists:photography_services,id'],
            'tanggal'         => ['required', 'date', 'after_or_equal:today'],
            'sesi'            => ['required', 'in:pagi,siang,sore'],
            'equipment_ids'   => ['nullable', 'array'],
            'equipment_ids.*' => ['integer', 'exists:equipment,id'],
        ]);

        $service   = PhotographyService::where('status', 'active')->findOrFail($data['service_id']);
        $equipment = Equipment::whereIn('id', $data['equipment_ids'] ?? [])->where('stock', '>', 0)->get();
        $jadwal    = Carbon::parse($data['tanggal'] . ' ' . self::SESI[$data['sesi']]['jam']);

        $order = DB::transaction(function () use ($request, $service, $equipment, $jadwal) {
            // Satu sesi hanya untuk satu pesanan
            $terisi = Order::where('scheduled_at', $jadwal)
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

        return view('booking-sukses', ['order' => $order->load('items')]);
    }
}