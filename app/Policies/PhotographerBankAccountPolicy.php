<?php

namespace App\Policies;

use App\Models\PhotographerBankAccount;
use App\Models\User;

class PhotographerBankAccountPolicy
{
    /**
     * Admin hanya dapat melihat daftar rekening.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin hanya dapat memverifikasi rekening
     * milik fotografer dari studionya sendiri.
     */
    public function verify(
        User $user,
        PhotographerBankAccount $bankAccount
    ): bool {
        return $user->isAdmin()
            && $bankAccount->photographer !== null
            && $bankAccount->photographer->role === 'photographer'
            && $bankAccount->photographer->studio_id === $user->studio_id;
    }
}
