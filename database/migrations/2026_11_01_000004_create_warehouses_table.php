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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->nullable();
            $table->boolean('show_email_on_invoice')->default(true);
            $table->string('phone')->nullable();
            $table->boolean('show_phone_on_invoice')->default(true);
            $table->string('city')->nullable();
            $table->string('warehouse_logo')->nullable();
            $table->string('warehouse_dark_logo')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('bank_details')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->string('signature')->nullable();
            $table->string('customers_visibility')->default('all');
            $table->string('suppliers_visibility')->default('all');
            $table->string('products_visibility')->default('all');
            $table->string('pos_default_status')->default('delivered');
            $table->boolean('show_mrp_on_invoice')->default(true);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
