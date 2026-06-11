<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Cake;
use App\Models\Order;
use App\Models\Topping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * کنترلر سفارش‌ها — قلب قابلیت سفارش سفارشیِ کیک.
 * کاربر یک کیک پایه انتخاب می‌کند، سپس طرح، وزن و افزودنی‌ها را تنظیم می‌کند.
 */
class OrderController extends Controller
{
    /**
     * فهرست سفارش‌های کاربر جاری (مدیر همه را می‌بیند)
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        $query = Order::query()->with('items.cake')->latest();

        // کاربر عادی فقط سفارش‌های خودش را می‌بیند
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * نمایش فرم سفارش سفارشی.
     * در صورت وجود پارامتر cake، همان کیک به‌صورت پیش‌فرض انتخاب می‌شود.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Order::class);

        $cakes = Cake::available()->with('category')->get();
        $toppings = Topping::active()->get();

        // کیک از پیش انتخاب‌شده (از صفحه جزئیات کیک)
        $selectedCake = null;
        if ($request->filled('cake')) {
            $selectedCake = Cake::available()->where('slug', $request->string('cake'))->first();
        }

        // طرح‌های پیش‌فرض قابل انتخاب
        $designs = ['تولد', 'عروسی', 'سالگرد', 'کودکانه', 'فانتزی', 'ساده'];

        return view('orders.create', compact('cakes', 'toppings', 'selectedCake', 'designs'));
    }

    /**
     * ثبت سفارش سفارشی و محاسبه قیمت نهایی.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', Order::class);

        $data = $request->validated();

        $cake = Cake::available()->findOrFail($data['cake_id']);
        $weight = (float) $data['weight'];
        $quantity = (int) $data['quantity'];

        // افزودنی‌های انتخاب‌شده
        $toppings = Topping::active()
            ->whereIn('id', $data['toppings'] ?? [])
            ->get();

        // محاسبه قیمت: قیمت کیک بر اساس وزن + مجموع قیمت افزودنی‌ها
        $cakePrice = $cake->priceForWeight($weight);
        $toppingsPrice = (int) $toppings->sum('price');
        $unitPrice = $cakePrice + $toppingsPrice;
        $totalPrice = $unitPrice * $quantity;

        // همه عملیات دیتابیس در یک تراکنش انجام می‌شود
        $order = DB::transaction(function () use ($request, $data, $cake, $weight, $quantity, $unitPrice, $totalPrice, $toppings) {
            $order = $request->user()->orders()->create([
                'status'        => 'pending',
                'total_price'   => $totalPrice,
                'customer_name' => $data['customer_name'],
                'phone'         => $data['phone'],
                'address'       => $data['address'],
                'delivery_date' => $data['delivery_date'] ?? null,
                'note'          => $data['note'] ?? null,
            ]);

            $item = $order->items()->create([
                'cake_id'         => $cake->id,
                'design'          => $data['design'] ?? null,
                'weight'          => $weight,
                'quantity'        => $quantity,
                'message_on_cake' => $data['message_on_cake'] ?? null,
                'unit_price'      => $unitPrice,
                'total_price'     => $totalPrice,
            ]);

            // ثبت افزودنی‌ها همراه با قیمت لحظه‌ای آن‌ها
            $syncData = $toppings->mapWithKeys(
                fn ($topping) => [$topping->id => ['price' => $topping->price]]
            )->all();
            $item->toppings()->sync($syncData);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'سفارش شما با موفقیت ثبت شد. شماره پیگیری: ' . $order->order_number);
    }

    /**
     * نمایش جزئیات یک سفارش
     */
    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load('items.cake', 'items.toppings', 'user');

        return view('orders.show', compact('order'));
    }

    /**
     * فرم ویرایش وضعیت سفارش (مدیر) یا اطلاعات تحویل (کاربر)
     */
    public function edit(Order $order): View
    {
        $this->authorize('update', $order);

        $order->load('items.cake', 'items.toppings');

        return view('orders.edit', compact('order'));
    }

    /**
     * به‌روزرسانی سفارش.
     * مدیر می‌تواند وضعیت را تغییر دهد؛ کاربر فقط اطلاعات تحویل سفارش در انتظار را.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if ($request->user()->isAdmin()) {
            $validated = $request->validate([
                'status' => ['required', 'in:' . implode(',', array_keys(Order::STATUSES))],
            ]);
            $order->update($validated);
        } else {
            $validated = $request->validate([
                'customer_name' => ['required', 'string', 'max:255'],
                'phone'         => ['required', 'string', 'max:20'],
                'address'       => ['required', 'string', 'max:1000'],
                'delivery_date' => ['nullable', 'date', 'after_or_equal:today'],
                'note'          => ['nullable', 'string', 'max:1000'],
            ]);
            $order->update($validated);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'سفارش با موفقیت به‌روزرسانی شد.');
    }

    /**
     * لغو/حذف سفارش
     */
    public function destroy(Order $order): RedirectResponse
    {
        $this->authorize('delete', $order);

        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'سفارش لغو شد.');
    }
}
