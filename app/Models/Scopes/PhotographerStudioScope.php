<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class PhotographerStudioScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        // Pengguna yang belum login tidak boleh melihat data.
        if (!$user) {
            $builder->whereRaw('1 = 0');
            return;
        }

        // Super Admin boleh melihat data seluruh studio.
        if ($user->role === 'super_admin') {
            return;
        }

        // Admin hanya melihat data fotografer di studionya.
        if ($user->role === 'admin') {
            $studioId = $user->studio_id ?? 0;

            $builder->whereHas('photographer', function (Builder $query) use ($studioId) {
                $query->where('studio_id', $studioId);
            });

            return;
        }

        // Fotografer hanya melihat data miliknya sendiri.
        if ($user->role === 'photographer') {
            $builder->where('photographer_id', $user->id);
            return;
        }

        // Customer dan role lainnya tidak boleh melihat data.
        $builder->whereRaw('1 = 0');
    }
}
