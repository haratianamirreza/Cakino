<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول دسته‌بندی انواع کیک (مثل: شکلاتی، میوه‌ای، فانتزی)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // نام دسته‌بندی
            $table->string('slug')->unique();         // اسلاگ یکتا برای URL
            $table->text('description')->nullable();  // توضیحات
            $table->string('image')->nullable();      // تصویر دسته‌بندی
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
