<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">ویرایش افزودنی: {{ $topping->name }}</h2>
    </x-slot>

    <div class="max-w-xl mx-auto px-4 py-8">
        <form method="POST" action="{{ route('toppings.update', $topping) }}" class="bg-white rounded-2xl border border-pink-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="نام افزودنی" />
                <x-text-input id="name" name="name" type="text" class="mt-1 w-full" :value="old('name', $topping->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="توضیحات" />
                <textarea id="description" name="description" rows="2"
                          class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">{{ old('description', $topping->description) }}</textarea>
            </div>

            <div>
                <x-input-label for="price" value="قیمت (تومان)" />
                <x-text-input id="price" name="price" type="number" min="0" class="mt-1 w-full" :value="old('price', $topping->price)" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $topping->is_active)) class="rounded text-pink-600 focus:ring-pink-500">
                <span class="text-sm">فعال باشد</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">به‌روزرسانی</button>
                <a href="{{ route('toppings.index') }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50">انصراف</a>
            </div>
        </form>
    </div>
</x-app-layout>
