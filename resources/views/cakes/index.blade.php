<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">همه کیک‌ها</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        {{-- فیلتر و جستجو --}}
        <form method="GET" action="{{ route('cakes.index') }}" class="bg-white rounded-2xl border border-pink-100 p-4 mb-8 flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجوی نام کیک..."
                   class="flex-1 rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
            <select name="category" class="rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                <option value="">همه دسته‌بندی‌ها</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition">
                جستجو
            </button>
        </form>

        @if ($cakes->isEmpty())
            <div class="text-center text-gray-500 py-16">کیکی با این مشخصات یافت نشد.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($cakes as $cake)
                    <x-cake-card :cake="$cake" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $cakes->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
