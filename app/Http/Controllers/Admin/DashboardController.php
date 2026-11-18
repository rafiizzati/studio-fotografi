<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PhotographerSchedule;
use App\Models\AuditLog;
use App\Models\PhotographerBankAccount;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik pengguna
        $totalUsers = User::count();

        $totalPhotographers = User::where('role', 'photographer')
            ->where('status', 'active')
            ->count();

        $totalCustomers = User::where('role', 'customer')
            ->where('status', 'active')
            ->count();

        // Statistik pesanan
        $totalOrders = DB::table('orders')->count();

        $pendingOrders = DB::table('orders')
            ->where('status', 'pending')
            ->count();

        $totalOrderValue = DB::table('orders')
            ->sum('total_amount');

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
