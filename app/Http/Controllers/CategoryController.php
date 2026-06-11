<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * مدیریت دسته‌بندی انواع کیک (بخش مدیریت)
 */
class CategoryController extends Controller
{
    /**
     * نمایش فهرست دسته‌بندی‌ها
     */
    public function index(): View
    {
        $categories = Category::withCount('cakes')->latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    /**
     * فرم ساخت دسته‌بندی جدید
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * ذخیره دسته‌بندی جدید
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create($data);

        return redirect()
            ->route('categories.show', $category)
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    /**
     * نمایش یک دسته‌بندی به همراه کیک‌هایش
     */
    public function show(Category $category): View
    {
        $category->load(['cakes' => fn ($q) => $q->available()]);

        return view('categories.show', compact('category'));
    }

    /**
     * فرم ویرایش دسته‌بندی
     */
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * به‌روزرسانی دسته‌بندی
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()
            ->route('categories.show', $category)
            ->with('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف دسته‌بندی
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'دسته‌بندی حذف شد.');
    }
}
