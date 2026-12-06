<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\PhotographyService;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Lumina Studio dibuat oleh migrasi (studio pertama)
        $lumina = Studio::where('slug', 'lumina')->firstOrFail();
        $lumina->update(['city' => 'Banyuwangi']);

        // 1. Akun Demo (Role-Based)
        User::factory()->create([
            'name' => 'Admin Lumina',
            'email' => 'lumina@foto.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'studio_id' => $lumina->id,
        ]);

        User::factory()->create([
            'name' => 'Fotografer Andi',
            'email' => 'fotografer@foto.test',
            'password' => Hash::make('password'),
            'role' => 'photographer',
            'studio_id' => $lumina->id,
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Budi',
            'email' => 'pelanggan@foto.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // 2. Data Layanan Fotografi
        PhotographyService::create([
            'studio_id' => $lumina->id,
            'category' => 'Prewedding',
            'name' => 'Prewedding',
            'description' => 'Sesi foto prewedding dengan 2 fotografer dan 1 asisten.',
            'price' => 1500000,
            'duration_hours' => 3,
            'status' => 'active',
        ]);

        PhotographyService::create([
            'studio_id' => $lumina->id,
            'category' => 'Wisuda',
            'name' => 'Wisuda',
            'description' => 'Sesi foto wisuda di studio atau outdoor.',
            'price' => 350000,
            'duration_hours' => 1,
            'status' => 'active',
        ]);

        PhotographyService::create([
            'studio_id' => $lumina->id,
            'category' => 'Produk',
            'name' => 'Produk UMKM',
            'description' => 'Sesi foto produk untuk katalog online.',
            'price' => 500000,
            'duration_hours' => 2,
            'status' => 'active',
        ]);

        // 3. Data Peralatan Fotografi
        Equipment::create([
            'studio_id' => $lumina->id,
            'name' => 'Kamera Canon EOS R6',
            'brand' => 'Canon',
            'specification' => 'Full-frame mirrorless, 20MP, 4K video.',
            'rental_price_per_day' => 250000,
            'stock' => 2,
            'condition' => 'good',
        ]);

        Equipment::create([
            'studio_id' => $lumina->id,
            'name' => 'Lensa Sony 24-70mm f/2.8',
            'brand' => 'Sony',
            'specification' => 'Zoom lens, aperture f/2.8, E-mount.',
            'rental_price_per_day' => 150000,
            'stock' => 3,
            'condition' => 'good',
        ]);

        Equipment::create([
            'studio_id' => $lumina->id,
            'name' => 'Lighting Godox SL-60W',
            'brand' => 'Godox',
            'specification' => 'LED video light 60W, daylight.',
            'rental_price_per_day' => 75000,
            'stock' => 4,
            'condition' => 'good',
        ]);

        // 4. Super admin dan studio contoh
        $this->call([
            SuperAdminSeeder::class,
            SampleStudiosSeeder::class,
        ]);
    }
}