<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Admin\Http\Requests\StorePhotographerRequest;
use App\Modules\Admin\Http\Requests\UpdatePhotographerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PhotographerController extends Controller
{
    /**
     * Menampilkan daftar fotografer.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $photographers = User::query()
            ->where('role', 'photographer')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'admin::admin.photographers',
            compact('photographers')
        );
    }

    /**
     * Menambahkan fotografer baru.
     */
    public function store(
        StorePhotographerRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $photographer = DB::transaction(function () use ($data) {
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Str::random(48),
                'role' => 'photographer',
                'status' => 'active',
            ]);
        });

        // Mengirim tautan verifikasi email.
        $photographer->sendEmailVerificationNotification();

        // Mengirim tautan untuk mengatur password.
        $passwordStatus = Password::sendResetLink([
            'email' => $photographer->email,
        ]);

        $message = 'Fotografer berhasil ditambahkan.';

        if ($passwordStatus !== Password::RESET_LINK_SENT) {
            $message .= ' Namun tautan pengaturan password belum berhasil dikirim.';
        } else {
            $message .= ' Tautan pengaturan password telah dikirim.';
        }

        return redirect()
            ->route('admin.photographers.index')
            ->with('success', $message);
    }

    /**
     * Mengubah data fotografer.
     */
    public function update(
        UpdatePhotographerRequest $request,
        User $photographer
    ): RedirectResponse {
        $data = $request->validated();

        $photographer->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.photographers.index')
            ->with('success', 'Data fotografer berhasil diperbarui.');
    }

    /**
     * Menghapus fotografer.
     */
    public function destroy(User $photographer): RedirectResponse
    {
        Gate::authorize('delete', $photographer);

        if ($photographer->role !== 'photographer') {
            abort(404);
        }

        $photographer->delete();

        return redirect()
            ->route('admin.photographers.index')
            ->with('success', 'Fotografer berhasil dihapus.');
    }
}
