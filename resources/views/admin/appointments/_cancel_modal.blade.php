<!-- Cancel Single Appointment Modal -->
<div id="cancel-appointment-modal" class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <form id="cancel-appointment-form" method="POST">
            @csrf
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Cancel Appointment</h3>
                    <button type="button" onclick="closeCancelModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Cancellation Reason <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        name="cancellation_reason" 
                        required
                        rows="4"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., Doctor unavailable, Patient requested cancellation, Emergency"
                    ></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button 
                        type="button" 
                        onclick="closeCancelModal()"
                        class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg transition"
                    >
                        Close
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition"
                    >
                        Cancel Appointment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Cancel Modal -->
<div id="bulk-cancel-modal" class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <form id="bulk-cancel-form" method="POST" action="{{ route('admin.appointments.bulk-cancel') }}">
            @csrf
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Bulk Cancel Appointments</h3>
                    <button type="button" onclick="closeBulkCancelModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    You are about to cancel <span id="selected-count" class="font-semibold">0</span> appointment(s).
                </p>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Cancellation Reason <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        name="cancellation_reason" 
                        required
                        rows="4"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., Doctor unavailable, Clinic closed, Emergency"
                    ></textarea>
                </div>
                
                <div id="bulk-appointment-ids"></div>
                
                <div class="flex gap-3">
                    <button 
                        type="button" 
                        onclick="closeBulkCancelModal()"
                        class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg transition"
                    >
                        Close
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition"
                    >
                        Cancel Selected
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function showCancelModal(appointmentId) {
    const modal = document.getElementById('cancel-appointment-modal');
    const form = document.getElementById('cancel-appointment-form');
    form.action = `/admin/appointments/${appointmentId}/cancel`;
    modal.classList.remove('hidden');
}

function closeCancelModal() {
    document.getElementById('cancel-appointment-modal').classList.add('hidden');
}

function showBulkCancelModal() {
    const checkboxes = document.querySelectorAll('input[name="appointment_ids[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one appointment to cancel.');
        return;
    }
    
    document.getElementById('selected-count').textContent = checkboxes.length;
    
    const container = document.getElementById('bulk-appointment-ids');
    container.innerHTML = '';
    checkboxes.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'appointment_ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });
    
    document.getElementById('bulk-cancel-modal').classList.remove('hidden');
}

function closeBulkCancelModal() {
    document.getElementById('bulk-cancel-modal').classList.add('hidden');
}

// Close modals on escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeCancelModal();
        closeBulkCancelModal();
    }
});

// Toggle all checkboxes
function toggleAllAppointments(source) {
    const checkboxes = document.querySelectorAll('input[name="appointment_ids[]"]');
    checkboxes.forEach(cb => cb.checked = source.checked);
}
</script>
