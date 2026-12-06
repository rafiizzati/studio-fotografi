<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Aman dijalankan berulang: tidak menimpa akun yang sudah ada.
     * php artisan db:seed --class=SuperAdminSeeder
     */
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'super@foto.test']);

        if (! $user->exists) {
            $user->forceFill([
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'status' => 'active',
                'studio_id' => null,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}