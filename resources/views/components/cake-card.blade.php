@props(['cake'])

{{-- کامپوننت کارت نمایش یک کیک --}}
<div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden border border-pink-100 flex flex-col">
    <a href="{{ route('cakes.show', $cake) }}" class="block">
        @if ($cake->image)
            <img src="{{ asset('storage/' . $cake->image) }}" alt="{{ $cake->name }}"
                 class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-pink-100 flex items-center justify-center text-6xl">🎂</div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        @if ($cake->category)
            <span class="text-xs text-pink-500 mb-1">{{ $cake->category->name }}</span>
        @endif

        <h3 class="font-bold text-gray-800 mb-1">
            <a href="{{ route('cakes.show', $cake) }}" class="hover:text-pink-600">{{ $cake->name }}</a>
        </h3>

        <p class="text-sm text-gray-500 line-clamp-2 flex-1">{{ $cake->description }}</p>

        <div class="mt-4 flex items-center justify-between">
            <x-price :amount="$cake->base_price" class="text-pink-600" />
            <a href="{{ route('orders.create', ['cake' => $cake->slug]) }}"
               class="text-sm bg-pink-600 text-white px-3 py-1.5 rounded-lg hover:bg-pink-700 transition">
                سفارش
            </a>
        </div>
    </div>
</div>
