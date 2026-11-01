<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'عُهدة') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-200 text-gray-900 antialiased" style="font-family: Tahoma, Arial, sans-serif;">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
            <a href="{{ url('/') }}" class="mb-6 inline-flex items-center gap-3 rounded-lg text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700" aria-label="عُهدة — الصفحة الرئيسية">
                <span aria-hidden="true" class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-900 text-2xl font-bold text-white">ع</span>
                <span class="text-3xl font-bold">عُهدة</span>
            </a>
            <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-400 bg-white shadow-lg">
                <div class="border-b border-emerald-900 bg-emerald-800 px-6 py-6 text-white sm:px-8">
                    <p class="text-lg font-bold">أدوات نتشاركها، ومجتمع يجمعنا</p>
                    <p class="mt-2 text-sm leading-7 text-emerald-50">استعر ما تحتاجه وشارك أدواتك مع الآخرين.</p>
                </div>
                <main class="px-6 py-7 sm:px-8">
                    {{ $slot }}
                </main>
            </div>
            <p class="mt-6 text-center text-xs leading-6 text-gray-600">عُهدة — منصة لمشاركة الأدوات واستعارتها</p>
        </div>
    </body>
</html>