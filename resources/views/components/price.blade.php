<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 font-semibold']) }}>
    <span>{{ $formatted() }}</span>
    <span class="text-xs text-gray-500">{{ $currency }}</span>
</span>
