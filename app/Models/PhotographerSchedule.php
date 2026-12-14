<?php

namespace App\Models;

use App\Models\Concerns\ScopedByPhotographerStudio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotographerSchedule extends Model
{
    use ScopedByPhotographerStudio;
    protected $fillable = [
        'photographer_id',
        'schedule_date',
        'start_time',
        'end_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
        ];
    }

    /**
     * Relasi ke fotografer (User dengan role photographer).
     */
    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }
}