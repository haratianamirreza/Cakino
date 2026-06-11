<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">ویرایش دسته‌بندی: {{ $category->name }}</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-pink-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="نام دسته‌بندی" />
                <x-text-input id="name" name="name" type="text" class="mt-1 w-full" :value="old('name', $category->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="slug" value="اسلاگ" />
                <x-text-input id="slug" name="slug" type="text" class="mt-1 w-full" :value="old('slug', $category->slug)" />
                <x-input-error :messages="$errors->get('slug')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="توضیحات" />
                <textarea id="description" name="description" rows="3"
                          class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">{{ old('description', $category->description) }}</textarea>
            </div>

            <div>
                <x-input-label for="image" value="تصویر جدید (اختیاری)" />
                @if ($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" class="h-20 rounded-lg my-2" alt="">
                @endif
                <input type="file" id="image" name="image" accept="image/*" class="mt-1 w-full text-sm">
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded text-pink-600 focus:ring-pink-500">
                <span class="text-sm">فعال باشد</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">به‌روزرسانی</button>
                <a href="{{ route('categories.index') }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50">انصراف</a>
            </div>
        </form>
    </div>
</x-app-layout>
