<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * افزودن فیلد icon (ایموجی/آیکون) به دسته‌بندی‌ها
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('icon', 32)->nullable()->after('name');
        });

        // آیکون پیش‌فرض متناسب با نام دسته‌بندی‌های موجود
        $defaults = [
            'chocolate' => '🍫',
            'fruit'     => '🍓',
            'fantasy'   => '🎂',
        ];

        foreach ($defaults as $slug => $icon) {
            DB::table('categories')->where('slug', $slug)->update(['icon' => $icon]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
