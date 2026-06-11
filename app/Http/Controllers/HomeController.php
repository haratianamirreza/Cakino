<?php

namespace App\Http\Controllers;

use App\Models\Cake;
use App\Models\Category;
use Illuminate\View\View;

/**
 * صفحه اصلی سایت کیکینو
 */
class HomeController extends Controller
{
    /**
     * نمایش صفحه اصلی به همراه دسته‌بندی‌ها و کیک‌های منتخب
     */
    public function index(): View
    {
        $categories = Category::active()->withCount('cakes')->get();
        $featuredCakes = Cake::available()->with('category')->latest()->take(6)->get();

        return view('home', compact('categories', 'featuredCakes'));
    }
}
