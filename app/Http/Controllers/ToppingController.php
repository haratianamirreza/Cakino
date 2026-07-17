<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreToppingRequest;
use App\Http\Requests\UpdateToppingRequest;
use App\Models\Topping;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ToppingController extends Controller
{

    public function index(): View
    {
        $toppings = Topping::latest()->paginate(15);

        return view('toppings.index', compact('toppings'));
    }

    public function create(): View
    {
        return view('toppings.create');
    }

    public function store(StoreToppingRequest $request): RedirectResponse
    {
        Topping::create($request->validated());

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی با موفقیت اضافه شد.');
    }

    public function show(Topping $topping): View
    {
        return view('toppings.show', compact('topping'));
    }

    public function edit(Topping $topping): View
    {
        return view('toppings.edit', compact('topping'));
    }

    public function update(UpdateToppingRequest $request, Topping $topping): RedirectResponse
    {
        $topping->update($request->validated());

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Topping $topping): RedirectResponse
    {
        $topping->delete();

        return redirect()
            ->route('toppings.index')
            ->with('success', 'افزودنی حذف شد.');
    }
}
