<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800">مدیریت دسته‌بندی‌ها</h2>
            <a href="{{ route('categories.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">+ دسته‌بندی جدید</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="overflow-x-auto rounded-lg border border-lime-200 bg-white shadow-sm dark:border-lime-900/40 dark:bg-slate-900">
            <table class="min-w-full text-xs sm:text-sm text-right">
                <thead class="bg-lime-50 text-lime-900 dark:bg-slate-800 dark:text-lime-200">
                    <tr>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">نام</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">اسلاگ</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">تعداد کیک</th>
                        <th class="px-2 py-2 text-right font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">وضعیت</th>
                        <th class="px-2 py-2 text-center font-semibold sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lime-100 dark:divide-slate-800">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-lime-50 dark:hover:bg-slate-800/70">
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-lime-100 text-lg dark:bg-lime-900/40">{{ $category->icon ?? '🧁' }}</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-100">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="px-2 py-2 font-mono text-slate-500 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400">{{ $category->slug }}</td>
                            <td class="px-2 py-2 text-slate-600 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5 dark:text-slate-400">{{ $category->cakes_count }}</td>
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                @if ($category->is_active)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                                        فعال
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500 dark:bg-slate-400"></span>
                                        غیرفعال
                                    </span>
                                @endif
                            </td>
                            <td class="px-2 py-2 sm:px-3 sm:py-2.5 md:px-4 md:py-3 lg:px-6 lg:py-3.5">
                                <div class="flex flex-col gap-1 sm:flex-row sm:justify-center sm:gap-1.5">
                                    <a href="{{ route('categories.show', $category) }}" class="rounded-lg bg-slate-100 px-2 py-1 text-center text-xs font-medium text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 sm:px-3 sm:py-1.5 sm:text-sm">مشاهده</a>
                                    <a href="{{ route('categories.edit', $category) }}" class="rounded-lg bg-lime-100 px-2 py-1 text-center text-xs font-medium text-lime-700 transition hover:bg-lime-200 dark:bg-lime-900/40 dark:text-lime-300 dark:hover:bg-lime-900/60 sm:px-3 sm:py-1.5 sm:text-sm">ویرایش</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('حذف این دسته‌بندی؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-full rounded-lg bg-rose-100 px-2 py-1 text-xs font-medium text-rose-700 transition hover:bg-rose-200 dark:bg-rose-900/40 dark:text-rose-300 dark:hover:bg-rose-900/60 sm:w-auto sm:px-3 sm:py-1.5 sm:text-sm">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-2 py-8 text-center text-slate-500 sm:px-3 md:px-4 lg:px-6 dark:text-slate-400">دسته‌بندی‌ای وجود ندارد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
