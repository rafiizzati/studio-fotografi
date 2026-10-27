<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('item_type', 20);
            $table->unsignedBigInteger('item_id');
            $table->string('name_snapshot', 150);
            $table->unsignedBigInteger('price_snapshot');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('line_total');
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};