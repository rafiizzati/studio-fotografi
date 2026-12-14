<?php

namespace Database\Factories;

use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudioFactory extends Factory
{
    protected $model = Studio::class;

    public function definition(): array
    {
        $name = fake()->company();

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(),
            'city' => fake()->city(),
            'address' => fake()->address(),
            'description' => fake()->sentence(),
            'whatsapp' => '081234567890',
            'logo' => null,
            'status' => 'active',
        ];
    }
}
