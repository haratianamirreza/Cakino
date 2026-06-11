{{-- کامپوننت نمایش پیام‌های flash موفقیت/خطا و خطاهای اعتبارسنجی --}}
@if (session('success'))
    <div class="mt-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mt-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mt-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
        <ul class="list-disc pe-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
