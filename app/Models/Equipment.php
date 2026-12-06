<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStudio;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory, BelongsToStudio;

    protected $table = 'equipment';

    protected $fillable = [
        'studio_id',
        'name',
        'brand',
        'specification',
        'rental_price_per_day',
        'stock',
        'condition',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'rental_price_per_day' => 'integer',
            'stock' => 'integer',
        ];
    }
}
