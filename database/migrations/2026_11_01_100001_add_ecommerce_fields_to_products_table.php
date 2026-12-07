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
        Schema::table('products', function (Blueprint $table) {
            $table->json('specifications')->nullable()->after('description');
            $table->json('gallery_images')->nullable()->after('image');
            $table->string('video_url')->nullable()->after('gallery_images');
            $table->string('catalog_pdf')->nullable()->after('video_url');
            $table->string('tags')->nullable()->after('catalog_pdf');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->boolean('is_bestseller')->default(false)->after('is_featured');
            $table->boolean('is_new_arrival')->default(false)->after('is_bestseller');
            $table->boolean('is_trending')->default(false)->after('is_new_arrival');
            $table->boolean('cash_on_delivery')->default(true)->after('is_trending');
            $table->boolean('return_allowed')->default(true)->after('cash_on_delivery');
            $table->integer('return_window_days')->default(7)->after('return_allowed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'specifications',
                'gallery_images',
                'video_url',
                'catalog_pdf',
                'tags',
                'is_featured',
                'is_bestseller',
                'is_new_arrival',
                'is_trending',
                'cash_on_delivery',
                'return_allowed',
                'return_window_days',
            ]);
        });
    }
};
