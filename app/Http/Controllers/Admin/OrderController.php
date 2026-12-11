<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Daftar pesanan studio ini (sudah dibatasi otomatis per studio oleh model Order). */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) && array_key_exists($status, Order::STATUSES) ? $status : null;

        // Jumlah pesanan per status, untuk tab filter
        $counts = Order::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = Order::with(['customer', 'items'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders', compact('orders', 'counts', 'status'));
    }

    /** Ubah status pesanan sesuai alur yang diperbolehkan. */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(Order::STATUSES))],
        ]);

        $allowed = Order::TRANSITIONS[$order->status] ?? [];

        if (! in_array($data['status'], $allowed, true)) {
            return back()->withErrors([
                'status' => "Pesanan {$order->order_number} tidak bisa diubah dari "
                    . (Order::STATUSES[$order->status] ?? $order->status)
                    . ' ke ' . Order::STATUSES[$data['status']] . '.',
            ]);
        }

        $order->update(['status' => $data['status']]);

        return back()->with(
            'success',
            "Pesanan {$order->order_number} sekarang berstatus " . Order::STATUSES[$data['status']] . '.'
        );
    }
}