<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use App\Models\StudioApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Super admin meninjau pengajuan studio baru.
 */
class StudioApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $status = is_string($status)
            && array_key_exists($status, StudioApplication::STATUSES)
                ? $status
                : 'pending';

        $counts = StudioApplication::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $applications = StudioApplication::with([
            'studio',
            'reviewer',
        ])
            ->where('status', $status)
            ->latest()
            ->get();

        return view(
            'super.applications',
            compact('applications', 'counts', 'status')
        );
    }

    /**
     * Setujui pengajuan:
     * buat studio aktif dan akun admin.
     */
    public function approve(
        Request $request,
        StudioApplication $application
    ): RedirectResponse {
        if ($application->status !== 'pending') {
            return back()->withErrors([
                'application' => 'Pengajuan ini sudah ditinjau sebelumnya.',
            ]);
        }

        if (User::where('email', $application->email)->exists()) {
            return back()->withErrors([
                'application' => "Email {$application->email} sudah dipakai akun lain. "
                    . 'Tolak pengajuan ini dan minta pendaftar memakai email berbeda.',
            ]);
        }

        $password = Str::random(10);

        $studio = DB::transaction(function () use (
            $application,
            $request,
            $password
        ) {
            $studio = Studio::create([
                'name'        => $application->name,
                'slug'        => $this->uniqueSlug($application->name),
                'city'        => $application->city,
                'description' => $application->description,
                'whatsapp'    => $application->whatsapp,
                'status'      => 'active',
            ]);

            $admin = new User();

            $admin->forceFill([
                'name'              => $application->pj_name,
                'email'             => $application->email,
                'password'          => Hash::make($password),
                'role'              => 'admin',
                'status'            => 'active',
                'studio_id'         => $studio->id,
                'email_verified_at' => now(),
            ])->save();

            $application->update([
                'status'      => 'approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'studio_id'   => $studio->id,
            ]);

            return $studio;
        });

        return back()->with('credentials', [
            'studio'   => $studio->name,
            'email'    => $application->email,
            'password' => $password,
        ]);
    }

    /**
     * Tolak pengajuan dengan alasan.
     */
    public function reject(
        Request $request,
        StudioApplication $application
    ): RedirectResponse {
        if ($application->status !== 'pending') {
            return back()->withErrors([
                'application' => 'Pengajuan ini sudah ditinjau sebelumnya.',
            ]);
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'Tulis alasan penolakan.',
        ]);

        $application->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['reason'],
            'reviewed_by'      => $request->user()->id,
            'reviewed_at'      => now(),
        ]);

        return back()->with(
            'success',
            "Pengajuan {$application->name} ditolak."
        );
    }

    /**
     * Buat ulang kata sandi sementara admin studio.
     */
    public function resetPassword(
        StudioApplication $application
    ): RedirectResponse {
        $admin = $application->status === 'approved'
            ? User::where('email', $application->email)
                ->where('studio_id', $application->studio_id)
                ->where('role', 'admin')
                ->first()
            : null;

        if (! $admin) {
            return back()->withErrors([
                'application' => 'Akun admin untuk pengajuan ini tidak ditemukan.',
            ]);
        }

        $password = Str::random(10);

        $admin->forceFill([
            'password' => Hash::make($password),
        ])->save();

        return back()->with('credentials', [
            'studio'   => $application->name,
            'email'    => $admin->email,
            'password' => $password,
        ]);
    }

    /**
     * Membuat slug studio yang unik.
     */
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'studio';

        $slug = $base;
        $i = 2;

        while (Studio::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
