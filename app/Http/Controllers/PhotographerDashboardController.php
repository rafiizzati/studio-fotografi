<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PhotographerDashboardController extends Controller
{
    public function index()
    {
        /** @var User $photographer */
        $photographer = Auth::user();

        $upcomingSchedules = $photographer->schedules()
            ->whereDate('schedule_date', '>=', today())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $totalUpcomingSchedules = $photographer->schedules()
            ->whereDate('schedule_date', '>=', today())
            ->count();

        $currentCommission = $photographer->commissions()
            ->whereDate('effective_from', '<=', today())
            ->where(function ($query) {
                $query->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', today());
            })
            ->latest('effective_from')
            ->first();

        $bankAccount = $photographer->bankAccounts()
            ->latest()
            ->first();

        return view('photographer.dashboard', compact(
            'photographer',
            'upcomingSchedules',
            'totalUpcomingSchedules',
            'currentCommission',
            'bankAccount'
        ));
    }
}
