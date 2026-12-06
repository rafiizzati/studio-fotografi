<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\PhotographyService;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleStudiosSeeder extends Seeder
{
    /**
     * Dua studio contoh agar fitur multi-studio bisa dicoba.
     * Aman dijalankan berulang.
     * php artisan db:seed --class=SampleStudiosSeeder
     */
    public function run(): void
    {
        $studios = [
            [
                'slug' => 'kenang-studio',
                'name' => 'Kenang Studio',
                'city' => 'Banyuwangi',
                'description' => 'Spesialis foto keluarga dan produk dengan suasana hangat.',
                'admin' => ['Admin Kenang', 'kenang@foto.test'],
                'services' => [
                    ['Keluarga', 'Foto Keluarga', 450000, 2, 'Sesi foto keluarga di studio dengan properti lengkap.'],
                    ['Produk', 'Foto Katalog Produk', 400000, 2, 'Foto produk untuk katalog dan marketplace.'],
                ],
                'equipment' => [
                    ['Kamera Nikon Z6 II', 'Nikon', 'Full-frame mirrorless, 24MP, 4K video.', 220000, 1],
                ],
            ],
            [
                'slug' => 'arunika-studio',
                'name' => 'Arunika Studio',
                'city' => 'Banyuwangi',
                'description' => 'Prewedding outdoor dan wisuda dengan tim lengkap.',
                'admin' => ['Admin Arunika', 'arunika@foto.test'],
                'services' => [
                    ['Prewedding', 'Prewedding Outdoor Premium', 2500000, 4, 'Prewedding outdoor dengan 2 fotografer dan tim rias.'],
                    ['Wisuda', 'Wisuda Plus', 400000, 1, 'Foto wisuda dengan cetak 5 lembar.'],
                ],
                'equipment' => [
                    ['Lighting Godox AD200', 'Godox', 'Flash portable 200Ws untuk foto outdoor.', 120000, 2],
                ],
            ],
        ];

        foreach ($studios as $data) {
            $studio = Studio::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'city' => $data['city'],
                    'description' => $data['description'],
                    'status' => 'active',
                ]
            );

            $admin = User::firstOrNew(['email' => $data['admin'][1]]);

            if (! $admin->exists) {
                $admin->forceFill([
                    'name' => $data['admin'][0],
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'status' => 'active',
                    'studio_id' => $studio->id,
                    'email_verified_at' => now(),
                ])->save();
            }

            foreach ($data['services'] as [$category, $name, $price, $hours, $desc]) {
                PhotographyService::firstOrCreate(
                    ['studio_id' => $studio->id, 'name' => $name],
                    [
                        'category' => $category,
                        'description' => $desc,
                        'price' => $price,
                        'duration_hours' => $hours,
                        'status' => 'active',
                    ]
                );
            }

            foreach ($data['equipment'] as [$name, $brand, $spec, $price, $stock]) {
                Equipment::firstOrCreate(
                    ['studio_id' => $studio->id, 'name' => $name],
                    [
                        'brand' => $brand,
                        'specification' => $spec,
                        'rental_price_per_day' => $price,
                        'stock' => $stock,
                        'condition' => 'good',
                    ]
                );
            }
        }
    }
}