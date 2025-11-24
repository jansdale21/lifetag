<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <!-- Patient Selection -->
    <div>
        <x-form.input
            name="patient_id"
            label="Patient"
            type="select"
            required
        >
            <option value="">Select Patient</option>
            @foreach($patients as $patient)
                <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id ?? '') == $patient->id ? 'selected' : '' }}>
                    {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->format('M d, Y') }}
                </option>
            @endforeach
        </x-form.input>
    </div>

    <!-- Parent Selection (Optional) -->
    <div>
        <x-form.input
            name="parent_user_id"
            label="Parent/Guardian (Optional)"
            type="select"
        >
            <option value="">Select Parent (Optional)</option>
            @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_user_id', $appointment->parent_user_id ?? '') == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name }} - {{ $parent->email }}
                </option>
            @endforeach
        </x-form.input>
    </div>

    <!-- Appointment Date -->
    <div>
        <x-form.input
            name="appointment_date"
            label="Appointment Date"
            type="date"
            required
            :value="old('appointment_date', isset($appointment) ? $appointment->appointment_date->format('Y-m-d') : '')"
            min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
        />
    </div>

    <!-- Appointment Time Slot -->
    <div>
        <x-form.input
            name="appointment_slot_id"
            label="Time Slot"
            type="select"
            required
        >
            <option value="">Select a date first</option>
        </x-form.input>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.querySelector('input[name="appointment_date"]');
    const slotSelect = document.getElementById('appointment_slot_id');
    const oldSlotId = '{{ old('appointment_slot_id', $appointment->appointment_slot_id ?? '') }}';
    
    function loadSlotsForDate() {
        if (!dateInput.value) {
            slotSelect.innerHTML = '<option value="">Select a date first</option>';
            return;
        }
        
        // Get day of week from selected date
        const selectedDate = new Date(dateInput.value + 'T00:00:00');
        const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        const selectedDay = dayNames[selectedDate.getDay()];
        
        // Show loading
        slotSelect.innerHTML = '<option value="">Loading slots...</option>';
        
        // Fetch fresh slots from API with cache busting
        fetch('/api/appointment-slots?_=' + Date.now())
            .then(response => response.json())
            .then(slots => {
                // Filter by selected day and active status
                const daySlots = slots.filter(slot => 
                    slot.day_of_week.toLowerCase() === selectedDay && slot.is_active
                );
                
                if (daySlots.length === 0) {
                    slotSelect.innerHTML = `<option value="">No time slots available for ${selectedDay.charAt(0).toUpperCase() + selectedDay.slice(1)}</option>`;
                    return;
                }
                
                // Build options
                let html = '<option value="">Select a time slot</option>';
                daySlots.forEach(slot => {
                    const startTime = formatTime(slot.start_time);
                    const endTime = formatTime(slot.end_time);
                    const selected = oldSlotId == slot.id ? 'selected' : '';
                    html += `<option value="${slot.id}" ${selected}>${startTime} - ${endTime}</option>`;
                });
                
                slotSelect.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading slots:', error);
                slotSelect.innerHTML = '<option value="">Error loading slots. Please try again.</option>';
            });
    }
    
    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}:${minutes} ${ampm}`;
    }
    
    // Load slots when date changes
    if (dateInput) {
        dateInput.addEventListener('change', loadSlotsForDate);
        
        // Initial load if date already set
        if (dateInput.value) {
            loadSlotsForDate();
        }
    }
});
</script>

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <!-- Status (Only show for edit) -->
    @isset($appointment)
        <div>
            <x-form.input
                name="status"
                label="Status"
                type="select"
                required
            >
                <option value="pending" {{ old('status', $appointment->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ old('status', $appointment->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="checked_in" {{ old('status', $appointment->status) === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                <option value="in_consultation" {{ old('status', $appointment->status) === 'in_consultation' ? 'selected' : '' }}>In Consultation</option>
                <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </x-form.input>
        </div>
    @endisset
</div>

<!-- Reason for Appointment -->
<div>
    <x-form.input
        name="reason"
        label="Reason for Appointment"
        type="textarea"
        rows="3"
        required
        placeholder="Describe the reason for this appointment..."
        :value="old('reason', $appointment->reason ?? '')"
    />
</div>

<!-- Notes -->
<div>
    <x-form.input
        name="notes"
        label="Additional Notes (Optional)"
        type="textarea"
        rows="4"
        placeholder="Any additional information or special instructions..."
        :value="old('notes', $appointment->notes ?? '')"
    />
</div>

<!-- Cancellation Reason (Only show if cancelled) -->
@isset($appointment)
    @if($appointment->status === 'cancelled' || old('status') === 'cancelled')
        <div id="cancellation_reason_field">
            <x-form.input
                name="cancellation_reason"
                label="Cancellation Reason"
                type="textarea"
                rows="3"
                placeholder="Please provide a reason for cancellation..."
                :value="old('cancellation_reason', $appointment->cancellation_reason ?? '')"
            />
        </div>
    @endif
@endisset

@isset($appointment)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusField = document.querySelector('select[name="status"]');
    const cancellationField = document.getElementById('cancellation_reason_field');
    
    if (statusField && cancellationField) {
        statusField.addEventListener('change', function() {
            if (this.value === 'cancelled') {
                cancellationField.classList.remove('hidden');
            } else {
                cancellationField.classList.add('hidden');
            }
        });
    }
});
</script>
@endisset
