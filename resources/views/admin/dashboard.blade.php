<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">پنل مدیریت</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <p class="mb-6 text-sm text-gray-500">
            خوش آمدید {{ auth()->user()->name }} — از این‌جا به بخش‌های مختلف سایت دسترسی دارید.
        </p>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- کارت سفارش‌ها --}}
            <a href="{{ route('orders.index') }}"
               class="group flex flex-col rounded-lg border border-lime-200 bg-white p-5 shadow-sm transition hover:border-lime-300 hover:shadow-md dark:border-lime-900/40 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-lime-100 text-2xl dark:bg-lime-900/40">🧾</span>
                    @if ($stats['orders_pending'] > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-600 dark:bg-amber-400"></span>
                            {{ $stats['orders_pending'] }} در انتظار
                        </span>
                    @endif
                </div>
                <h3 class="mt-4 font-semibold text-slate-800 dark:text-slate-100">سفارش‌ها</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مدیریت و پیگیری همه سفارش‌ها</p>
                <div class="mt-4 flex items-end justify-between">
                    <span class="text-3xl font-bold text-lime-700 dark:text-lime-300">{{ $stats['orders'] }}</span>
                    <span class="text-sm text-lime-700 transition group-hover:translate-x-[-4px] dark:text-lime-300">ورود ←</span>
                </div>
            </a>

            {{-- کارت کیک‌ها --}}
            <a href="{{ route('cakes.manage') }}"
               class="group flex flex-col rounded-lg border border-lime-200 bg-white p-5 shadow-sm transition hover:border-lime-300 hover:shadow-md dark:border-lime-900/40 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-lime-100 text-2xl dark:bg-lime-900/40">🍰</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-800 dark:text-slate-100">کیک‌ها</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مشاهده، افزودن و ویرایش کیک‌ها</p>
                <div class="mt-4 flex items-end justify-between">
                    <span class="text-3xl font-bold text-lime-700 dark:text-lime-300">{{ $stats['cakes'] }}</span>
                    <span class="text-sm text-lime-700 transition group-hover:translate-x-[-4px] dark:text-lime-300">ورود ←</span>
                </div>
            </a>

            {{-- کارت دسته‌بندی‌ها --}}
            <a href="{{ route('categories.index') }}"
               class="group flex flex-col rounded-lg border border-lime-200 bg-white p-5 shadow-sm transition hover:border-lime-300 hover:shadow-md dark:border-lime-900/40 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-lime-100 text-2xl dark:bg-lime-900/40">🗂️</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-800 dark:text-slate-100">دسته‌بندی‌ها</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مدیریت دسته‌بندی‌های کیک</p>
                <div class="mt-4 flex items-end justify-between">
                    <span class="text-3xl font-bold text-lime-700 dark:text-lime-300">{{ $stats['categories'] }}</span>
                    <span class="text-sm text-lime-700 transition group-hover:translate-x-[-4px] dark:text-lime-300">ورود ←</span>
                </div>
            </a>

            {{-- کارت افزودنی‌ها --}}
            <a href="{{ route('toppings.index') }}"
               class="group flex flex-col rounded-lg border border-lime-200 bg-white p-5 shadow-sm transition hover:border-lime-300 hover:shadow-md dark:border-lime-900/40 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-lime-100 text-2xl dark:bg-lime-900/40">🍫</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-800 dark:text-slate-100">افزودنی‌ها</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">مدیریت افزودنی‌های کیک</p>
                <div class="mt-4 flex items-end justify-between">
                    <span class="text-3xl font-bold text-lime-700 dark:text-lime-300">{{ $stats['toppings'] }}</span>
                    <span class="text-sm text-lime-700 transition group-hover:translate-x-[-4px] dark:text-lime-300">ورود ←</span>
                </div>
            </a>

        </div>
    </div>
</x-app-layout>
