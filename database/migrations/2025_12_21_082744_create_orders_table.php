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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', [
                'pending',       // قيد الانتظار
                'processing',    // قيد المعالجة
                'confirmed',     // تم التأكيد
                'shipped',       // تم الشحن
                'delivered',     // تم التسليم
                'cancelled',     // ملغي
                'refunded'       // تم الاسترجاع
            ])->default('pending');

            $table->decimal('subtotal', 10, 2); // المجموع قبل الخصم
            $table->decimal('discount', 10, 2)->default(0); // الخصم
            $table->decimal('tax', 10, 2)->default(0); // الضريبة
            $table->decimal('shipping_cost', 10, 2)->default(0); // تكلفة الشحن
            $table->decimal('total', 10, 2); // الإجمالي النهائي

            $table->string('shipping_address');
            $table->string('shipping_phone');
            $table->text('notes')->nullable(); // ملاحظات من العميل

            $table->enum('payment_method', ['cash', 'card', 'bank_transfer'])->default('cash');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // فهرسة
            $table->index(['user_id', 'status']);
            $table->index('order_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
