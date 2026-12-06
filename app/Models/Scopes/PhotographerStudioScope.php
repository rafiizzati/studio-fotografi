<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Untuk data yang menempel pada fotografer (komisi, rekening, jadwal):
 * admin hanya melihat milik fotografer di studionya.
 */
class PhotographerStudioScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            $studioId = $user->studio_id ?? 0;

            $builder->whereHas('photographer', function (Builder $query) use ($studioId) {
                $query->where('studio_id', $studioId);
            });
        }
    }
}