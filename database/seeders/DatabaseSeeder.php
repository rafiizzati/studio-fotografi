<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Studio',
            'email' => 'admin@foto.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Fotografer Andi',
            'email' => 'fotografer@foto.test',
            'password' => Hash::make('password'),
            'role' => 'photographer',
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Budi',
            'email' => 'pelanggan@foto.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}