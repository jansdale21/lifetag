<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LifeTag') }} - @yield('title', 'Admin Dashboard')</title>

    <!-- Theme: Apply before render to prevent flash (Tailwind best practice) -->
    <script>
        (localStorage.theme==='dark'||(!localStorage.theme&&matchMedia('(prefers-color-scheme:dark)').matches))?document.documentElement.classList.add('dark'):document.documentElement.classList.remove('dark');
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/theme-toggle.js', 'resources/js/mobile-menu.js', 'resources/js/mobile-search.js', 'resources/js/dropdown.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 via-blue-50/30 to-purple-50/30 dark:from-gray-950 dark:via-blue-950/20 dark:to-purple-950/20 page-enter">
    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-menu-overlay" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden transition-opacity duration-300"></div>

    <!-- Mobile Sidebar -->
    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white/85 dark:bg-gray-800/85 backdrop-blur-xl border-r border-gray-200/60 dark:border-gray-700/60 transform -translate-x-full sidebar-transition lg:hidden shadow-2xl">
        <div class="flex items-center justify-end h-16 px-4 border-b border-gray-200/80 dark:border-gray-700/80">
            <button id="close-mobile-menu" class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus-ring rounded-lg">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        @include('components.admin.sidebar')
    </aside>

    <!-- Desktop Sidebar - Fixed Position for Overlay Effect -->
    <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white/85 dark:bg-gray-800/85 backdrop-blur-xl border-r border-gray-200/60 dark:border-gray-700/60 hidden lg:block shadow-xl">
        @include('components.admin.sidebar')
    </aside>

    <!-- Main Content Area with Left Padding for Sidebar -->
    <div class="min-h-screen lg:pl-64">
        <!-- Top Navigation -->
        <header class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-md border-b border-gray-200/80 dark:border-gray-700/80 sticky top-0 z-20">
            @include('components.admin.topbar')
        </header>

        <!-- Page Content -->
        <main class="overflow-x-hidden overflow-y-auto bg-transparent">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Reusable Modals -->
    <x-modals.confirm />
    <x-modals.success />
    
    <!-- Modal Scripts -->
    <script src="{{ asset('js/modal-utils.js') }}"></script>
    
    <!-- Queue Count Polling -->
    <script>
    function updateQueueCount() {
        fetch('{{ route('admin.kiosk.queue.count') }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('queue-count-badge');
                if (badge) {
                    const totalCount = data.checked_in_appointments + data.walk_in_visits;
                    badge.textContent = totalCount;
                    if (totalCount > 0) {
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }
            })
            .catch(error => console.error('Error updating queue count:', error));
    }
    
    // Update queue count every 5 seconds
    setInterval(updateQueueCount, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>
