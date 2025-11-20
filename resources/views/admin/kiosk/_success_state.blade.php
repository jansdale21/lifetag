<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 border border-gray-200 dark:border-gray-700">
    <!-- Success Icon -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-green-100 dark:bg-green-900/30 rounded-full mb-4">
            <svg class="w-12 h-12 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">Check-In Successful!</h2>
        <p class="text-lg text-gray-600 dark:text-gray-400" id="success-message">Welcome back!</p>
    </div>

    <!-- Patient Info Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-blue-600 dark:bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold" id="patient-avatar">
                    
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white" id="patient-name"></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400" id="patient-id"></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-6">
            <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Visit Details</h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Check-in Time:</span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white" id="checkin-time"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Visit Type:</span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white" id="visit-type"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment Info (if exists) -->
    <div id="appointment-info" class="hidden bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
        <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h4 class="text-sm font-semibold text-blue-900 dark:text-blue-100">Appointment Confirmed</h4>
        </div>
        <p class="text-sm text-blue-700 dark:text-blue-300" id="appointment-details"></p>
    </div>

    <!-- Auto-dismiss countdown -->
    <div class="text-center">
        <p class="text-gray-600 dark:text-gray-400">
            This screen will reset in <span id="countdown" class="font-bold text-blue-600 dark:text-blue-400">5</span> seconds
        </p>
    </div>
</div>
