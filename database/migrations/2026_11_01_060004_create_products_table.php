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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_type')->default('single'); // single, variant, service
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('item_code')->unique(); // SKU / Item code
            $table->string('barcode_symbology')->default('CODE128');
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('warehouse')->default('1');
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->string('purchase_tax_type')->default('without_tax');
            $table->decimal('sales_price', 15, 2)->default(0);
            $table->string('sales_tax_type')->default('without_tax');
            $table->decimal('mrp', 15, 2)->default(0);
            $table->string('tax')->nullable(); // none, gst5, gst12, gst18
            $table->integer('opening_stock')->default(0);
            $table->date('opening_stock_date')->nullable();
            $table->integer('quantity_alert')->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
