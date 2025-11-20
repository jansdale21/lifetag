<!-- Patient Selection -->
<div class="mb-6">
    <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Select Child <span class="text-red-500">*</span>
    </label>
    <select name="patient_id" id="patient_id" required
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('patient_id') border-red-500 @enderror">
        <option value="">Choose a child</option>
        @foreach($patients as $patient)
            <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id ?? '') == $patient->id ? 'selected' : '' }}>
                {{ $patient->first_name }} {{ $patient->last_name }} ({{ $patient->date_of_birth->format('M d, Y') }})
            </option>
        @endforeach
    </select>
    @error('patient_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<!-- Appointment Date -->
<div class="mb-6">
    <label for="appointment_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Appointment Date <span class="text-red-500">*</span>
    </label>
    <input type="date" name="appointment_date" id="appointment_date" 
        value="{{ old('appointment_date', isset($appointment) ? $appointment->appointment_date->format('Y-m-d') : '') }}" 
        min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
        required
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('appointment_date') border-red-500 @enderror">
    @error('appointment_date')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    <p id="date-warning" class="mt-1 text-sm text-red-600 dark:text-red-400 hidden"></p>
</div>

<!-- Appointment Time -->
<div class="mb-6">
    <label for="appointment_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Appointment Time <span class="text-red-500">*</span>
    </label>
    <input type="time" name="appointment_time" id="appointment_time" 
        value="{{ old('appointment_time', isset($appointment) ? $appointment->appointment_time : '') }}" 
        required
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('appointment_time') border-red-500 @enderror">
    @error('appointment_time')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    <p id="time-warning" class="mt-1 text-sm text-red-600 dark:text-red-400 hidden"></p>
</div>

<!-- Reason -->
<div class="mb-6">
    <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Reason for Appointment <span class="text-red-500">*</span>
    </label>
    <textarea name="reason" id="reason" rows="4" required
        placeholder="Please describe the reason for this appointment..."
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('reason') border-red-500 @enderror">{{ old('reason', $appointment->reason ?? '') }}</textarea>
    @error('reason')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maximum 500 characters</p>
</div>

<!-- Info Box -->
<div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
    <div class="flex items-start">
        <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="text-sm text-blue-800 dark:text-blue-300">
            <p class="font-medium mb-1">Please Note:</p>
            <ul class="list-disc list-inside space-y-1">
                <li>Your appointment request will be pending until approved by the administrator</li>
                <li>You will be notified once your appointment is confirmed</li>
                <li>Please arrive 10 minutes before your scheduled time</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let unavailableDates = [];
    
    // Fetch unavailable dates
    fetch('{{ route('parent.appointments.unavailable-dates') }}')
        .then(response => response.json())
        .then(data => {
            unavailableDates = data;
            checkSelectedDateTime();
        });
    
    const dateInput = document.getElementById('appointment_date');
    const timeInput = document.getElementById('appointment_time');
    const dateWarning = document.getElementById('date-warning');
    const timeWarning = document.getElementById('time-warning');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    function checkSelectedDateTime() {
        const selectedDate = dateInput.value;
        const selectedTime = timeInput.value;
        
        if (!selectedDate) {
            dateWarning.classList.add('hidden');
            timeWarning.classList.add('hidden');
            submitBtn.disabled = false;
            return;
        }
        
        const unavailable = unavailableDates.find(ud => ud.date === selectedDate);
        
        if (!unavailable) {
            dateWarning.classList.add('hidden');
            timeWarning.classList.add('hidden');
            submitBtn.disabled = false;
            return;
        }
        
        if (unavailable.type === 'full_day') {
            dateWarning.textContent = `⚠️ Clinic is closed on this date. Reason: ${unavailable.reason}`;
            dateWarning.classList.remove('hidden');
            submitBtn.disabled = true;
            return;
        }
        
        if (unavailable.type === 'time_slot' && selectedTime) {
            if (selectedTime >= unavailable.start_time && selectedTime <= unavailable.end_time) {
                timeWarning.textContent = `⚠️ Clinic is unavailable from ${formatTime(unavailable.start_time)} to ${formatTime(unavailable.end_time)}. Reason: ${unavailable.reason}`;
                timeWarning.classList.remove('hidden');
                submitBtn.disabled = true;
                return;
            }
        }
        
        dateWarning.classList.add('hidden');
        timeWarning.classList.add('hidden');
        submitBtn.disabled = false;
    }
    
    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}:${minutes} ${ampm}`;
    }
    
    dateInput.addEventListener('change', checkSelectedDateTime);
    timeInput.addEventListener('change', checkSelectedDateTime);
});
</script>
