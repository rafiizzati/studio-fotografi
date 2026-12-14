<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'city',
        'address',
        'description',
        'whatsapp',
        'logo',
        'status',
    ];

    /** Alamat studio memakai slug, mis. /studio/lumina */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function isActive(): bool
    
    {
        return $this->status === 'active';
    }

        /** Alamat gambar logo, atau null jika belum ada. */
    public function logoUrl(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /** Tautan WhatsApp (wa.me), atau null jika nomor kosong. Awalan 0 diganti 62. */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    public function services(): HasMany
    {
        return $this->hasMany(PhotographyService::class);
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'admin');
    }

    public function photographers(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'photographer');
    }
}