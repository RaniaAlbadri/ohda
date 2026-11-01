<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'عُهدة') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="ohda-app font-sans antialiased">
        <a class="ohda-skip-link" href="#main-content">انتقل إلى المحتوى</a>
        <div class="min-h-screen ohda-shell">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="ohda-page-header">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main id="main-content" tabindex="-1">
                {{ $slot }}
            </main>
            <footer class="ohda-footer"><div><a href="{{ route('items.index') }}">عُهدة</a><p>أدوات نتشاركها، وثقة نبنيها.</p><span>مع بعض، نستفيد أكثر.</span></div></footer>
        </div>
    </body>
</html>
