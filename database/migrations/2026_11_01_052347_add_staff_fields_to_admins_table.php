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
        Schema::table('admins', function (Blueprint $table) {
            $table->string('staff_code')->nullable()->unique()->after('id');
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete()->after('address');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete()->after('role_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['warehouse_id']);
            $table->dropColumn(['staff_code', 'role_id', 'warehouse_id']);
        });
    }
};
