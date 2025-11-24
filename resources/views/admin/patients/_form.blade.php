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

    <!-- Currently Linked Parents -->
    @if(isset($patient) && $patient->parents->isNotEmpty())
    <div class="mb-4">
        <h3 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Currently Linked</h3>
        <div class="space-y-2">
            @foreach($patient->parents as $parent)
            <div id="parent-{{ $parent->id }}" class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-700">
                <div class="flex-1">
                    <p class="font-medium text-gray-900 dark:text-white">{{ $parent->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $parent->email ?? 'No email' }}</p>
                    @if($parent->pivot->verification_status === 'verified')
                    <span class="mt-1 inline-block rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-300">
                        ✓ Verified
                    </span>
                    @else
                    <span class="mt-1 inline-block rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                        Pending
                    </span>
                    @endif
                </div>
                <input type="hidden" name="parent_user_ids[]" value="{{ $parent->id }}">
                <button type="button" 
                        onclick="removeParent(this, {{ $parent->id }})"
                        class="ml-3 rounded-lg bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50">
                    Remove
                </button>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Add New Parent -->
    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Add Parent/Guardian
        </label>
        <div class="flex gap-2">
            <div class="relative flex-1">
                <input
                    type="text"
                    id="parent-search"
                    placeholder="Type to search by name or email..."
                    autocomplete="off"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
                <div id="parent-dropdown" class="absolute z-10 mt-1 hidden w-full rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="max-h-64 overflow-y-auto p-2">
                        @foreach($availableParents as $parent)
                        <div class="parent-option cursor-pointer rounded p-2 hover:bg-gray-100 dark:hover:bg-gray-700"
                             data-id="{{ $parent->id }}"
                             data-name="{{ strtolower($parent->name) }}"
                             data-email="{{ strtolower($parent->email ?? '') }}"
                             onclick="selectParent({{ $parent->id }}, '{{ addslashes($parent->name) }}', '{{ addslashes($parent->email ?? 'No email') }}')"
                             style="display: none;">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $parent->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $parent->email ?? 'No email' }}</p>
                        </div>
                        @endforeach
                        <p id="no-results" class="p-2 text-center text-sm text-gray-500 dark:text-gray-400" style="display: none;">
                            No parents found
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Search and select a parent account to link. They will receive appointment reminders and prescription emails.
        </p>
    </div>

    <!-- Hidden container for newly added parents during creation -->
    <div id="new-parents-container" class="mt-4 space-y-2 hidden">
        <h3 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">To Be Linked</h3>
        <div id="new-parents-list"></div>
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

    // Parent search dropdown
    const parentSearchInput = document.getElementById('parent-search');
    const parentDropdown = document.getElementById('parent-dropdown');
    const parentOptions = document.querySelectorAll('.parent-option');
    const noResults = document.getElementById('no-results');
    const linkedParentIds = new Set();

    // Track already linked parents
    @if(isset($patient))
        @foreach($patient->parents as $parent)
            linkedParentIds.add({{ $parent->id }});
        @endforeach
    @endif

    if (parentSearchInput) {
        // Show dropdown on focus
        parentSearchInput.addEventListener('focus', function() {
            parentDropdown.classList.remove('hidden');
            filterParents(this.value);
        });

        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!parentSearchInput.contains(e.target) && !parentDropdown.contains(e.target)) {
                parentDropdown.classList.add('hidden');
            }
        });

        // Filter as user types
        parentSearchInput.addEventListener('input', function(e) {
            filterParents(e.target.value);
        });
    }

    function filterParents(searchTerm) {
        searchTerm = searchTerm.toLowerCase();
        let visibleCount = 0;

        parentOptions.forEach(option => {
            const parentId = parseInt(option.dataset.id);
            const name = option.dataset.name;
            const email = option.dataset.email;

            // Hide if already linked or doesn't match search
            if (linkedParentIds.has(parentId)) {
                option.style.display = 'none';
            } else if (!searchTerm || name.includes(searchTerm) || email.includes(searchTerm)) {
                option.style.display = 'block';
                visibleCount++;
            } else {
                option.style.display = 'none';
            }
        });

        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function selectParent(id, name, email) {
        // Add to linked set
        linkedParentIds.add(id);

        // Add hidden input
        const container = document.getElementById('new-parents-container');
        const list = document.getElementById('new-parents-list');
        
        const parentDiv = document.createElement('div');
        parentDiv.className = 'flex items-center justify-between rounded-lg border border-gray-200 bg-blue-50 p-3 dark:border-gray-700 dark:bg-blue-900/20';
        parentDiv.id = `parent-${id}`;
        parentDiv.innerHTML = `
            <div class="flex-1">
                <p class="font-medium text-gray-900 dark:text-white">${name}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">${email}</p>
            </div>
            <input type="hidden" name="parent_user_ids[]" value="${id}">
            <button type="button" 
                    onclick="removeParent(this, ${id})"
                    class="ml-3 rounded-lg bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50">
                Remove
            </button>
        `;
        
        list.appendChild(parentDiv);
        container.classList.remove('hidden');

        // Clear search and hide dropdown
        parentSearchInput.value = '';
        parentDropdown.classList.add('hidden');
        filterParents('');
    }

    function removeParent(button, parentId) {
        console.log('Removing parent ID:', parentId);
        linkedParentIds.delete(parentId);
        const parentDiv = document.getElementById(`parent-${parentId}`);
        console.log('Found div:', parentDiv);
        if (parentDiv) {
            parentDiv.remove();
            console.log('Div removed');
            
            // Check remaining parent IDs in form
            setTimeout(() => {
                const remainingIds = Array.from(document.querySelectorAll('input[name="parent_user_ids[]"]')).map(i => i.value);
                console.log('Remaining parent IDs in form:', remainingIds);
            }, 100);
        }

        // Hide container if empty
        const list = document.getElementById('new-parents-list');
        const container = document.getElementById('new-parents-container');
        if (list && list.children.length === 0) {
            container.classList.add('hidden');
        }

        // Update dropdown visibility
        if (parentSearchInput) {
            filterParents(parentSearchInput.value);
        }
    }

    // Debug: Log form data on submit
    @if(isset($patient))
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const formData = new FormData(this);
        const parentIds = formData.getAll('parent_user_ids[]');
        console.log('Submitting parent IDs:', parentIds);
    });
    @endif
</script>
@endpush
