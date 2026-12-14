<?php

namespace App\Models;

use App\Models\Concerns\ScopedByPhotographerStudio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotographerCommission extends Model
{
    use ScopedByPhotographerStudio;
    protected $fillable = [
        'photographer_id',
        'commission_rate',
        'effective_from',
        'effective_until',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'decimal:2',
            'effective_from' => 'date',
            'effective_until' => 'date',
        ];
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }
}
