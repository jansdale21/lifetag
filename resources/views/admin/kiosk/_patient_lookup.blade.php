<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 border border-gray-200 dark:border-gray-700">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Search Patient</h2>
        <button onclick="resetToIdle()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    
    <div class="space-y-6">
        <!-- Search Input -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by Name or Phone</label>
            <input 
                type="text" 
                id="patient-search-input" 
                placeholder="Enter patient name or phone number..."
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
        </div>

        <!-- Quick Test Options (Debug Mode Only) -->
        @if(config('app.debug'))
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <p class="text-sm font-medium text-yellow-800 dark:text-yellow-300 mb-3">Test NFC Tags:</p>
            <div id="test-tags-list" class="space-y-2">
                <p class="text-xs text-yellow-700 dark:text-yellow-400">Loading available tags...</p>
            </div>
        </div>
        @endif

        <!-- Search Results -->
        <div id="patient-search-results" class="space-y-2 max-h-96 overflow-y-auto">
            <!-- Results will be populated here -->
        </div>

        <div class="flex gap-4 pt-4">
            <button onclick="resetToIdle()" type="button" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors">
                Cancel
            </button>
        </div>
    </div>
</div>
