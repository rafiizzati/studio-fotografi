<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Menampilkan daftar fotografer.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Menambahkan fotografer baru.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Mengubah data fotografer.
     */
    public function update(User $user, User $photographer): bool
    {
        return $user->isAdmin()
            && $photographer->role === 'photographer';
    }

    /**
     * Menghapus fotografer.
     */
    public function delete(User $user, User $photographer): bool
    {
        return $user->isAdmin()
            && $photographer->role === 'photographer'
            && $user->id !== $photographer->id;
    }
}
