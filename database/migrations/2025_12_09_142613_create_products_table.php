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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المادة
            $table->text('description')->nullable(); // وصف المادة
            $table->string('code')->unique(); // رمز المادة
            $table->decimal('height', 10, 2)->nullable(); // الطول
            $table->decimal('width', 10, 2)->nullable(); // العرض
            $table->decimal('price_c', 10, 2); // سعر بيع المفرق
            $table->decimal('price_b', 10, 2); // سعر بيع الجملة
            $table->decimal('price_offer_c', 10, 2)->nullable(); // سعر بيع الجملة
            $table->decimal('price_offer_b', 10, 2)->nullable(); // سعر بيع الجملة
            $table->string('package_unit'); // اسم وحدة التعبئة
            $table->integer('package_quantity'); // كمية وحدة التعبئة
            $table->boolean('comments_enabled')->nullable()->default(true); // امكانية التعليق
            $table->boolean('is_active')->nullable()->default(true); 
            $table->boolean('is_show')->nullable()->default(true); 
            // $table->string('image')->nullable();
            $table->foreignId('section_id')->nullable()->constrained('sections')->onDelete('set null'); // رقم القسم
            $table->integer('display_priority')->default(5); // أولوية العرض من 1-10
            $table->timestamps();
            // $table->softDeletes(); // للحذف الناعم
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
