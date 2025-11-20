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

    <!-- Appointment Date & Time -->
    <div>
        <x-form.input
            name="appointment_date"
            label="Appointment Date & Time"
            type="datetime-local"
            required
            :value="old('appointment_date', isset($appointment) ? $appointment->appointment_date->format('Y-m-d\TH:i') : '')"
        />
    </div>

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
                <option value="approved" {{ old('status', $appointment->status) === 'approved' ? 'selected' : '' }}>Approved</option>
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
