<?php

use App\Models\Cake;
use App\Models\Category;
use App\Models\Topping;
use App\Models\User;

echo 'Categories: ' . Category::count() . PHP_EOL;
echo 'Cakes: ' . Cake::count() . PHP_EOL;
echo 'Toppings: ' . Topping::count() . PHP_EOL;
echo 'Admins: ' . User::where('is_admin', 1)->count() . PHP_EOL;
echo 'Sample cake slug: ' . Cake::first()->slug . PHP_EOL;

$c = Category::create(['name' => 'کیک ساده تست', 'is_active' => true]);
echo 'Auto-generated Persian slug: ' . $c->slug . PHP_EOL;
$c->delete();
