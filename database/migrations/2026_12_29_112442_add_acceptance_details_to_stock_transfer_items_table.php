<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_transfer_items', function (Blueprint $table) {
            $table->decimal('missing_quantity', 12, 2)->default(0)->after('received_quantity');
            $table->decimal('damaged_quantity', 12, 2)->default(0)->after('missing_quantity');
            $table->string('received_image')->nullable()->after('damaged_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_transfer_items', function (Blueprint $table) {
            $table->dropColumn(['missing_quantity', 'damaged_quantity', 'received_image']);
        });
    }
};
