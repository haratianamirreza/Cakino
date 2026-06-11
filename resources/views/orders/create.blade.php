<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">ساخت سفارش سفارشی کیک</h2>
    </x-slot>

    @php
        // داده کیک‌ها و افزودنی‌ها برای محاسبه زنده قیمت در سمت کلاینت
        $cakesData = $cakes->mapWithKeys(fn ($c) => [$c->id => [
            'base_price'  => (int) $c->base_price,
            'base_weight' => (float) $c->base_weight,
        ]]);
        $toppingsData = $toppings->mapWithKeys(fn ($t) => [$t->id => (int) $t->price]);
    @endphp

    <div class="max-w-4xl mx-auto px-4 py-8"
         x-data="orderForm(
            {{ Js::from($cakesData) }},
            {{ Js::from($toppingsData) }},
            {{ (int) old('cake_id', optional($selectedCake)->id ?? 0) }},
            {{ (float) old('weight', optional($selectedCake)->base_weight ?? 1) }},
            {{ (int) old('quantity', 1) }}
         )">
        <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
            @csrf

            {{-- مرحله ۱: انتخاب کیک پایه --}}
            <div class="bg-white rounded-2xl border border-pink-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">۱) انتخاب کیک پایه</h3>
                <select name="cake_id" x-model.number="cakeId" required
                        class="w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                    <option value="0" disabled>یک کیک انتخاب کنید...</option>
                    @foreach ($cakes as $cake)
                        <option value="{{ $cake->id }}">{{ $cake->name }} ({{ $cake->category?->name }})</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('cake_id')" class="mt-2" />
            </div>

            {{-- مرحله ۲: طرح، وزن، تعداد --}}
            <div class="bg-white rounded-2xl border border-pink-100 p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-3">
                    <h3 class="font-bold text-gray-800 mb-2">۲) سفارشی‌سازی</h3>
                </div>

                <div>
                    <x-input-label for="design" value="طرح کیک" />
                    <select name="design" id="design" class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                        <option value="">بدون طرح خاص</option>
                        @foreach ($designs as $design)
                            <option value="{{ $design }}" @selected(old('design') === $design)>{{ $design }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="weight" value="وزن (کیلوگرم)" />
                    <select name="weight" id="weight" x-model.number="weight" class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                        @foreach (['0.5', '1', '1.5', '2', '3', '4', '5'] as $w)
                            <option value="{{ $w }}">{{ $w }} کیلوگرم</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="quantity" value="تعداد" />
                    <input type="number" name="quantity" id="quantity" min="1" max="50" x-model.number="quantity"
                           class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                </div>

                <div class="sm:col-span-3">
                    <x-input-label for="message_on_cake" value="پیام/نوشته روی کیک (اختیاری)" />
                    <input type="text" name="message_on_cake" id="message_on_cake" maxlength="120" value="{{ old('message_on_cake') }}"
                           placeholder="مثلاً: تولدت مبارک!"
                           class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">
                </div>
            </div>

            {{-- مرحله ۳: افزودنی‌ها --}}
            <div class="bg-white rounded-2xl border border-pink-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">۳) افزودنی‌ها (اختیاری)</h3>
                @if ($toppings->isEmpty())
                    <p class="text-gray-500 text-sm">افزودنی‌ای موجود نیست.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($toppings as $topping)
                            <label class="flex items-center gap-2 border border-gray-200 rounded-lg p-3 cursor-pointer hover:border-pink-300">
                                <input type="checkbox" name="toppings[]" value="{{ $topping->id }}"
                                       x-model.number="selectedToppings"
                                       @checked(in_array($topping->id, old('toppings', [])))
                                       class="rounded text-pink-600 focus:ring-pink-500">
                                <span class="flex-1 text-sm">{{ $topping->name }}</span>
                                <span class="text-xs text-gray-500">+<x-price :amount="$topping->price" /></span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- مرحله ۴: اطلاعات تحویل --}}
            <div class="bg-white rounded-2xl border border-pink-100 p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <h3 class="font-bold text-gray-800 mb-2">۴) اطلاعات تحویل</h3>
                </div>

                <div>
                    <x-input-label for="customer_name" value="نام تحویل‌گیرنده" />
                    <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1 w-full"
                                  :value="old('customer_name', auth()->user()->name)" required />
                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="شماره تماس" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 w-full" :value="old('phone')" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label for="address" value="آدرس تحویل" />
                    <textarea id="address" name="address" rows="2" required
                              class="mt-1 w-full rounded-lg border-gray-300 focus:border-pink-500 focus:ring-pink-500">{{ old('address') }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="delivery_date" value="تاریخ تحویل (اختیاری)" />
                    <x-text-input id="delivery_date" name="delivery_date" type="date" class="mt-1 w-full" :value="old('delivery_date')" />
                    <x-input-error :messages="$errors->get('delivery_date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="note" value="یادداشت (اختیاری)" />
                    <x-text-input id="note" name="note" type="text" class="mt-1 w-full" :value="old('note')" />
                </div>
            </div>

            {{-- خلاصه قیمت و ثبت --}}
            <div class="bg-pink-50 rounded-2xl border border-pink-200 p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-lg">
                    مبلغ قابل پرداخت:
                    <span class="font-extrabold text-pink-600" x-text="formattedTotal()"></span>
                    <span class="text-sm text-gray-500">تومان</span>
                </div>
                <button type="submit" class="bg-pink-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-pink-700 transition">
                    ثبت نهایی سفارش
                </button>
            </div>
        </form>
    </div>

    <script>
        function orderForm(cakes, toppings, initialCake, initialWeight, initialQuantity) {
            return {
                cakes: cakes,
                toppings: toppings,
                cakeId: initialCake,
                weight: initialWeight,
                quantity: initialQuantity,
                selectedToppings: @json(array_map('intval', old('toppings', []))),

                cakePrice() {
                    const cake = this.cakes[this.cakeId];
                    if (!cake) return 0;
                    const base = cake.base_weight || 1;
                    return Math.round(cake.base_price * (this.weight / base));
                },
                toppingsPrice() {
                    return this.selectedToppings.reduce((sum, id) => sum + (this.toppings[id] || 0), 0);
                },
                total() {
                    return (this.cakePrice() + this.toppingsPrice()) * (this.quantity || 1);
                },
                formattedTotal() {
                    return new Intl.NumberFormat('fa-IR').format(this.total());
                },
            }
        }
    </script>
</x-app-layout>
