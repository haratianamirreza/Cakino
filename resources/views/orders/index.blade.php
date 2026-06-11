<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            {{ auth()->user()->isAdmin() ? 'همه سفارش‌ها' : 'سفارش‌های من' }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">
        @if ($orders->isEmpty())
            <div class="bg-white rounded-2xl border border-pink-100 p-12 text-center">
                <p class="text-gray-500 mb-4">هنوز سفارشی ثبت نکرده‌اید.</p>
                <a href="{{ route('orders.create') }}" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                    ثبت اولین سفارش
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-pink-100 overflow-hidden">
                <table class="w-full text-sm text-right">
                    <thead class="bg-pink-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">شماره پیگیری</th>
                            <th class="px-4 py-3">کیک</th>
                            <th class="px-4 py-3">مبلغ</th>
                            <th class="px-4 py-3">وضعیت</th>
                            <th class="px-4 py-3">تاریخ</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-pink-50/50">
                                <td class="px-4 py-3 font-mono">{{ $order->order_number }}</td>
                                <td class="px-4 py-3">{{ $order->items->first()?->cake?->name ?? '—' }}</td>
                                <td class="px-4 py-3"><x-price :amount="$order->total_price" /></td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-1 rounded-full text-xs
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $order->status === 'pending',
                                            'bg-blue-100 text-blue-700' => $order->status === 'confirmed',
                                            'bg-purple-100 text-purple-700' => $order->status === 'preparing',
                                            'bg-green-100 text-green-700' => $order->status === 'delivered',
                                            'bg-red-100 text-red-700' => $order->status === 'cancelled',
                                        ])">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $order->created_at->format('Y/m/d') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('orders.show', $order) }}" class="text-pink-600 hover:text-pink-700">جزئیات</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-app-layout>
