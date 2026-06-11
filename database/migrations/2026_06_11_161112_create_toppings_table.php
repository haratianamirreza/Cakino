<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول مواد و افزودنی‌های قابل اضافه/کم کردن روی کیک
 * (مثل: شکلات اضافه، توت‌فرنگی، گردو، خامه)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toppings', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // نام افزودنی
            $table->string('slug')->unique();                // اسلاگ یکتا
            $table->text('description')->nullable();         // توضیحات
            $table->unsignedInteger('price')->default(0);    // قیمت افزودنی (تومان)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toppings');
    }
};
