<div class="space-y-6">
    <!-- Tag UID -->
    <div>
        <x-form.input
            name="tag_uid"
            label="Tag UID"
            placeholder="Leave empty to auto-generate (e.g., NFC-XXXXXXXXXXXX)"
            :value="old('tag_uid', $nfcTag->tag_uid ?? '')"
            :readonly="isset($nfcTag) && $nfcTag->exists"
        />
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            @if(isset($nfcTag) && $nfcTag->exists)
                This UID comes from the physical tag and cannot be changed
            @else
                Leave empty to automatically generate a unique tag UID
            @endif
        </p>
    </div>

    <!-- Patient Assignment with Search -->
    <div>
        <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Assign to Patient (Optional)
        </label>
        <div class="mt-1">
            <input
                type="text"
                id="patient_search"
                placeholder="Search patients by name, email, or contact..."
                class="mb-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <select
                name="patient_id"
                id="patient_id"
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                size="8"
            >
                <option value="">Unassigned</option>
                @foreach($patients as $patient)
                    <option 
                        value="{{ $patient->id }}" 
                        data-search="{{ strtolower($patient->first_name . ' ' . $patient->last_name . ' ' . $patient->email . ' ' . ($patient->contact_number ?? '')) }}"
                        {{ old('patient_id', $selectedPatientId ?? $nfcTag->patient_id ?? '') == $patient->id ? 'selected' : '' }}
                    >
                        {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->format('M d, Y') }}
                    </option>
                @endforeach
            </select>
        </div>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Search and select a patient to assign this tag to them
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('patient_search');
            const patientSelect = document.getElementById('patient_id');
            const options = Array.from(patientSelect.options);

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                options.forEach(option => {
                    if (option.value === '') {
                        option.style.display = '';
                        return;
                    }
                    
                    const searchData = option.getAttribute('data-search') || '';
                    option.style.display = searchData.includes(searchTerm) ? '' : 'none';
                });
            });
        });
    </script>

    <!-- Active Status -->
    <div>
        <label class="flex items-center gap-2">
            <input 
                type="checkbox" 
                name="is_active" 
                value="1" 
                {{ old('is_active', $nfcTag->is_active ?? true) ? 'checked' : '' }}
                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
            />
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
        </label>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Inactive tags cannot be scanned or used
        </p>
    </div>
</div>
