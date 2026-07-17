<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            <span class="me-1">{{ $category->icon ?? '🧁' }}</span>
            دسته‌بندی: {{ $category->name }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if ($category->description)
            <p class="text-gray-600 mb-6">{{ $category->description }}</p>
        @endif

        <h3 class="font-bold text-gray-800 mb-4">کیک‌های این دسته‌بندی</h3>

        @if ($category->cakes->isEmpty())
            <p class="text-gray-500">کیکی در این دسته‌بندی وجود ندارد.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($category->cakes as $cake)
                    <x-cake-card :cake="$cake" />
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
