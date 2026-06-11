<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800">مدیریت دسته‌بندی‌ها</h2>
            <a href="{{ route('categories.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">+ دسته‌بندی جدید</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl border border-pink-100 overflow-hidden">
            <table class="w-full text-sm text-right">
                <thead class="bg-pink-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">نام</th>
                        <th class="px-4 py-3">اسلاگ</th>
                        <th class="px-4 py-3">تعداد کیک</th>
                        <th class="px-4 py-3">وضعیت</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-pink-50/50">
                            <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-gray-500 font-mono">{{ $category->slug }}</td>
                            <td class="px-4 py-3">{{ $category->cakes_count }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded-full {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('categories.show', $category) }}" class="text-gray-600 hover:text-pink-600">مشاهده</a>
                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-700">ویرایش</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                      onsubmit="return confirm('حذف این دسته‌بندی؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-700">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">دسته‌بندی‌ای وجود ندارد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
