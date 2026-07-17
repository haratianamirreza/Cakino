<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('cake_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('design')->nullable();
            $table->decimal('weight', 4, 2)->default(1.00);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('message_on_cake')->nullable();
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->unsignedBigInteger('total_price')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
