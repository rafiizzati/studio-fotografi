<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Tabel yang dimiliki sebuah studio. */
    private array $tables = [
        'users',
        'photography_services',
        'equipment',
        'orders',
        'audit_logs',
    ];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('studio_id')
                    ->nullable()
                    ->constrained('studios')
                    ->restrictOnDelete();
            });
        }

        Schema::table('photography_services', function (Blueprint $table) {
            $table->string('category', 30)->nullable()->after('name');
        });

        // Lumina Studio = studio pertama. Seluruh data lama masuk ke sini.
        $now = now();

        $luminaId = DB::table('studios')->insertGetId([
            'name' => 'Lumina Studio',
            'slug' => 'lumina',
            'description' => 'Sesi foto profesional dan sewa kamera, lensa, serta lighting dalam satu tempat.',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('photography_services')->update(['studio_id' => $luminaId]);
        DB::table('equipment')->update(['studio_id' => $luminaId]);
        DB::table('orders')->update(['studio_id' => $luminaId]);
        DB::table('audit_logs')->update(['studio_id' => $luminaId]);
        DB::table('users')
            ->whereIn('role', ['admin', 'photographer'])
            ->update(['studio_id' => $luminaId]);

        // Tebak kategori layanan lama dari namanya
        foreach (DB::table('photography_services')->get(['id', 'name']) as $service) {
            $name = strtolower($service->name);

            $category = match (true) {
                str_contains($name, 'wisuda') => 'Wisuda',
                str_contains($name, 'wedding') || str_contains($name, 'nikah') => 'Prewedding',
                str_contains($name, 'produk') || str_contains($name, 'umkm') || str_contains($name, 'katalog') => 'Produk',
                str_contains($name, 'keluarga') || str_contains($name, 'family') => 'Keluarga',
                default => null,
            };

            DB::table('photography_services')
                ->where('id', $service->id)
                ->update(['category' => $category]);
        }
    }

    public function down(): void
    {
        Schema::table('photography_services', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        foreach (array_reverse($this->tables) as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('studio_id');
            });
        }
    }
};