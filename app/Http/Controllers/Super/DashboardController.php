<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Studio;
use App\Models\StudioApplication;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $studios = Studio::query()
            ->withCount([
                'services',
                'equipment',
                'photographers',
                'orders',
            ])
            ->withSum('orders', 'total_amount')
            ->orderBy('name')
            ->get();

        $stats = [
            'studios' => $studios->count(),

            'active' => $studios
                ->where('status', 'active')
                ->count(),

            'inactive' => $studios
                ->where('status', 'inactive')
                ->count(),

            'admins' => User::query()
                ->where('role', 'admin')
                ->count(),

            'photographers' => User::query()
                ->where('role', 'photographer')
                ->count(),

            'pending_applications' => StudioApplication::query()
                ->where('status', 'pending')
                ->count(),

            'orders' => $studios->sum('orders_count'),

            'value' => $studios->sum('orders_sum_total_amount'),
        ];

        $recentOrders = Order::with([
            'studio',
            'customer',
        ])
            ->latest()
            ->take(8)
            ->get();

        return view(
            'super.dashboard',
            compact('studios', 'stats', 'recentOrders')
        );
    }
}
