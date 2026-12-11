<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudioApplication extends Model
{
    public const STATUSES = [
        'pending'  => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'name',
        'city',
        'pj_name',
        'email',
        'whatsapp',
        'categories',
        'description',
        'portfolio',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'studio_id',
    ];

    protected function casts(): array
    {
        return [
            'categories'  => 'array',
            'portfolio'   => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    /** Studio yang dibuat saat pengajuan disetujui. */
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    /** Super admin yang meninjau pengajuan. */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}