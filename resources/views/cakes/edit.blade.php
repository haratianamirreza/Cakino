<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">ویرایش کیک: {{ $cake->name }}</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <form method="POST" action="{{ route('cakes.update', $cake) }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-pink-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="category_id" value="دسته‌بندی" />
                <select name="category_id" id="category_id" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $cake->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="name" value="نام کیک" />
                <x-text-input id="name" name="name" type="text" class="mt-1 w-full" :value="old('name', $cake->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="slug" value="اسلاگ" />
                <x-text-input id="slug" name="slug" type="text" class="mt-1 w-full" :value="old('slug', $cake->slug)" />
                <x-input-error :messages="$errors->get('slug')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="توضیحات" />
                <textarea id="description" name="description" rows="3"
                          class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">{{ old('description', $cake->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="base_price" value="قیمت پایه (تومان)" />
                    <x-text-input id="base_price" name="base_price" type="number" min="0" class="mt-1 w-full" :value="old('base_price', $cake->base_price)" required />
                    <x-input-error :messages="$errors->get('base_price')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="base_weight" value="وزن پایه (کیلوگرم)" />
                    <x-text-input id="base_weight" name="base_weight" type="number" step="0.25" min="0.25" class="mt-1 w-full" :value="old('base_weight', $cake->base_weight)" required />
                    <x-input-error :messages="$errors->get('base_weight')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="image" value="تصویر جدید (اختیاری)" />
                @if ($cake->image)
                    <img src="{{ asset('storage/' . $cake->image) }}" class="h-20 rounded-lg my-2" alt="">
                @endif
                <input type="file" id="image" name="image" accept="image/*" class="mt-1 w-full text-sm">
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $cake->is_available)) class="rounded text-pink-600 focus:ring-pink-500">
                <span class="text-sm">موجود باشد</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">به‌روزرسانی</button>
                <a href="{{ route('cakes.show', $cake) }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50">انصراف</a>
            </div>
        </form>
    </div>
</x-app-layout>
