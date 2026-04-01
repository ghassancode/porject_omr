<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('guest_name')->nullable()->after('user_id')->comment('اسم العميل غير المسجل');
            $table->string('guest_phone')->nullable()->after('guest_name')->comment('هاتف العميل غير المسجل');
            $table->string('guest_email')->nullable()->after('guest_phone')->comment('بريد العميل غير المسجل');
            $table->index(['guest_phone', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['guest_phone', 'order_number']);
            $table->dropColumn(['guest_name', 'guest_phone', 'guest_email']);
        });
    }
};

