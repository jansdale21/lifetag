<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 border border-gray-200 dark:border-gray-700">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-32 h-32 bg-gradient-to-br from-blue-500 to-green-500 rounded-full mb-6 scan-pulse shadow-xl">
            <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Tap Your Tag</h2>
        <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">Place your NFC tag on the scanner</p>
        
        <!-- Scanner Status Indicator -->
        <div class="scanner-status inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-full mb-8">
            <span class="relative flex h-3 w-3 bg-gray-400 rounded-full"></span>
            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Connecting...</span>
        </div>
        
        <!-- Walk-in Option -->
        <div class="pt-8 border-t border-gray-300 dark:border-gray-600">
            <p class="text-base text-gray-600 dark:text-gray-400 mb-4">Don't have an NFC tag?</p>
            <div class="flex gap-4 justify-center flex-wrap">
                <button onclick="showWalkInForm()" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Walk-In Check-In
                </button>
                <button onclick="showPatientLookup()" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search Patient
                </button>
                @if(config('app.debug'))
                <button onclick="simulateScan()" class="inline-flex items-center gap-2 px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Test Scan
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes scan-pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.8; }
    }
    .scan-pulse {
        animation: scan-pulse 2s ease-in-out infinite;
    }
</style>
