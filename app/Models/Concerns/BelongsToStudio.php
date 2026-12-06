<?php

namespace App\Models\Concerns;

use App\Models\Scopes\StudioScope;
use App\Models\Studio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToStudio
{
    public static function bootBelongsToStudio(): void
    {
        static::addGlobalScope(new StudioScope());

        // Data baru yang dibuat admin otomatis menjadi milik studionya
        static::creating(function (Model $model) {
            $user = Auth::user();

            if ($model->getAttribute('studio_id') === null && $user && $user->role === 'admin') {
                $model->setAttribute('studio_id', $user->studio_id);
            }
        });
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }
}