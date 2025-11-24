<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LifeTag') }} - @yield('title', 'Check-In Kiosk')</title>

    <!-- Theme: Apply before render to prevent flash -->
    <script>
        (localStorage.theme==='dark'||(!localStorage.theme&&matchMedia('(prefers-color-scheme:dark)').matches))?document.documentElement.classList.add('dark'):document.documentElement.classList.remove('dark');
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/theme-toggle.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 via-blue-50/30 to-purple-50/30 dark:from-gray-950 dark:via-blue-950/20 dark:to-purple-950/20">
    
    <div class="min-h-screen flex flex-col">
        
        <!-- Header -->
        <div class="bg-white/85 dark:bg-gray-800/85 backdrop-blur-xl border-b border-gray-200/60 dark:border-gray-700/60 shadow-sm">
            <div class="px-8 py-6 max-w-7xl mx-auto">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <!-- Logo -->
                        <img src="{{ asset('images/lifetag_logo_wide.png') }}" alt="LifeTag" class="h-8 w-auto max-w-[140px]">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">@yield('header', 'LifeTag Check-In')</h1>
                            <p class="text-sm text-gray-600 dark:text-gray-400" id="current-time">{{ now()->format('l, F j, Y - g:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Theme Toggle -->
                        <button data-theme-toggle class="p-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 rounded-lg transition-colors hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg data-theme-icon="sun" class="hidden w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                            </svg>
                            <svg data-theme-icon="moon" class="hidden w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-6xl">
                @yield('content')
            </div>
        </div>

    </div>

    @stack('scripts')

</body>
</html>
