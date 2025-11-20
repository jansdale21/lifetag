<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LifeTag') }} - @yield('title', 'Welcome')</title>

    <!-- Theme: Apply before render to prevent flash (Tailwind best practice) -->
    <script>
        (localStorage.theme==='dark'||(!localStorage.theme&&matchMedia('(prefers-color-scheme:dark)').matches))?document.documentElement.classList.add('dark'):document.documentElement.classList.remove('dark');
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/auth-validation.js', 'resources/js/theme-toggle.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800 page-enter">
    <!-- Theme Toggle (top right) -->
    <div class="absolute top-4 right-4 z-10 animate-slide-in-right">
        <x-theme-toggle />
    </div>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <!-- Logo -->
        <div class="mb-8 animate-fade-in">
            <a href="/" class="group block">
                <img src="{{ asset('images/lifetag_logo_wide.png') }}" alt="LifeTag" class="w-auto h-24 max-w-xs group-hover:scale-105 transition-transform duration-300">
            </a>
        </div>

        <!-- Content -->
        <div class="w-full sm:max-w-md px-6 py-8 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl shadow-2xl overflow-hidden sm:rounded-2xl border border-gray-200/50 dark:border-gray-700/50 animate-scale-in hover-lift">
            @yield('content')
        </div>
        
        <!-- Footer -->
        <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400 animate-fade-in">
            <p>© {{ date('Y') }} LifeTag. All rights reserved.</p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
