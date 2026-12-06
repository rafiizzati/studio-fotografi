<?php

namespace App\Models\Concerns;

use App\Models\Concerns\BelongsToStudio;
use App\Models\Scopes\PhotographerStudioScope;

trait ScopedByPhotographerStudio
{
    public static function bootScopedByPhotographerStudio(): void
    {
        static::addGlobalScope(new PhotographerStudioScope());
    }
}