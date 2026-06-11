<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'کیکینو') }}</title>

        <!-- فونت فارسی وزیرمتن -->
        <link rel="preconnect" href="https://cdn.jsdelivr.net">
        <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: Vazirmatn, ui-sans-serif, system-ui, sans-serif; }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-pink-50">
            @include('layouts.navigation')

            <!-- سرتیتر صفحه -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- پیام‌های وضعیت (flash) -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-alert />
            </div>

            <!-- محتوای صفحه -->
            <main>
                {{ $slot }}
            </main>

            <footer class="mt-16 bg-white border-t border-pink-100">
                <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
                    🍰 کیکینو — سفارش آنلاین کیک سفارشی &copy; {{ date('Y') }}
                </div>
            </footer>
        </div>
    </body>
</html>
