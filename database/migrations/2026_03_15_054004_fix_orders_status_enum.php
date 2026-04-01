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
        // Change status enum to varchar to allow more values
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
            $table->string('payment_method', 50)->default('cash')->change();
            $table->string('payment_status', 50)->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
