<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Kamera', 'Lensa', 'Tripod', 'Lighting', 'Drone']).' '.fake()->word(),
            'brand' => fake()->randomElement(['Canon', 'Nikon', 'Sony', 'Fujifilm', 'DJI']),
            'specification' => fake()->sentence(),
            'rental_price_per_day' => fake()->numberBetween(1, 10) * 50000, // 50rb - 500rb
            'stock' => fake()->numberBetween(1, 5),
            'condition' => 'good',
        ];
    }
}