<?php

namespace App\Http\Controllers;

use App\Models\PhotographerSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotographerScheduleController extends Controller
{
    /**
     * Menampilkan daftar jadwal fotografer.
     */
    public function index(): View
    {
        $schedules = PhotographerSchedule::query()
            ->where('photographer_id', auth()->id())
            ->orderByDesc('schedule_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('photographer.schedules', compact('schedules'));
    }

    /**
     * Menambahkan jadwal fotografer.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'schedule_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
        ]);

        // Memeriksa bentrok jadwal fotografer.
        $overlap = PhotographerSchedule::query()
            ->where('photographer_id', $request->user()->id)
            ->whereDate('schedule_date', $data['schedule_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($overlap) {
            return back()
                ->withErrors([
                    'start_time' => 'Jadwal bertabrakan dengan jadwal yang sudah ada.',
                ])
                ->withInput();
        }

        PhotographerSchedule::create([
            'photographer_id' => $request->user()->id,
            'schedule_date' => $data['schedule_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => 'available',
        ]);

        return redirect()
            ->route('photographer.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Menghapus jadwal fotografer.
     */
    public function destroy(
        Request $request,
        PhotographerSchedule $schedule
    ): RedirectResponse {
        abort_unless(
            $schedule->photographer_id === $request->user()->id,
            403
        );

        $schedule->delete();

        return redirect()
            ->route('photographer.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
