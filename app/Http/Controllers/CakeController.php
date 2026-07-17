<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCakeRequest;
use App\Http\Requests\UpdateCakeRequest;
use App\Models\Cake;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CakeController extends Controller
{

    public function index(Request $request): View
    {
        $query = Cake::query()->with('category')->available();

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->string('search') . '%');
        }

        $cakes = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::active()->get();

        return view('cakes.index', compact('cakes', 'categories'));
    }

    public function manage(): View
    {
        $cakes = Cake::query()->with('category')->latest()->paginate(15);

        return view('cakes.manage', compact('cakes'));
    }

    public function create(): View
    {
        $categories = Category::active()->get();

        return view('cakes.create', compact('categories'));
    }

    public function store(StoreCakeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cakes', 'public');
        }

        $cake = Cake::create($data);

        return redirect()
            ->route('cakes.show', $cake)
            ->with('success', 'کیک با موفقیت اضافه شد.');
    }

    public function show(Cake $cake): View
    {
        $cake->load('category');

        return view('cakes.show', compact('cake'));
    }

    public function edit(Cake $cake): View
    {
        $categories = Category::active()->get();

        return view('cakes.edit', compact('cake', 'categories'));
    }

    public function update(UpdateCakeRequest $request, Cake $cake): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($cake->image) {
                Storage::disk('public')->delete($cake->image);
            }
            $data['image'] = $request->file('image')->store('cakes', 'public');
        }

        $cake->update($data);

        return redirect()
            ->route('cakes.show', $cake)
            ->with('success', 'کیک با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Cake $cake): RedirectResponse
    {
        if ($cake->image) {
            Storage::disk('public')->delete($cake->image);
        }

        $cake->delete();

        return redirect()
            ->route('cakes.manage')
            ->with('success', 'کیک حذف شد.');
    }
}
