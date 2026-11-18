
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photographer_commissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('photographer_id')
                ->constrained('users');

            $table->decimal('commission_rate', 5, 2);

            $table->date('effective_from');
            $table->date('effective_until')->nullable();

            $table->timestamps();

            $table->index(
                ['photographer_id', 'effective_from'],
                'photographer_commission_effective_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photographer_commissions');
    }
};
