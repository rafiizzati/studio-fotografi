<?php

namespace App\Models;

use App\Models\Concerns\ScopedByPhotographerStudio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class PhotographerBankAccount extends Model
{
    use ScopedByPhotographerStudio;
    protected $fillable = [
        'photographer_id',
        'bank_name',
        'account_holder',
        'account_number',
        'verification_status',
        'verified_at',
        'verified_by',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'account_number' => 'encrypted',
        ];
    }

    // Relasi ke fotografer pemilik rekening
    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }

    // Relasi ke admin yang melakukan verifikasi
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Memeriksa apakah rekening sudah diverifikasi
    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    // Memeriksa apakah rekening ditolak
    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }
}
