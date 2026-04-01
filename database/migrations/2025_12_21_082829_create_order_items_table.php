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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');

            // نسخ بيانات المنتج وقت الشراء (للتاريخ)
            $table->string('product_name');
            $table->string('product_code');
            $table->decimal('product_price', 10, 2); // السعر وقت الشراء
            $table->enum('unit_type', ['retail', 'wholesale']); // نوع الوحدة

            // بيانات الطلب
            $table->integer('quantity');
            $table->decimal('price_per_unit', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->json('options')->nullable();

            // حالة الشحن لكل منتج
            $table->enum('item_status', ['pending', 'shipped', 'delivered', 'returned'])->default('pending');

            $table->timestamps();

            // فهرسة
            $table->index(['order_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
