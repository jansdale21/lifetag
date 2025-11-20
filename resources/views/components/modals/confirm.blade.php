{{-- Confirmation Modal Component --}}
<div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
        <div class="text-center">
            <div id="confirm-icon" class="mx-auto mb-4 flex size-16 items-center justify-center">
                <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 id="confirm-title" class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">Are you sure?</h3>
            <p id="confirm-message" class="text-sm text-gray-600 dark:text-gray-400"></p>
            <div class="mt-6 flex flex-row gap-3">
                <button
                    id="confirm-cancel-btn"
                    class="flex-1 rounded-lg border border-gray-300 bg-white px-6 py-3 text-base font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    Cancel
                </button>
                <button
                    id="confirm-ok-btn"
                    class="flex-1 rounded-lg px-6 py-3 text-base font-semibold text-white transition"
                >
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>
