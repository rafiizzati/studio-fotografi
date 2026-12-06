<?php

namespace App\Policies;

use App\Models\PhotographyService;
use App\Models\User;

class PhotographyServicePolicy
{
    /**
     * Semua orang (termasuk guest) boleh melihat daftar layanan.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Hanya admin yang boleh melihat detail (untuk keperluan edit).
     */
    public function view(User $user, PhotographyService $service): bool
    {
        return $user->isAdmin() && $service->studio_id === $user->studio_id;
    }

    /**
     * Hanya admin yang boleh membuat layanan baru.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh mengubah layanan.
     */
    public function update(User $user, PhotographyService $service): bool
    {
        return $user->isAdmin() && $service->studio_id === $user->studio_id;
    }

    /**
     * Hanya admin yang boleh menghapus layanan.
     */
    public function delete(User $user, PhotographyService $service): bool
    {
        return $user->isAdmin() && $service->studio_id === $user->studio_id;
    }
}