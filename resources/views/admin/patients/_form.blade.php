<!-- 1. Basic Information -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center gap-2">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
            1
        </div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
        <span class="ml-2 text-xs text-red-600 dark:text-red-400">* Required</span>
    </div>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-form.input
            name="first_name"
            label="First Name"
            :value="$patient->first_name ?? ''"
            required
        />

        <x-form.input
            name="last_name"
            label="Last Name"
            :value="$patient->last_name ?? ''"
            required
        />

        <x-form.input
            name="date_of_birth"
            label="Date of Birth"
            type="date"
            :value="isset($patient) ? $patient->date_of_birth->format('Y-m-d') : ''"
            :max="date('Y-m-d')"
            required
        />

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

        <x-form.input
            name="contact_number"
            label="Contact Number"
            type="tel"
            placeholder="+63 912 345 6789"
            :value="$patient->contact_number ?? ''"
        />

        <x-form.input
            name="email"
            label="Email Address"
            type="email"
            placeholder="patient@example.com"
            :value="$patient->email ?? ''"
        />

        <x-form.input
            name="parent_email"
            label="Parent/Guardian Email (for linking)"
            type="email"
            placeholder="parent@example.com"
            :value="$patient->parent_email ?? ''"
        />
        <p class="md:col-span-2 text-xs text-gray-500 dark:text-gray-400">This email will be used to verify parent when they try to link this child to their account via NFC tag or self-registration.</p>

        <x-form.input
            name="guardian_relationship"
            label="Guardian Relationship"
            type="select"
        >
            <option value="">Select Relationship</option>
            <option value="mother" {{ old('guardian_relationship', $patient->guardian_relationship ?? '') === 'mother' ? 'selected' : '' }}>Mother</option>
            <option value="father" {{ old('guardian_relationship', $patient->guardian_relationship ?? '') === 'father' ? 'selected' : '' }}>Father</option>
            <option value="legal_guardian" {{ old('guardian_relationship', $patient->guardian_relationship ?? '') === 'legal_guardian' ? 'selected' : '' }}>Legal Guardian</option>
            <option value="grandparent" {{ old('guardian_relationship', $patient->guardian_relationship ?? '') === 'grandparent' ? 'selected' : '' }}>Grandparent</option>
            <option value="other" {{ old('guardian_relationship', $patient->guardian_relationship ?? '') === 'other' ? 'selected' : '' }}>Other</option>
        </x-form.input>

        <div class="md:col-span-2">
            <label class="flex items-center gap-2">
                <input
                    type="checkbox"
                    name="consent_given"
                    value="1"
                    {{ old('consent_given', $patient->consent_given ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600"
                />
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Consent given for treatment and data processing</span>
            </label>
        </div>
    </div>
</div>

<!-- 2. Contact & Address -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center gap-2">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
            2
        </div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Contact & Address</h2>
        <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">Optional</span>
    </div>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-form.input
            name="address_line_1"
            label="Street Address"
            placeholder="House/Block/Lot No., Street"
            :value="$patient->address_line_1 ?? ''"
            class="md:col-span-2"
        />

        <x-form.input
            name="address_line_2"
            label="Building/Subdivision (Optional)"
            placeholder="Building name, Subdivision"
            :value="$patient->address_line_2 ?? ''"
            class="md:col-span-2"
        />

        <div>
            <label for="barangay" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Barangay
            </label>
            <input
                list="barangay-options"
                name="barangay"
                id="barangay"
                placeholder="Type or select barangay"
                value="{{ old('barangay', $patient->barangay ?? '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <datalist id="barangay-options">
                <option value="Poblacion">
                <option value="San Isidro">
                <option value="San Jose">
                <option value="Santa Cruz">
                <option value="Bagong Silang">
                <option value="Maligaya">
            </datalist>
        </div>

        <div>
            <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                City/Municipality
            </label>
            <input
                list="city-options"
                name="city"
                id="city"
                placeholder="Type or select city"
                value="{{ old('city', $patient->city ?? '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <datalist id="city-options">
                <option value="Manila">
                <option value="Quezon City">
                <option value="Makati">
                <option value="Pasig">
                <option value="Taguig">
                <option value="Mandaluyong">
                <option value="Caloocan">
                <option value="Pasay">
                <option value="Marikina">
                <option value="Parañaque">
                <option value="Las Piñas">
                <option value="Muntinlupa">
            </datalist>
        </div>

        <div>
            <label for="province" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Province
            </label>
            <input
                list="province-options"
                name="province"
                id="province"
                placeholder="Type or select province"
                value="{{ old('province', $patient->province ?? '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <datalist id="province-options">
                <option value="Metro Manila">
                <option value="Cavite">
                <option value="Laguna">
                <option value="Batangas">
                <option value="Rizal">
                <option value="Bulacan">
                <option value="Pampanga">
                <option value="Cebu">
                <option value="Davao del Sur">
            </datalist>
        </div>

        <x-form.input
            name="postal_code"
            label="Postal Code"
            :value="$patient->postal_code ?? ''"
        />

        <x-form.input
            name="country"
            label="Country"
            :value="$patient->country ?? 'Philippines'"
            class="md:col-span-2"
        />
    </div>
</div>

<!-- 3. Medical Information -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center gap-2">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
            3
        </div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Medical Information</h2>
        <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">Optional - Can be added later</span>
    </div>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-form.input
            name="height"
            label="Height (cm)"
            type="number"
            step="0.1"
            min="0"
            max="300"
            placeholder="e.g., 120.5"
            :value="$patient->height ?? ''"
        />

        <x-form.input
            name="weight"
            label="Weight (kg)"
            type="number"
            step="0.1"
            min="0"
            max="500"
            placeholder="e.g., 25.5"
            :value="$patient->weight ?? ''"
        />

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Known Allergies
            </label>
            <textarea
                name="allergies"
                rows="3"
                placeholder="List any known allergies (medications, food, environmental)"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('allergies', $patient->allergies ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Current Medications
            </label>
            <textarea
                name="current_medications"
                rows="2"
                placeholder="List current medications and dosages"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('current_medications', $patient->current_medications ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Past Illnesses
            </label>
            <textarea
                name="past_illnesses"
                rows="2"
                placeholder="e.g., Measles (2023), Chickenpox (2022), Asthma"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('past_illnesses', $patient->past_illnesses ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Hospitalizations / Surgeries
            </label>
            <textarea
                name="hospitalizations_surgeries"
                rows="2"
                placeholder="Include dates and reasons - e.g., Appendectomy (Jan 2024)"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('hospitalizations_surgeries', $patient->hospitalizations_surgeries ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Chronic Conditions
            </label>
            <textarea
                name="chronic_conditions"
                rows="2"
                placeholder="e.g., Asthma, Type 1 Diabetes, Congenital heart defect"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('chronic_conditions', $patient->chronic_conditions ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Family History
            </label>
            <textarea
                name="family_history"
                rows="2"
                placeholder="Family history - e.g., Mother: Hypertension, Father: Asthma"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >{{ old('family_history', $patient->family_history ?? '') }}</textarea>
        </div>
    </div>
</div>

<!-- 4. Birth Information (Collapsible) -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                4
            </div>
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Birth Information</h2>
            <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">Optional - For newborns/infants</span>
        </div>
        <button type="button" onclick="toggleBirthInfo()" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400">
            <span id="birthToggleText">Show Details</span>
        </button>
    </div>
    
    <div id="birthInfoSection" class="hidden space-y-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <x-form.input
                name="birth_weight"
                label="Birth Weight (kg)"
                type="number"
                step="0.01"
                min="0"
                max="10"
                placeholder="e.g., 3.2"
                :value="$patient->birth_weight ?? ''"
            />

            <x-form.input
                name="birth_length"
                label="Birth Length (cm)"
                type="number"
                step="0.1"
                min="0"
                max="100"
                placeholder="e.g., 50.5"
                :value="$patient->birth_length ?? ''"
            />

            <x-form.input
                name="birth_head_circumference"
                label="Head Circumference at Birth (cm)"
                type="number"
                step="0.1"
                min="0"
                max="100"
                placeholder="e.g., 34.5"
                :value="$patient->birth_head_circumference ?? ''"
            />

            <x-form.input
                name="birthplace_hospital"
                label="Hospital / Birthplace"
                placeholder="e.g., Manila Doctors Hospital"
                :value="$patient->birthplace_hospital ?? ''"
                class="md:col-span-2"
            />

            <x-form.input
                name="gestational_age_weeks"
                label="Gestational Age (weeks)"
                type="number"
                step="0.1"
                min="20"
                max="45"
                placeholder="e.g., 38"
                :value="$patient->gestational_age ?? ''"
            />

            <x-form.input
                name="delivery_type"
                label="Delivery Type"
                type="select"
            >
                <option value="">Select Type</option>
                <option value="normal" {{ old('delivery_type', $patient->delivery_type ?? '') === 'normal' ? 'selected' : '' }}>Normal/Vaginal</option>
                <option value="cesarean" {{ old('delivery_type', $patient->delivery_type ?? '') === 'cesarean' ? 'selected' : '' }}>Cesarean Section</option>
                <option value="assisted" {{ old('delivery_type', $patient->delivery_type ?? '') === 'assisted' ? 'selected' : '' }}>Assisted Delivery</option>
            </x-form.input>

            <x-form.input
                name="apgar_1min"
                label="APGAR Score (1 min)"
                type="number"
                min="0"
                max="10"
                :value="$patient->apgar_1min ?? ''"
            />

            <x-form.input
                name="apgar_5min"
                label="APGAR Score (5 min)"
                type="number"
                min="0"
                max="10"
                :value="$patient->apgar_5min ?? ''"
            />

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Birth Complications
                </label>
                <textarea
                    name="birth_complications"
                    rows="2"
                    placeholder="Any complications during birth or immediately after"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                >{{ old('birth_complications', $patient->birth_complications ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- 5. Parent/Guardian Linking -->
@if($availableParents && $availableParents->count() > 0)
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <div class="mb-4 flex items-center gap-2">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600 dark:bg-blue-900 dark:text-blue-300">
            5
        </div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Link Parent/Guardian Accounts</h2>
        <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">Optional</span>
    </div>

    <div class="mb-4">
        <input
            type="text"
            id="parent-search"
            placeholder="Search by name or email..."
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        />
    </div>

    <div class="max-h-64 space-y-2 overflow-y-auto">
        @foreach($availableParents as $parent)
            <label class="parent-item flex cursor-pointer items-center gap-3 rounded-lg border p-3 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
                   data-name="{{ strtolower($parent->name) }}"
                   data-email="{{ strtolower($parent->email ?? '') }}">
                <input
                    type="checkbox"
                    name="parent_user_ids[]"
                    value="{{ $parent->id }}"
                    {{ in_array($parent->id, old('parent_user_ids', isset($patient) && $patient->parentUsers ? $patient->parentUsers->pluck('id')->toArray() : [])) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600"
                />
                <div class="flex-1">
                    <p class="font-medium text-gray-900 dark:text-white">{{ $parent->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $parent->email ?? 'No email' }}</p>
                </div>
            </label>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
    function toggleBirthInfo() {
        const section = document.getElementById('birthInfoSection');
        const toggleText = document.getElementById('birthToggleText');
        
        if (section.classList.contains('hidden')) {
            section.classList.remove('hidden');
            toggleText.textContent = 'Hide Details';
        } else {
            section.classList.add('hidden');
            toggleText.textContent = 'Show Details';
        }
    }

    // Parent search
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
