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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            
            // شريط الأخبار
            $table->longText('news_ticker_content')->nullable()->comment('محتوى شريط الأخبار');
            $table->boolean('news_ticker_active')->default(true)->comment('تفعيل شريط الأخبار');
            
            // سعر صرف الدولار
            $table->decimal('usd_rate', 10, 2)->default(14000.00)->comment('سعر صرف الدولار');
            
            // إعدادات العرض
            $table->boolean('show_prices_in_usd')->default(true)->comment('عرض الأسعار بالدولار');
            $table->boolean('show_prices_in_syp')->default(true)->comment('عرض الأسعار بالليرة');
            $table->decimal('profit_percentage', 5, 2)->nullable()->comment('نسبة الربح %');
            
            // إعدادات عامة
            $table->string('site_name')->default('متجر إلكتروني')->comment('اسم الموقع');
            $table->string('site_logo')->nullable()->comment('شعار الموقع');
            
            // إعدادات التواصل
            $table->string('contact_email')->nullable()->comment('البريد الإلكتروني');
            $table->string('contact_phone')->nullable()->comment('رقم الهاتف');
            $table->string('contact_address')->nullable()->comment('العنوان');
            $table->text('social_links')->nullable()->comment('روابط السوشيال ميديا JSON');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};