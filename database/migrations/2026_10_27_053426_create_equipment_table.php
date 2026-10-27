<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('brand', 100);
            $table->text('specification')->nullable();
            $table->unsignedBigInteger('rental_price_per_day');
            $table->unsignedInteger('stock')->default(1);
            $table->string('condition', 20)->default('good');
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};