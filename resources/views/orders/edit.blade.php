<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">ویرایش سفارش {{ $order->order_number }}</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <form method="POST" action="{{ route('orders.update', $order) }}" class="bg-white rounded-2xl border border-pink-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            @if (auth()->user()->isAdmin())
                {{-- مدیر: تغییر وضعیت سفارش --}}
                <div>
                    <x-input-label for="status" value="وضعیت سفارش" />
                    <select name="status" id="status" class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                        @foreach (\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            @else
                {{-- کاربر: ویرایش اطلاعات تحویل --}}
                <div>
                    <x-input-label for="customer_name" value="نام تحویل‌گیرنده" />
                    <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1 w-full"
                                  :value="old('customer_name', $order->customer_name)" required />
                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="شماره تماس" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 w-full"
                                  :value="old('phone', $order->phone)" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="address" value="آدرس تحویل" />
                    <textarea id="address" name="address" rows="2" required
                              class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">{{ old('address', $order->address) }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="delivery_date" value="تاریخ تحویل" />
                    <x-text-input id="delivery_date" name="delivery_date" type="date" class="mt-1 w-full"
                                  :value="old('delivery_date', optional($order->delivery_date)->format('Y-m-d'))" />
                    <x-input-error :messages="$errors->get('delivery_date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="note" value="یادداشت" />
                    <x-text-input id="note" name="note" type="text" class="mt-1 w-full" :value="old('note', $order->note)" />
                </div>
            @endif

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">ذخیره تغییرات</button>
                <a href="{{ route('orders.show', $order) }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50">انصراف</a>
            </div>
        </form>
    </div>
</x-app-layout>
