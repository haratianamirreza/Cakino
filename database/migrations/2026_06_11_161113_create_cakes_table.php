<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول کیک‌های پایه که کاربر می‌تواند آن‌ها را سفارشی‌سازی کند
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')           // دسته‌بندی کیک
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('name');                     // نام کیک
            $table->string('slug')->unique();           // اسلاگ یکتا برای URL
            $table->text('description')->nullable();    // توضیحات کیک
            $table->string('image')->nullable();        // تصویر کیک
            $table->unsignedInteger('base_price');      // قیمت پایه به ازای وزن پایه (تومان)
            $table->decimal('base_weight', 4, 2)->default(1.00); // وزن پایه (کیلوگرم)
            $table->boolean('is_available')->default(true);      // موجود بودن
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cakes');
    }
};
