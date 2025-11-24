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
        min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
        required
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('appointment_date') border-red-500 @enderror">
    @error('appointment_date')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    <p id="date-warning" class="mt-1 text-sm text-red-600 dark:text-red-400 hidden"></p>
</div>

<!-- Appointment Time Slot -->
<div class="mb-6">
    <label for="appointment_slot_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        Select Time Slot <span class="text-red-500">*</span>
    </label>
    <div id="slot-loading" class="text-center py-8 text-gray-500 dark:text-gray-400">
        <svg class="animate-spin h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p>Loading available time slots...</p>
    </div>
    <div id="slot-select" class="hidden">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Select a date first to see available time slots</p>
    </div>
    <input type="hidden" name="appointment_slot_id" id="appointment_slot_id" value="{{ old('appointment_slot_id', $appointment->appointment_slot_id ?? '') }}">
    @error('appointment_slot_id')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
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
    let allSlots = [];
    
    const dateInput = document.getElementById('appointment_date');
    const dateWarning = document.getElementById('date-warning');
    const slotLoading = document.getElementById('slot-loading');
    const slotSelect = document.getElementById('slot-select');
    const slotIdInput = document.getElementById('appointment_slot_id');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    // Fetch unavailable dates
    fetch('{{ route('parent.appointments.unavailable-dates') }}')
        .then(response => response.json())
        .then(data => {
            unavailableDates = data;
        });
    
    // Hide loading initially
    slotLoading.classList.add('hidden');
    slotSelect.classList.remove('hidden');
    
    if (dateInput.value) {
        loadSlotsForDate(dateInput.value);
    }
    
    dateInput.addEventListener('change', function() {
        const selectedDate = this.value;
        
        if (!selectedDate) {
            slotSelect.innerHTML = '<p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Select a date first to see available time slots</p>';
            dateWarning.classList.add('hidden');
            return;
        }
        
        // Check if date is unavailable
        const unavailable = unavailableDates.find(ud => ud.date === selectedDate);
        
        if (unavailable && unavailable.type === 'full_day') {
            dateWarning.textContent = `⚠️ Clinic is closed on this date. Reason: ${unavailable.reason}`;
            dateWarning.classList.remove('hidden');
            slotSelect.innerHTML = '<p class="text-sm text-red-600 dark:text-red-400">No available slots on this date</p>';
            submitBtn.disabled = true;
            return;
        }
        
        dateWarning.classList.add('hidden');
        loadSlotsForDate(selectedDate);
    });
    
    function loadSlotsForDate(date) {
        const dateObj = new Date(date + 'T00:00:00');
        const dayOfWeek = dateObj.toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
        
        console.log('Selected date:', date);
        console.log('Day of week:', dayOfWeek);
        
        slotLoading.classList.remove('hidden');
        slotSelect.classList.add('hidden');
        
        // Fetch fresh slots data from API with cache busting
        Promise.all([
            fetch('/api/appointment-slots?_=' + Date.now()).then(r => r.json()),
            fetch(`/api/appointment-slots/availability?date=${date}&_=` + Date.now()).then(r => r.json())
        ])
            .then(([allSlotsData, slotsData]) => {
                console.log('All slots from API:', allSlotsData);
                console.log('Filtering for day:', dayOfWeek);
                
                slotLoading.classList.add('hidden');
                slotSelect.classList.remove('hidden');
                
                const daySlots = allSlotsData.filter(slot => {
                    const matches = slot.day_of_week.toLowerCase() === dayOfWeek && slot.is_active;
                    console.log(`Slot ${slot.id}: day_of_week="${slot.day_of_week}" matches "${dayOfWeek}"? ${matches}`);
                    return matches;
                });
                
                console.log('Filtered day slots:', daySlots);
                
                if (daySlots.length === 0) {
                    slotSelect.innerHTML = '<p class="text-sm text-gray-600 dark:text-gray-400">No appointment slots available for this day</p>';
                    submitBtn.disabled = true;
                    return;
                }
                
                let html = '<div class="grid grid-cols-2 gap-3">';
                
                daySlots.forEach(slot => {
                    const slotData = slotsData.find(s => s.id === slot.id);
                    const booked = slotData ? slotData.booked : 0;
                    const available = slot.max_capacity - booked;
                    const isFull = available <= 0;
                    const isAlmostFull = available <= 2 && available > 0;
                    
                    // Check if time has passed for today's appointments
                    const isToday = date === new Date().toISOString().split('T')[0];
                    const now = new Date();
                    let hasTimePassed = false;
                    
                    if (isToday) {
                        // Parse slot end time
                        const [endHours, endMinutes] = slot.end_time.split(':').map(Number);
                        const slotEndTime = new Date();
                        slotEndTime.setHours(endHours, endMinutes, 0, 0);
                        hasTimePassed = now > slotEndTime;
                    }
                    
                    const isUnavailable = isFull || hasTimePassed;
                    
                    const statusClass = isUnavailable ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed opacity-60' : 
                                       isAlmostFull ? 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-300 dark:border-yellow-700 hover:bg-yellow-100 dark:hover:bg-yellow-900/30' :
                                       'bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-blue-900/20';
                    
                    const statusBadge = hasTimePassed ? '<span class="text-xs font-semibold text-gray-600 dark:text-gray-400">TIME PASSED</span>' :
                                       isFull ? '<span class="text-xs font-semibold text-red-600 dark:text-red-400">FULL</span>' :
                                       isAlmostFull ? '<span class="text-xs font-semibold text-yellow-600 dark:text-yellow-400">' + available + ' left</span>' :
                                       '<span class="text-xs text-green-600 dark:text-green-400">' + available + ' available</span>';
                    
                    const dayName = slot.day_of_week.charAt(0).toUpperCase() + slot.day_of_week.slice(1);
                    html += `
                        <button type="button" 
                                class="slot-btn p-4 border-2 rounded-lg text-left transition-all ${statusClass}"
                                data-slot-id="${slot.id}"
                                ${isUnavailable ? 'disabled' : ''}>
                            <div class="font-semibold text-gray-900 dark:text-white mb-1">
                                ${dayName} ${formatTime(slot.start_time)} - ${formatTime(slot.end_time)}
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                ${booked}/${slot.max_capacity} booked
                            </div>
                            <div class="mt-2">
                                ${statusBadge}
                            </div>
                        </button>
                    `;
                });
                
                html += '</div>';
                slotSelect.innerHTML = html;
                
                // Add click handlers
                document.querySelectorAll('.slot-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        // Remove selected state from all buttons
                        document.querySelectorAll('.slot-btn').forEach(b => {
                            b.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
                        });
                        
                        // Add selected state to clicked button
                        this.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
                        
                        // Set hidden input value
                        slotIdInput.value = this.dataset.slotId;
                        submitBtn.disabled = false;
                    });
                });
                
                // Pre-select if editing
                if (slotIdInput.value) {
                    const selectedBtn = document.querySelector(`[data-slot-id=\"${slotIdInput.value}\"]`);
                    if (selectedBtn) {
                        selectedBtn.click();
                    }
                }
            })
            .catch(error => {
                console.error('Error loading slots:', error);
                slotLoading.classList.add('hidden');
                slotSelect.classList.remove('hidden');
                slotSelect.innerHTML = '<p class="text-red-600 dark:text-red-400">Error loading time slots. Please try again.</p>';
                submitBtn.disabled = true;
            });
    }
    
    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}:${minutes} ${ampm}`;
    }
});
</script>
