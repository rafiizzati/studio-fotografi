<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotographyService extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_hours',
        'status',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_hours' => 'integer',
        ];
    }
}
