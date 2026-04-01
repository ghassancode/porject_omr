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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->enum('unit_type', ['retail', 'wholesale'])->default('retail'); // قطاعي أو جملة
            $table->decimal('price_per_unit', 10, 2); // السعر وقت الإضافة
            $table->decimal('total_price', 10, 2); // الكمية × السعر
            $table->json('options')->nullable(); // خيارات إضافية (لون، حجم، إلخ)
            $table->timestamps();

            // فهرسة
            $table->index(['cart_id', 'product_id']);
            $table->unique(['cart_id', 'product_id', 'unit_type']); // لمنع التكرار
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
