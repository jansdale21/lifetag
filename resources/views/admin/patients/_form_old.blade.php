<!-- 1. Basic Information -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center gap-2">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
            1
        </div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
    </div>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- First Name -->
        <x-form.input
            name="first_name"
            label="First Name"
            :value="$patient->first_name ?? ''"
            required
        />

        <!-- Last Name -->
        <x-form.input
            name="last_name"
            label="Last Name"
            :value="$patient->last_name ?? ''"
            required
        />

        <!-- Date of Birth -->
        <x-form.input
            name="date_of_birth"
            label="Date of Birth"
            type="date"
            :value="isset($patient) ? $patient->date_of_birth->format('Y-m-d') : ''"
            :max="date('Y-m-d', strtotime('-1 day'))"
            required
        />

        <!-- Gender -->
        <x-form.input
            name="gender"
            label="Gender"
            type="select"
            required
        >
            <option value="">Select Gender</option>
            <option value="male" {{ old('gender', $patient->gender ?? '') === 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old('gender', $patient->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
            <option value="other" {{ old('gender', $patient->gender ?? '') === 'other' ? 'selected' : '' }}>Other</option>
        </x-form.input>

        <!-- Blood Type -->
        <x-form.input
            name="blood_type"
            label="Blood Type"
            type="select"
        >
            <option value="">Select Blood Type</option>
            <option value="A+" {{ old('blood_type', $patient->blood_type ?? '') === 'A+' ? 'selected' : '' }}>A+</option>
            <option value="A-" {{ old('blood_type', $patient->blood_type ?? '') === 'A-' ? 'selected' : '' }}>A-</option>
            <option value="B+" {{ old('blood_type', $patient->blood_type ?? '') === 'B+' ? 'selected' : '' }}>B+</option>
            <option value="B-" {{ old('blood_type', $patient->blood_type ?? '') === 'B-' ? 'selected' : '' }}>B-</option>
            <option value="AB+" {{ old('blood_type', $patient->blood_type ?? '') === 'AB+' ? 'selected' : '' }}>AB+</option>
            <option value="AB-" {{ old('blood_type', $patient->blood_type ?? '') === 'AB-' ? 'selected' : '' }}>AB-</option>
            <option value="O+" {{ old('blood_type', $patient->blood_type ?? '') === 'O+' ? 'selected' : '' }}>O+</option>
            <option value="O-" {{ old('blood_type', $patient->blood_type ?? '') === 'O-' ? 'selected' : '' }}>O-</option>
        </x-form.input>

        <!-- Contact Number -->
        <x-form.input
            name="contact_number"
            label="Contact Number"
            type="tel"
            :value="$patient->contact_number ?? ''"
        />

        <!-- Email -->
        <x-form.input
            name="email"
            label="Email"
            type="email"
            :value="$patient->email ?? ''"
        />

        <!-- Height -->
        <x-form.input
            name="height"
            label="Height (cm)"
            type="number"
            step="0.01"
            min="0"
            max="300"
            :value="$patient->height ?? ''"
        />

        <!-- Weight -->
        <x-form.input
            name="weight"
            label="Weight (kg)"
            type="number"
            step="0.01"
            min="0"
            max="500"
            :value="$patient->weight ?? ''"
        />
        </div>
    </div>

    <!-- Tab: Medical History -->
    <div class="tab-content hidden" id="tab-medical">
        <div class="space-y-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Record comprehensive medical history following EMR standards</p>
            
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- Address Line 1 -->
        <x-form.input
            name="address_line_1"
            label="Address Line 1"
            placeholder="House/Block/Lot No., Street"
            :value="$patient->address_line_1 ?? ''"
            class="md:col-span-2"
        />

        <!-- Address Line 2 -->
        <x-form.input
            name="address_line_2"
            label="Address Line 2 (Optional)"
            placeholder="Building, Subdivision"
            :value="$patient->address_line_2 ?? ''"
            class="md:col-span-2"
        />

        <!-- Barangay -->
        <x-form.input
            name="barangay"
            label="Barangay"
            :value="$patient->barangay ?? ''"
        />

        <!-- City -->
        <x-form.input
            name="city"
            label="City/Municipality"
            :value="$patient->city ?? ''"
        />

        <!-- Province -->
        <x-form.input
            name="province"
            label="Province"
            :value="$patient->province ?? ''"
        />

        <!-- Postal Code -->
        <x-form.input
            name="postal_code"
            label="Postal Code"
            :value="$patient->postal_code ?? ''"
        />

        <!-- Country -->
        <x-form.input
            name="country"
            label="Country"
            :value="$patient->country ?? 'Philippines'"
            class="md:col-span-2"
        />
    </div>
</div>

<!-- Medical Information -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Medical Information</h2>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- Allergies -->
        <x-form.input
            name="allergies"
            label="Allergies"
            type="textarea"
            rows="3"
            placeholder="Drug, food, environmental allergies"
            :value="$patient->allergies ?? ''"
            class="md:col-span-2"
        />

        <!-- Past Illnesses -->
        <x-form.input
            name="past_illnesses"
            label="Past Illnesses"
            type="textarea"
            rows="2"
            placeholder="Measles, chickenpox, asthma, etc."
            :value="$patient->past_illnesses ?? ''"
        />

        <!-- Hospitalizations/Surgeries -->
        <x-form.input
            name="hospitalizations_surgeries"
            label="Hospitalizations/Surgeries"
            type="textarea"
            rows="2"
            placeholder="With date and reason"
            :value="$patient->hospitalizations_surgeries ?? ''"
        />

        <!-- Chronic Conditions -->
        <x-form.input
            name="chronic_conditions"
            label="Chronic Conditions"
            type="textarea"
            rows="2"
            placeholder="Asthma, diabetes, congenital issues"
            :value="$patient->chronic_conditions ?? ''"
        />

        <!-- Family History -->
        <x-form.input
            name="family_history"
            label="Family History"
            type="textarea"
            rows="2"
            placeholder="Hypertension, asthma, genetic disorders"
            :value="$patient->family_history ?? ''"
        />

        <!-- Current Medications -->
        <x-form.input
            name="current_medications"
            label="Current Medications"
            type="textarea"
            rows="2"
            placeholder="Ongoing or recent prescriptions"
            :value="$patient->current_medications ?? ''"
            class="md:col-span-2"
        />

        <!-- General Medical Notes -->
        <x-form.input
            name="medical_notes"
            label="General Medical Notes"
            type="textarea"
            rows="3"
            placeholder="Additional medical information"
            :value="$patient->medical_notes ?? ''"
            class="md:col-span-2"
        />
    </div>
</div>

<!-- Birth & Neonatal Information -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Birth & Neonatal Information</h2>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- Birth Weight -->
        <x-form.input
            name="birth_weight"
            label="Birth Weight (kg)"
            type="number"
            step="0.01"
            min="0"
            max="10"
            placeholder="3.5"
            :value="$patient->birth_weight ?? ''"
        />

        <!-- Birth Length -->
        <x-form.input
            name="birth_length"
            label="Birth Length (cm)"
            type="number"
            step="0.1"
            min="0"
            max="100"
            placeholder="50"
            :value="$patient->birth_length ?? ''"
        />

        <!-- Birth Head Circumference -->
        <x-form.input
            name="birth_head_circumference"
            label="Head Circumference (cm)"
            type="number"
            step="0.1"
            min="0"
            max="50"
            placeholder="35"
            :value="$patient->birth_head_circumference ?? ''"
        />

        <!-- Gestational Age -->
        <x-form.input
            name="gestational_age_weeks"
            label="Gestational Age (weeks)"
            type="number"
            min="20"
            max="45"
            placeholder="40"
            :value="$patient->gestational_age_weeks ?? ''"
        />

        <!-- Delivery Type -->
        <x-form.input
            name="delivery_type"
            label="Delivery Type"
            type="select"
        >
            <option value="">Select Type</option>
            <option value="normal" {{ old('delivery_type', $patient->delivery_type ?? '') === 'normal' ? 'selected' : '' }}>Normal/Vaginal</option>
            <option value="cesarean" {{ old('delivery_type', $patient->delivery_type ?? '') === 'cesarean' ? 'selected' : '' }}>Cesarean</option>
            <option value="assisted" {{ old('delivery_type', $patient->delivery_type ?? '') === 'assisted' ? 'selected' : '' }}>Assisted</option>
        </x-form.input>

        <!-- Feeding Type at Birth -->
        <x-form.input
            name="feeding_type_at_birth"
            label="Feeding Type at Birth"
            type="select"
        >
            <option value="">Select Type</option>
            <option value="breastfed" {{ old('feeding_type_at_birth', $patient->feeding_type_at_birth ?? '') === 'breastfed' ? 'selected' : '' }}>Breastfed</option>
            <option value="formula" {{ old('feeding_type_at_birth', $patient->feeding_type_at_birth ?? '') === 'formula' ? 'selected' : '' }}>Formula</option>
            <option value="mixed" {{ old('feeding_type_at_birth', $patient->feeding_type_at_birth ?? '') === 'mixed' ? 'selected' : '' }}>Mixed</option>
        </x-form.input>

        <!-- APGAR Score 1 min -->
        <x-form.input
            name="apgar_score_1min"
            label="APGAR Score (1 min)"
            type="number"
            step="0.1"
            min="0"
            max="10"
            placeholder="9"
            :value="$patient->apgar_score_1min ?? ''"
        />

        <!-- APGAR Score 5 min -->
        <x-form.input
            name="apgar_score_5min"
            label="APGAR Score (5 min)"
            type="number"
            step="0.1"
            min="0"
            max="10"
            placeholder="10"
            :value="$patient->apgar_score_5min ?? ''"
        />

        <!-- Birthplace Hospital -->
        <x-form.input
            name="birthplace_hospital"
            label="Birthplace/Hospital"
            placeholder="Hospital name"
            :value="$patient->birthplace_hospital ?? ''"
        />

        <!-- Complications at Birth -->
        <x-form.input
            name="complications_at_birth"
            label="Complications at Birth"
            type="textarea"
            rows="2"
            placeholder="Any complications or issues"
            :value="$patient->complications_at_birth ?? ''"
            class="md:col-span-2 lg:col-span-3"
        />

        <!-- Newborn Screening Results -->
        <x-form.input
            name="newborn_screening_results"
            label="Newborn Screening Results"
            type="textarea"
            rows="2"
            placeholder="Results or notes from newborn screening"
            :value="$patient->newborn_screening_results ?? ''"
            class="md:col-span-2 lg:col-span-3"
        />
        </div>
    </div>

<!-- Tab: Address & Contact -->
<div class="tab-content hidden" id="tab-address">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Parent Information</h2>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- Mother's Name -->
        <x-form.input
            name="mother_name"
            label="Mother's Name"
            :value="$patient->mother_name ?? ''"
        />

        <!-- Mother's Contact Number -->
        <x-form.input
            name="mother_contact_number"
            label="Mother's Contact Number"
            type="tel"
            :value="$patient->mother_contact_number ?? ''"
        />

        <!-- Father's Name -->
        <x-form.input
            name="father_name"
            label="Father's Name"
            :value="$patient->father_name ?? ''"
        />

        <!-- Father's Contact Number -->
        <x-form.input
            name="father_contact_number"
            label="Father's Contact Number"
            type="tel"
            :value="$patient->father_contact_number ?? ''"
        />
        </div>
    </div>

    <!-- Link to Parent Accounts -->
    <div class="mt-6">
        <h3 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Link to Parent Accounts (Optional)</h3>
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            Select parent accounts to link this patient to. Verification will be automatically approved.
        </p>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Select Parents
        </label>
        
        <!-- Search Box -->
        <div class="mt-2">
            <input
                type="text"
                id="parent-search"
                placeholder="Search by name or email..."
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
            >
        </div>

        <!-- Parent List -->
        <div class="mt-2 max-h-48 space-y-2 overflow-y-auto rounded-lg border border-gray-300 p-3 dark:border-gray-600" id="parent-list">
            @forelse($parents as $parent)
                <label class="flex items-center gap-2 parent-item" data-name="{{ strtolower($parent->name) }}" data-email="{{ strtolower($parent->email) }}">
                    <input
                        type="checkbox"
                        name="parent_user_ids[]"
                        value="{{ $parent->id }}"
                        {{ in_array($parent->id, old('parent_user_ids', isset($patient) ? $patient->parents->pluck('id')->toArray() : [])) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                    >
                    <span class="text-sm text-gray-900 dark:text-white">{{ $parent->name }}</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">({{ $parent->email }})</span>
                </label>
            @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">No parent accounts available</p>
            @endforelse
        </div>
        @error('parent_user_ids')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Form Actions -->
<div class="mt-6 flex items-center justify-end gap-4">
    <x-button 
        variant="secondary" 
        :href="isset($patient) ? route('admin.patients.show', $patient) : route('admin.patients.index')"
        type="button"
    >
        Cancel
    </x-button>
    
    <x-button variant="primary" type="submit">
        {{ isset($patient) ? 'Update Patient' : 'Create Patient' }}
    </x-button>
</div>

@push('scripts')
<script>
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.dataset.tab;
            
            // Remove active class from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-blue-600', 'text-blue-600', 'dark:border-blue-400', 'dark:text-blue-400');
                btn.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
            });
            
            // Add active class to clicked button
            button.classList.add('active', 'border-blue-600', 'text-blue-600', 'dark:border-blue-400', 'dark:text-blue-400');
            button.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.style.display = 'none';
            });
            
            // Show target tab content
            const targetContent = document.getElementById(`tab-${targetTab}`);
            if (targetContent) {
                targetContent.style.display = 'block';
            }
        });
    });
    
    // Initialize: show only first tab
    tabContents.forEach((content, index) => {
        content.style.display = index === 0 ? 'block' : 'none';
    });

    // Parent search functionality
    const parentSearchInput = document.getElementById('parent-search');
    if (parentSearchInput) {
        parentSearchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const parentItems = document.querySelectorAll('.parent-item');
            
            parentItems.forEach(item => {
                const name = item.dataset.name;
                const email = item.dataset.email;
                
                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
</script>
@endpush
