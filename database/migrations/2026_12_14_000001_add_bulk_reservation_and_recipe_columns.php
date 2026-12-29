<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bulk_products', function (Blueprint $table) {
            if (!Schema::hasColumn('bulk_products', 'reserved_ml')) {
                $table->decimal('reserved_ml', 12, 2)->default(0)->after('remaining_ml');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'oil_bulk_id')) {
                $table->unsignedBigInteger('oil_bulk_id')->nullable()->after('bulk_product_id');
            }
            if (!Schema::hasColumn('products', 'essence_bulk_id')) {
                $table->unsignedBigInteger('essence_bulk_id')->nullable()->after('oil_bulk_id');
            }
            if (!Schema::hasColumn('products', 'oil_ml_per_unit')) {
                $table->decimal('oil_ml_per_unit', 10, 2)->nullable()->after('essence_bulk_id');
            }
            if (!Schema::hasColumn('products', 'essence_ml_per_unit')) {
                $table->decimal('essence_ml_per_unit', 10, 2)->nullable()->after('oil_ml_per_unit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bulk_products', function (Blueprint $table) {
            if (Schema::hasColumn('bulk_products', 'reserved_ml')) {
                $table->dropColumn('reserved_ml');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('products', 'oil_bulk_id') ? 'oil_bulk_id' : null,
                Schema::hasColumn('products', 'essence_bulk_id') ? 'essence_bulk_id' : null,
                Schema::hasColumn('products', 'oil_ml_per_unit') ? 'oil_ml_per_unit' : null,
                Schema::hasColumn('products', 'essence_ml_per_unit') ? 'essence_ml_per_unit' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
