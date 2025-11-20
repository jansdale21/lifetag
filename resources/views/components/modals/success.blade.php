{{-- Success Modal Component --}}
<div id="success-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
        <div class="text-center">
            <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/20">
                <svg class="size-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 id="success-title" class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">Success!</h3>
            <p id="success-message" class="text-sm text-gray-600 dark:text-gray-400"></p>
            <button
                id="success-ok-btn"
                class="mt-6 w-full rounded-lg bg-blue-600 px-4 py-2 text-white transition hover:bg-blue-700"
            >
                OK
            </button>
        </div>
    </div>
</div>
