<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'studio_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1) . Str::substr($initials, -1)
            : $initials;
    }
    /** Admin studio: aktif, dan studionya juga aktif. */
    public function isAdmin(): bool
    {
        return $this->role === 'admin'
            && $this->status === 'active'
            && $this->studioIsActive();
    }

    /** Super admin: mengelola seluruh studio, tidak terikat ke satu studio. */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin' && $this->status === 'active';
    }

    public function isPhotographer(): bool
    {
        return $this->role === 'photographer'
            && $this->status === 'active'
            && $this->studioIsActive();
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer' && $this->status === 'active';
    }
    private function studioIsActive(): bool
    {
        return $this->studio?->status === 'active';
    }

    // Studio tempat admin/fotografer ini bekerja (null untuk super admin & pelanggan)
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }
    // Relasi ke jadwal fotografer
    public function schedules(): HasMany
    {
        return $this->hasMany(PhotographerSchedule::class, 'photographer_id');
    }

    // Relasi ke riwayat komisi fotografer
    public function commissions(): HasMany
    {
        return $this->hasMany(PhotographerCommission::class, 'photographer_id');
    }

    // Relasi ke rekening bank fotografer
    public function bankAccounts(): HasMany
    {
        return $this->hasMany(PhotographerBankAccount::class, 'photographer_id');
    }

    // Relasi ke riwayat aktivitas admin
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
