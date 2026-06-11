<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreToppingRequest;
use App\Http\Requests\UpdateToppingRequest;
use App\Models\Topping;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * مدیریت افزودنی‌ها/مواد قابل اضافه به کیک (بخش مدیریت)
 */
class ToppingController extends Controller
{
    /**
     * فهرست افزودنی‌ها
     */
    public function index(): View
    {
        $toppings = Topping::latest()->paginate(15);

        return view('toppings.index', compact('toppings'));
    }

    /**
     * فرم افزودن افزودنی جدید
     */
    public function create(): View
    {
        return view('toppings.create');
    }

    /**
     * ذخیره افزودنی جدید
     */
    public function store(StoreToppingRequest $request): RedirectResponse
    {
        Topping::create($request->validated());

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی با موفقیت اضافه شد.');
    }

    /**
     * نمایش یک افزودنی
     */
    public function show(Topping $topping): View
    {
        return view('toppings.show', compact('topping'));
    }

    /**
     * فرم ویرایش افزودنی
     */
    public function edit(Topping $topping): View
    {
        return view('toppings.edit', compact('topping'));
    }

    /**
     * به‌روزرسانی افزودنی
     */
    public function update(UpdateToppingRequest $request, Topping $topping): RedirectResponse
    {
        $topping->update($request->validated());

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف افزودنی
     */
    public function destroy(Topping $topping): RedirectResponse
    {
        $topping->delete();

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی حذف شد.');
    }
}
