<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Admin studio hanya boleh melihat data studionya sendiri.
 * Tamu, pelanggan, fotografer, dan super admin tidak dibatasi di sini;
 * halaman publik menyaring studio secara eksplisit.
 */
class StudioScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            // ?? 0 supaya admin tanpa studio tidak melihat data apa pun
            $builder->where($model->qualifyColumn('studio_id'), $user->studio_id ?? 0);
        }
    }
}