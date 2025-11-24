<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LifeTag') }} - @yield('title', 'Parent Dashboard')</title>

    <!-- Theme: Apply before render to prevent flash (Tailwind best practice) -->
    <script>
        (localStorage.theme==='dark'||(!localStorage.theme&&matchMedia('(prefers-color-scheme:dark)').matches))?document.documentElement.classList.add('dark'):document.documentElement.classList.remove('dark');
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/theme-toggle.js', 'resources/js/mobile-menu.js', 'resources/js/dropdown.js'])
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 page-enter">
    <div class="min-h-screen">
        <!-- Top Navigation -->
        <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm animate-slide-in-left">
            @include('components.parent.topbar')
        </header>

        <!-- Page Content -->
        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
