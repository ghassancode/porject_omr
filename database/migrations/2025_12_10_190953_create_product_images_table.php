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
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');


            // $table->string('original_name'); // الاسم الأصلي للصورة
            $table->string('filename'); // اسم الملف المخزن
            // $table->string('path'); // مسار الصورة
            // $table->string('thumbnail_path')->nullable(); // مسار الصورة المصغرة
            // $table->string('medium_path')->nullable(); // مسار الصورة متوسطة الحجم
            // $table->string('large_path')->nullable(); // مسار الصورة كبيرة الحجم
            $table->integer('display_order')->default(0); // ترتيب العرض
            $table->boolean('is_primary')->default(false); // صورة رئيسية
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
