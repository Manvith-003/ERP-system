<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('total_liters', 10, 2)->nullable()->after('opening_stock');
            $table->decimal('ml_per_unit', 10, 2)->nullable()->after('total_liters');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['total_liters', 'ml_per_unit']);
        });
    }
};
