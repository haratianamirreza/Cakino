<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CakeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToppingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| روت‌های عمومی (بدون نیاز به ورود)
|--------------------------------------------------------------------------
*/

// صفحه اصلی
Route::get('/', [HomeController::class, 'index'])->name('home');

// مرور کیک‌ها و دسته‌بندی‌ها (فقط مشاهده)
Route::get('/cakes', [CakeController::class, 'index'])->name('cakes.index');
Route::get('/cakes/{cake}', [CakeController::class, 'show'])->name('cakes.show');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

/*
|--------------------------------------------------------------------------
| روت‌های کاربر احراز هویت‌شده (میدل‌ور auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // داشبورد کاربر
    Route::get('/dashboard', [OrderController::class, 'index'])
        ->middleware('verified')
        ->name('dashboard');

    // پروفایل کاربر (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // سفارش سفارشی کیک — قابلیت اصلی پروژه
    Route::resource('orders', OrderController::class);
});

/*
|--------------------------------------------------------------------------
| روت‌های بخش مدیریت (میدل‌ور auth + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        // داشبورد مدیریت — کارت‌های دسترسی سریع به همه بخش‌ها
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // مدیریت دسته‌بندی‌ها (به‌جز show که عمومی است)
        Route::resource('categories', CategoryController::class)->except(['show']);

        // فهرست مدیریتی کیک‌ها (جدول با امکان ویرایش/حذف)
        Route::get('cakes', [CakeController::class, 'manage'])->name('cakes.manage');

        // مدیریت کیک‌ها (به‌جز index و show که عمومی هستند)
        Route::resource('cakes', CakeController::class)->except(['index', 'show']);

        // مدیریت افزودنی‌ها
        Route::resource('toppings', ToppingController::class);
    });

require __DIR__.'/auth.php';
