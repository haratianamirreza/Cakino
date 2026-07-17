<?php

namespace App\Http\Controllers;

use App\Models\Cake;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{

    public function index(): View
    {
        $categories = Category::active()->withCount('cakes')->get();
        $featuredCakes = Cake::available()->with('category')->latest()->take(6)->get();

        return view('home', compact('categories', 'featuredCakes'));
    }
}
