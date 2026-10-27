<?php

namespace Database\Factories;

use App\Models\PhotographyService;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhotographyServiceFactory extends Factory
{
    protected $model = PhotographyService::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Prewedding', 'Wisuda', 'Produk', 'Event', 'Keluarga']).' '.fake()->word(),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(5, 50) * 100000, // 500rb - 5jt
            'duration_hours' => fake()->numberBetween(1, 4),
            'status' => 'active',
        ];
    }
}