<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800">مدیریت کیک‌ها</h2>
            <a href="{{ route('cakes.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">+ کیک جدید</a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="overflow-x-auto rounded-lg border border-lime-200 bg-white shadow-sm dark:border-lime-900/40 dark:bg-slate-900">
            <table class="min-w-full text-xs sm:text-sm text-right">
                <thead class="bg-lime-50 text-lime-900 dark:bg-slate-800 dark:text-lime-200">
                    <tr>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">کیک</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">دسته‌بندی</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">قیمت پایه</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">وضعیت</th>
                        <th class="px-2 py-2 text-center font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lime-100 dark:divide-slate-800">
                    @forelse ($cakes as $cake)
                        <tr class="transition hover:bg-lime-50 dark:hover:bg-slate-800/70">
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    @if ($cake->image)
                                        <img src="{{ asset('storage/' . $cake->image) }}" alt="{{ $cake->name }}" class="h-8 w-8 flex-shrink-0 rounded-full object-cover ring-2 ring-lime-200 sm:h-10 sm:w-10 dark:ring-lime-900/40" />
                                    @else
                                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-lime-100 text-sm ring-2 ring-lime-200 sm:h-10 sm:w-10 dark:bg-lime-900/40 dark:ring-lime-900/40">🍰</span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="truncate font-medium text-slate-800 dark:text-slate-100">{{ $cake->name }}</div>
                                        <div class="mt-0.5 truncate font-mono text-xs text-slate-500 dark:text-slate-400">{{ $cake->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-2 py-2 text-slate-600 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400">{{ $cake->category?->name ?? '—' }}</td>
                            <td class="px-2 py-2 text-slate-600 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400"><x-price :amount="$cake->base_price" /></td>
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                @if ($cake->is_available)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                                        موجود
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500 dark:bg-slate-400"></span>
                                        ناموجود
                                    </span>
                                @endif
                            </td>
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                <div class="flex flex-col gap-1 sm:flex-row sm:justify-center sm:gap-1.5">
                                    <a href="{{ route('cakes.show', $cake) }}" class="rounded-lg bg-slate-100 px-2 py-1 text-center text-xs font-medium text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 sm:px-3 sm:py-1.5 sm:text-sm">مشاهده</a>
                                    <a href="{{ route('cakes.edit', $cake) }}" class="rounded-lg bg-lime-100 px-2 py-1 text-center text-xs font-medium text-lime-700 transition hover:bg-lime-200 dark:bg-lime-900/40 dark:text-lime-300 dark:hover:bg-lime-900/60 sm:px-3 sm:py-1.5 sm:text-sm">ویرایش</a>
                                    <form method="POST" action="{{ route('cakes.destroy', $cake) }}" onsubmit="return confirm('حذف این کیک؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-full rounded-lg bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 transition hover:bg-rose-200 dark:bg-rose-900/40 dark:text-rose-300 dark:hover:bg-rose-900/60 sm:w-auto sm:px-3 sm:py-1.5 sm:text-sm">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-2 py-8 text-center text-slate-500 sm:px-3 md:px-4 lg:px-6 dark:text-slate-400">هنوز کیکی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $cakes->links() }}</div>
    </div>
</x-app-layout>
