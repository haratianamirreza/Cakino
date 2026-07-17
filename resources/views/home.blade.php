<x-app-layout>
    {{-- بخش معرفی --}}
    <section class="bg-gradient-to-l from-pink-500 to-rose-400 text-white">
        <div class="max-w-7xl mx-auto px-4 py-20 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold mb-4">🍰 کیکینو</h1>
            <p class="text-lg sm:text-xl mb-8 opacity-90">
                کیک دلخواهت رو خودت بساز؛ طرح، وزن و مواد رو انتخاب کن و سفارش بده!
            </p>
            <a href="{{ route('orders.create') }}"
               class="inline-block bg-white text-pink-600 font-bold px-8 py-3 rounded-full shadow hover:bg-pink-50 transition">
                ساخت سفارش سفارشی
            </a>
        </div>
    </section>

    {{-- دسته‌بندی‌ها --}}
    <section class="max-w-7xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">دسته‌بندی‌ها</h2>
        @if ($categories->isEmpty())
            <p class="text-gray-500">هنوز دسته‌بندی‌ای ثبت نشده است.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                       class="bg-white rounded-2xl border border-pink-100 p-6 text-center hover:shadow-md transition">
                        <div class="text-4xl mb-2">{{ $category->icon ?? '🧁' }}</div>
                        <div class="font-semibold text-gray-800">{{ $category->name }}</div>
                        <div class="text-xs text-gray-400 mt-1">{{ $category->cakes_count }} کیک</div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- کیک‌های منتخب --}}
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">کیک‌های منتخب</h2>
            <a href="{{ route('cakes.index') }}" class="text-pink-600 hover:text-pink-700">مشاهده همه &larr;</a>
        </div>

        @if ($featuredCakes->isEmpty())
            <p class="text-gray-500">هنوز کیکی ثبت نشده است.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredCakes as $cake)
                    <x-cake-card :cake="$cake" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
