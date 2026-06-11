<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول آیتم‌های سفارش = پیکربندی سفارشی هر کیک
 * (انتخاب کیک پایه + طرح + وزن + تعداد + پیام روی کیک)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')              // سفارش مرتبط
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('cake_id')               // کیک پایه انتخاب‌شده
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('design')->nullable();      // طرح انتخابی روی کیک
            $table->decimal('weight', 4, 2)->default(1.00); // وزن انتخابی (کیلوگرم)
            $table->unsignedInteger('quantity')->default(1); // تعداد
            $table->string('message_on_cake')->nullable();   // پیام/نوشته روی کیک
            $table->unsignedBigInteger('unit_price')->default(0);  // قیمت واحد محاسبه‌شده
            $table->unsignedBigInteger('total_price')->default(0); // قیمت کل این آیتم
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
