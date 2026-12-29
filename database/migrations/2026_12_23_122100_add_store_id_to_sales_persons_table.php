<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_persons', function (Blueprint $table) {
            $table->unsignedBigInteger('store_id')->nullable()->after('created_by')->index();
        });
    }

    public function down(): void
    {
        Schema::table('sales_persons', function (Blueprint $table) {
            $table->dropColumn('store_id');
        });
    }
};
