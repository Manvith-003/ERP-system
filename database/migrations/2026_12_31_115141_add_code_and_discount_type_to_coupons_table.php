<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->string('code', 50)->nullable()->unique()->after('name');
            $table->string('discount_type', 20)->default('percentage')->after('code');
            $table->decimal('discount_amount', 10, 2)->nullable()->after('discount_percentage');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'discount_type', 'discount_amount']);
        });
    }
};
