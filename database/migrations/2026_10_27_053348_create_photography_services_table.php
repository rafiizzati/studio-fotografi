<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photography_services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('duration_hours')->default(1);
            $table->string('status', 20)->default('active');
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photography_services');
    }
};