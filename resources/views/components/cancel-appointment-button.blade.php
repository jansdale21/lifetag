@props(['appointment'])

<div>
    @if(in_array($appointment->status, ['pending', 'scheduled']))
    <button type="button" 
        onclick="openCancelModal{{ $appointment->id }}()"
        {{ $attributes->merge(['class' => 'text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300']) }}>
        {{ $slot->isEmpty() ? 'Cancel' : $slot }}
    </button>

    <!-- Cancel Modal -->
    <div id="cancelModal{{ $appointment->id }}" class="hidden fixed inset-0 bg-black/50 dark:bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md mx-auto">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Cancel Appointment</h3>
                <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">
                    <strong class="font-semibold">Patient:</strong> {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                </p>
                <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">
                    <strong class="font-semibold">Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                    Are you sure you want to cancel this appointment? 
                    <br>This action cannot be undone.
                </p>
                
                <form method="POST" action="{{ route('parent.appointments.cancel', $appointment) }}">
                    @csrf
                    <div class="mb-4">
                        <label for="cancellation_reason{{ $appointment->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Reason for Cancellation <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            name="cancellation_reason" 
                            id="cancellation_reason{{ $appointment->id }}" 
                            rows="4" 
                            required
                            style="color: #1f2937 !important; background-color: #ffffff !important;"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:!bg-gray-700 dark:!text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 resize-none break-words"
                            placeholder="Please explain why you're cancelling..."></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <button type="button" onclick="closeCancelModal{{ $appointment->id }}()"
                            class="px-6 py-2.5 text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-medium transition-colors order-2 sm:order-1">
                            Keep Appointment
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-sm order-1 sm:order-2">
                            Yes, Cancel Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function openCancelModal{{ $appointment->id }}() {
        document.getElementById('cancelModal{{ $appointment->id }}').classList.remove('hidden');
    }

    function closeCancelModal{{ $appointment->id }}() {
        document.getElementById('cancelModal{{ $appointment->id }}').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('cancelModal{{ $appointment->id }}')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeCancelModal{{ $appointment->id }}();
        }
    });
    </script>
    @endif
</div>
