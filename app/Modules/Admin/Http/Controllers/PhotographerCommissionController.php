<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PhotographerCommission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PhotographerCommissionController extends Controller
{
    // Menampilkan halaman daftar komisi
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $photographers = User::query()
            ->where('role', 'photographer')
            ->where('studio_id', auth()->user()->studio_id)
            ->orderBy('name')
            ->get();

        $commissions = PhotographerCommission::with('photographer')
            ->orderBy('effective_from', 'desc')
            ->paginate(10);

        return view('admin::admin.commissions', compact(
            'photographers',
            'commissions'
        ));
    }

    // Menyimpan komisi baru
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('viewAny', User::class);

        $data = $request->validate([
            'photographer_id' => [
                'required',
                'exists:users,id',
            ],
            'commission_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'effective_from' => [
                'required',
                'date',
            ],
            'effective_until' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
        ]);

        $photographer = User::findOrFail($data['photographer_id']);

                if ($photographer->role !== 'photographer' || $photographer->studio_id !== $request->user()->studio_id) {
            return back()->withErrors([
                'photographer_id' => 'Pengguna yang dipilih bukan fotografer.',
            ])->withInput();
        }

        // Memeriksa apakah periode komisi bertabrakan
        $effectiveUntil = $data['effective_until'] ?? null;

        $overlap = PhotographerCommission::where(
            'photographer_id',
            $photographer->id
        )
            ->whereDate(
                'effective_from',
                '<=',
                $effectiveUntil ?? '9999-12-31'
            )
            ->where(function ($query) use ($data) {
                $query->whereNull('effective_until')
                    ->orWhereDate(
                        'effective_until',
                        '>=',
                        $data['effective_from']
                    );
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'effective_from' => 'Periode komisi bertabrakan dengan periode komisi yang sudah ada.',
            ])->withInput();
        }

        // Menyimpan data komisi
        PhotographerCommission::create([
            'photographer_id' => $photographer->id,
            'commission_rate' => $data['commission_rate'],
            'effective_from' => $data['effective_from'],
            'effective_until' => $effectiveUntil,
        ]);

        return redirect()
            ->route('admin.commissions.index')
            ->with('success', 'Komisi fotografer berhasil ditambahkan.');
    }
}
