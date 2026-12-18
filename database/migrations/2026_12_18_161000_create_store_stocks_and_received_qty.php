<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id')->index();
            $table->unsignedBigInteger('bulk_product_id')->index();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'bulk_product_id']);
        });

        Schema::table('stock_transfer_items', function (Blueprint $table) {
            $table->decimal('received_quantity', 12, 2)->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_stocks');

        Schema::table('stock_transfer_items', function (Blueprint $table) {
            $table->dropColumn('received_quantity');
        });
    }
};
