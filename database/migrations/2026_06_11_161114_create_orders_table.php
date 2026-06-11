<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول سفارش‌ها؛ هر سفارش متعلق به یک کاربر است
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')               // کاربر ثبت‌کننده سفارش
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('order_number')->unique();  // شماره پیگیری سفارش
            $table->enum('status', [
                'pending',     // در انتظار تأیید
                'confirmed',   // تأیید شده
                'preparing',   // در حال آماده‌سازی
                'delivered',   // تحویل شده
                'cancelled',   // لغو شده
            ])->default('pending');
            $table->unsignedBigInteger('total_price')->default(0); // مبلغ کل سفارش
            $table->string('customer_name');           // نام تحویل‌گیرنده
            $table->string('phone', 20);               // شماره تماس
            $table->text('address');                   // آدرس تحویل
            $table->date('delivery_date')->nullable(); // تاریخ تحویل درخواستی
            $table->text('note')->nullable();          // یادداشت سفارش
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
