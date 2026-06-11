<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول واسط چند‌به‌چند بین آیتم سفارش و افزودنی‌ها
 * (هر آیتم سفارش می‌تواند چند افزودنی داشته باشد)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_topping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('topping_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->unsignedInteger('price')->default(0); // قیمت افزودنی در لحظه ثبت سفارش
            $table->timestamps();

            $table->unique(['order_item_id', 'topping_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_topping');
    }
};
