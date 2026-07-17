<?php

namespace App\Http\Controllers;

use App\Models\Cake;
use App\Models\Category;
use App\Models\Order;
use App\Models\Topping;
use Illuminate\View\View;

/**
 * کنترلر پنل مدیریت — داشبورد اصلی مدیر با کارت‌های دسترسی سریع.
 */
class AdminController extends Controller
{
    /**
     * داشبورد مدیریت: آمار کلی هر بخش برای نمایش روی کارت‌ها.
     */
    public function dashboard(): View
    {
        $stats = [
            'orders'          => Order::count(),
            'orders_pending'  => Order::where('status', 'pending')->count(),
            'cakes'           => Cake::count(),
            'categories'      => Category::count(),
            'toppings'        => Topping::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
