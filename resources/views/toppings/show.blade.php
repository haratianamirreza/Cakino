<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">افزودنی: {{ $topping->name }}</h2>
    </x-slot>

    <div class="max-w-xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl border border-pink-100 p-6 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-gray-500">نام</span>
                <span class="font-medium">{{ $topping->name }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">قیمت</span>
                <x-price :amount="$topping->price" class="text-pink-600" />
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">وضعیت</span>
                <span>{{ $topping->is_active ? 'فعال' : 'غیرفعال' }}</span>
            </div>
            @if ($topping->description)
                <p class="text-gray-600 pt-2 border-t border-gray-100">{{ $topping->description }}</p>
            @endif

            <div class="pt-3">
                <a href="{{ route('toppings.edit', $topping) }}" class="text-blue-600 hover:text-blue-700">ویرایش</a>
            </div>
        </div>
    </div>
</x-app-layout>
