<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl border border-pink-100 overflow-hidden md:flex">
            <div class="md:w-1/2">
                @if ($cake->image)
                    <img src="{{ asset('storage/' . $cake->image) }}" alt="{{ $cake->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-72 md:h-full bg-pink-100 flex items-center justify-center text-8xl">🎂</div>
                @endif
            </div>

            <div class="md:w-1/2 p-6 flex flex-col">
                @if ($cake->category)
                    <a href="{{ route('categories.show', $cake->category) }}" class="text-sm text-pink-500 mb-2">
                        {{ $cake->category->name }}
                    </a>
                @endif

                <h1 class="text-2xl font-bold text-gray-800 mb-3">{{ $cake->name }}</h1>
                <p class="text-gray-600 leading-relaxed flex-1">{{ $cake->description }}</p>

                <div class="mt-4 space-y-2 text-sm text-gray-600">
                    <div>وزن پایه: <span class="font-semibold">{{ $cake->base_weight }} کیلوگرم</span></div>
                    <div class="flex items-center gap-2">
                        قیمت پایه:
                        <x-price :amount="$cake->base_price" class="text-pink-600 text-lg" />
                    </div>
                </div>

                <a href="{{ route('orders.create', ['cake' => $cake->slug]) }}"
                   class="mt-6 text-center bg-pink-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-pink-700 transition">
                    سفارشی‌سازی و ثبت سفارش
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('cakes.edit', $cake) }}" class="flex-1 text-center border border-gray-300 rounded-lg py-2 text-sm hover:bg-gray-50">ویرایش</a>
                            <form method="POST" action="{{ route('cakes.destroy', $cake) }}" class="flex-1"
                                  onsubmit="return confirm('آیا از حذف این کیک مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full border border-red-300 text-red-600 rounded-lg py-2 text-sm hover:bg-red-50">حذف</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
