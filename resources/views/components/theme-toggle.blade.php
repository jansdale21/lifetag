<!-- Theme Toggle Button -->
<button 
    type="button" 
    data-theme-toggle
    class="relative p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-700"
    aria-label="Switch to dark mode"
    aria-pressed="false"
    title="Toggle theme"
>
    <!-- Sun Icon (shown in dark mode) -->
    <svg 
        data-theme-icon="sun"
        class="h-5 w-5 hidden" 
        fill="none" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <path 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" 
        />
    </svg>
    
    <!-- Moon Icon (shown in light mode) -->
    <svg 
        data-theme-icon="moon"
        class="h-5 w-5" 
        fill="none" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <path 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" 
        />
    </svg>
</button>
