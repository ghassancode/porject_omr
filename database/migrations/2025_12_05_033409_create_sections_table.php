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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamps();
            // Foreign key constraint
            $table->foreign('parent_id')->references('id')->on('sections')->onDelete('cascade'); // عند حذف الأب، يتم حذف الأبناء تلقائيًا
            $table->string('slug')->unique()->nullable(); // رابط القسم
        
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
