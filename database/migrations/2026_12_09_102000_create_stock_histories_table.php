<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // bulk | product
            $table->unsignedBigInteger('reference_id');
            $table->string('item_name');
            $table->string('variant_name')->nullable();
            $table->string('action'); // add | subtract
            $table->decimal('quantity', 12, 2);
            $table->string('unit')->default('units'); // ml | units
            $table->decimal('before_stock', 12, 2)->default(0);
            $table->decimal('after_stock', 12, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_histories');
    }
};
