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
            $table->integer('stock_quantity')->nullable()->default(0)->after('package_quantity');
            $table->integer('min_stock_alert')->nullable()->default(10)->after('stock_quantity');
            $table->boolean('is_available')->nullable()->default(true)->after('is_show');

            // إضافة فهارس
            $table->index(['is_active', 'is_available', 'section_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
