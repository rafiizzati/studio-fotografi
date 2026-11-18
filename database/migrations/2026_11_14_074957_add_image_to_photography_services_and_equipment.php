
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photography_services', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->string('image')->nullable()->after('specification');
        });
    }

    public function down(): void
    {
        Schema::table('photography_services', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('equipment', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
