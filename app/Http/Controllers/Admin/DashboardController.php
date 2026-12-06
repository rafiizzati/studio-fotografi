<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\PhotographerBankAccount;
use App\Models\PhotographerSchedule;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $studioId = auth()->user()->studio_id;

        // Akun admin dan fotografer milik studio ini
        $totalUsers = User::whereIn('role', ['admin', 'photographer'])
            ->where('studio_id', $studioId)
            ->count();

        $totalPhotographers = User::where('role', 'photographer')
            ->where('studio_id', $studioId)
            ->where('status', 'active')
            ->count();

        // Pelanggan yang pernah memesan di studio ini
        // (Order sudah otomatis dibatasi per studio)
        $totalCustomers = Order::distinct()->count('customer_id');

        // Statistik pesanan studio ini
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $totalOrderValue = Order::sum('total_amount');

        // Statistik rekening fotografer
        $pendingBankAccounts = PhotographerBankAccount::where(
            'verification_status',
            'pending'
        )->count();

        // Jadwal pemotretan mendatang
        $upcomingSchedules = PhotographerSchedule::with('photographer')
            ->whereDate('schedule_date', '>=', now()->toDateString())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        // Aktivitas Admin terbaru
        $recentActivities = AuditLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalPhotographers',
            'totalCustomers',
            'totalOrders',
            'pendingOrders',
            'totalOrderValue',
            'pendingBankAccounts',
            'upcomingSchedules',
            'recentActivities'
        ));
    }
}