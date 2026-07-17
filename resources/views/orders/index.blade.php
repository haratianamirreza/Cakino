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
            <div class="overflow-x-auto rounded-lg border border-lime-200 bg-white shadow-sm dark:border-lime-900/40 dark:bg-slate-900">
                <table class="min-w-full text-xs sm:text-sm text-right">
                    <thead class="bg-lime-50 text-lime-900 dark:bg-slate-800 dark:text-lime-200">
                        <tr>
                            <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">شماره پیگیری</th>
                            <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">کیک</th>
                            <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">مبلغ</th>
                            <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">وضعیت</th>
                            <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">تاریخ</th>
                            <th class="px-2 py-2 text-center font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-lime-100 dark:divide-slate-800">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-lime-50 dark:hover:bg-slate-800/70">
                                <td class="px-2 py-2 font-mono text-slate-800 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-100">{{ $order->order_number }}</td>
                                <td class="px-2 py-2 text-slate-600 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400">{{ $order->items->first()?->cake?->name ?? '—' }}</td>
                                <td class="px-2 py-2 text-slate-600 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400"><x-price :amount="$order->total_price" /></td>
                                <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                    <span @class([
                                        'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium',
                                        'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' => $order->status === 'pending',
                                        'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' => $order->status === 'confirmed',
                                        'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' => $order->status === 'preparing',
                                        'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' => $order->status === 'delivered',
                                        'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' => $order->status === 'cancelled',
                                    ])>
                                        <span @class([
                                            'h-1.5 w-1.5 rounded-full',
                                            'bg-amber-600 dark:bg-amber-400' => $order->status === 'pending',
                                            'bg-blue-600 dark:bg-blue-400' => $order->status === 'confirmed',
                                            'bg-purple-600 dark:bg-purple-400' => $order->status === 'preparing',
                                            'bg-emerald-600 dark:bg-emerald-400' => $order->status === 'delivered',
                                            'bg-rose-600 dark:bg-rose-400' => $order->status === 'cancelled',
                                        ])></span>
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-slate-500 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400">{{ $order->created_at->format('Y/m/d') }}</td>
                                <td class="px-2 py-2 text-center sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                    <a href="{{ route('orders.show', $order) }}" class="inline-block rounded-lg bg-lime-100 px-2 py-1 text-xs font-medium text-lime-700 transition hover:bg-lime-200 dark:bg-lime-900/40 dark:text-lime-300 dark:hover:bg-lime-900/60 sm:px-3 sm:py-1.5 sm:text-sm">جزئیات</a>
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
