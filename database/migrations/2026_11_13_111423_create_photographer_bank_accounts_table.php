
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photographer_bank_accounts', function (Blueprint $table) {
            $table->id();

            // Relasi ke fotografer
            $table->foreignId('photographer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Informasi rekening bank
            $table->string('bank_name');
            $table->string('account_holder');
            $table->text('account_number');

            // Status verifikasi rekening
            $table->string('verification_status')->default('pending');

            // Informasi verifikasi oleh admin
            $table->timestamp('verified_at')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->index(
                ['photographer_id', 'verification_status'],
                'photographer_bank_verification_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photographer_bank_accounts');
    }
};
