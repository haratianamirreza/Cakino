<?php

namespace Database\Seeders;

use App\Models\Cake;
use App\Models\Category;
use App\Models\Topping;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * پر کردن دیتابیس با داده‌های نمونه.
     */
    public function run(): void
    {
        // کاربر مدیر
        User::updateOrCreate(
            ['email' => 'admin@cakino.test'],
            [
                'name'     => 'مدیر کیکینو',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // کاربر عادی برای تست
        User::updateOrCreate(
            ['email' => 'user@cakino.test'],
            [
                'name'     => 'کاربر نمونه',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // دسته‌بندی‌ها و کیک‌ها
        $catalog = [
            'chocolate' => [
                'name'  => 'کیک شکلاتی',
                'icon'  => '🍫',
                'desc'  => 'انواع کیک‌های شکلاتی خامه‌ای و فاج',
                'cakes' => [
                    ['کیک شکلاتی تلخ', 'کیک شکلاتی با شکلات تلخ ۷۰ درصد', 320000, 1],
                    ['کیک فاج شکلاتی', 'کیک خیس شکلاتی با روکش گاناش', 380000, 1],
                ],
            ],
            'fruit' => [
                'name'  => 'کیک میوه‌ای',
                'icon'  => '🍓',
                'desc'  => 'کیک‌های تازه با میوه‌های فصل',
                'cakes' => [
                    ['کیک توت‌فرنگی', 'کیک اسفنجی با خامه و توت‌فرنگی تازه', 350000, 1],
                    ['کیک موز و گردو', 'کیک نرم موز همراه مغز گردو', 300000, 1],
                ],
            ],
            'fantasy' => [
                'name'  => 'کیک فانتزی',
                'icon'  => '🎂',
                'desc'  => 'کیک‌های تزئینی برای مناسبت‌های خاص',
                'cakes' => [
                    ['کیک تولد فانتزی', 'کیک تزئین‌شده مخصوص جشن تولد', 450000, 1.5],
                    ['کیک عروسی', 'کیک چندطبقه مخصوص مراسم عروسی', 1200000, 3],
                ],
            ],
        ];

        foreach ($catalog as $slug => $data) {
            $category = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $data['name'], 'icon' => $data['icon'], 'description' => $data['desc'], 'is_active' => true]
            );

            foreach ($data['cakes'] as $i => [$name, $desc, $price, $weight]) {
                Cake::updateOrCreate(
                    ['slug' => $slug . '-' . ($i + 1)],
                    [
                        'category_id'  => $category->id,
                        'name'         => $name,
                        'description'  => $desc,
                        'base_price'   => $price,
                        'base_weight'  => $weight,
                        'is_available' => true,
                    ]
                );
            }
        }

        // افزودنی‌ها
        $toppings = [
            ['شکلات اضافه', 25000],
            ['توت‌فرنگی تازه', 35000],
            ['مغز گردو', 30000],
            ['خامه اضافه', 20000],
            ['تزئین فوندانت', 50000],
            ['شمع و کارت تبریک', 15000],
        ];

        foreach ($toppings as $i => [$name, $price]) {
            Topping::updateOrCreate(
                ['slug' => 'topping-' . ($i + 1)],
                ['name' => $name, 'price' => $price, 'is_active' => true]
            );
        }
    }
}
