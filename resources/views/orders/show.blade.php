<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800">جزئیات سفارش {{ $order->order_number }}</h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-pink-600 hover:text-pink-700">بازگشت به فهرست</a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        {{-- وضعیت و اطلاعات کلی --}}
        <div class="bg-white rounded-2xl border border-pink-100 p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="text-sm text-gray-500">شماره پیگیری</div>
                    <div class="font-mono text-lg">{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="text-sm text-gray-500">وضعیت</div>
                    <div class="font-semibold">{{ $order->statusLabel() }}</div>
                </div>
                <div>
                    <div class="text-sm text-gray-500">مبلغ کل</div>
                    <x-price :amount="$order->total_price" class="text-pink-600 text-lg" />
                </div>
                <div>
                    <div class="text-sm text-gray-500">تاریخ ثبت</div>
                    <div>{{ $order->created_at->format('Y/m/d H:i') }}</div>
                </div>
            </div>
        </div>

        {{-- آیتم‌های سفارش --}}
        <div class="bg-white rounded-2xl border border-pink-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">جزئیات کیک سفارشی</h3>
            @foreach ($order->items as $item)
                <div class="border border-gray-100 rounded-xl p-4 mb-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold">{{ $item->cake?->name ?? 'کیک حذف‌شده' }}</span>
                        <x-price :amount="$item->total_price" class="text-pink-600" />
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-sm text-gray-600">
                        <div>طرح: <span class="font-medium">{{ $item->design ?? '—' }}</span></div>
                        <div>وزن: <span class="font-medium">{{ $item->weight }} کیلوگرم</span></div>
                        <div>تعداد: <span class="font-medium">{{ $item->quantity }}</span></div>
                        <div>قیمت واحد: <x-price :amount="$item->unit_price" /></div>
                    </div>
                    @if ($item->message_on_cake)
                        <div class="mt-2 text-sm text-gray-600">پیام روی کیک: «{{ $item->message_on_cake }}»</div>
                    @endif
                    @if ($item->toppings->isNotEmpty())
                        <div class="mt-2 text-sm text-gray-600">
                            افزودنی‌ها:
                            @foreach ($item->toppings as $topping)
                                <span class="inline-block bg-pink-50 text-pink-700 rounded-full px-2 py-0.5 text-xs">{{ $topping->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- اطلاعات تحویل --}}
        <div class="bg-white rounded-2xl border border-pink-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">اطلاعات تحویل</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700">
                <div>نام تحویل‌گیرنده: <span class="font-medium">{{ $order->customer_name }}</span></div>
                <div>شماره تماس: <span class="font-medium">{{ $order->phone }}</span></div>
                <div class="sm:col-span-2">آدرس: <span class="font-medium">{{ $order->address }}</span></div>
                @if ($order->delivery_date)
                    <div>تاریخ تحویل: <span class="font-medium">{{ $order->delivery_date->format('Y/m/d') }}</span></div>
                @endif
                @if ($order->note)
                    <div class="sm:col-span-2">یادداشت: <span class="font-medium">{{ $order->note }}</span></div>
                @endif
            </div>
        </div>

        {{-- اقدامات --}}
        <div class="flex flex-wrap gap-3">
            @can('update', $order)
                <a href="{{ route('orders.edit', $order) }}" class="bg-pink-600 text-white px-5 py-2 rounded-lg hover:bg-pink-700">
                    {{ auth()->user()->isAdmin() ? 'تغییر وضعیت' : 'ویرایش سفارش' }}
                </a>
            @endcan
            @can('delete', $order)
                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                      onsubmit="return confirm('آیا از لغو این سفارش مطمئن هستید؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="border border-red-300 text-red-600 px-5 py-2 rounded-lg hover:bg-red-50">لغو سفارش</button>
                </form>
            @endcan
        </div>
    </div>
</x-app-layout>
