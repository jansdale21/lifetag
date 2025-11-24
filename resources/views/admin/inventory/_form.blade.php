<!-- Essential Information Only -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <!-- Type -->
        <x-form.input
            name="type"
            label="Type"
            type="select"
            :value="old('type', $inventoryItem->type ?? '')"
            required
        >
            <option value="">Select Type</option>
            <option value="medicine" {{ old('type', $inventoryItem->type ?? '') === 'medicine' ? 'selected' : '' }}>Medicine</option>
            <option value="vitamin" {{ old('type', $inventoryItem->type ?? '') === 'vitamin' ? 'selected' : '' }}>Vitamin</option>
            <option value="vaccine" {{ old('type', $inventoryItem->type ?? '') === 'vaccine' ? 'selected' : '' }}>Vaccine</option>
        </x-form.input>

        <!-- Category -->
        <x-form.input
            name="category"
            label="Category"
            type="select"
            :value="old('category', $inventoryItem->category ?? '')"
        >
            <option value="">Select Category</option>
            <option value="Antibiotic" {{ old('category', $inventoryItem->category ?? '') === 'Antibiotic' ? 'selected' : '' }}>Antibiotic</option>
            <option value="Antipyretic" {{ old('category', $inventoryItem->category ?? '') === 'Antipyretic' ? 'selected' : '' }}>Antipyretic</option>
            <option value="Analgesic" {{ old('category', $inventoryItem->category ?? '') === 'Analgesic' ? 'selected' : '' }}>Analgesic</option>
            <option value="Anti-inflammatory" {{ old('category', $inventoryItem->category ?? '') === 'Anti-inflammatory' ? 'selected' : '' }}>Anti-inflammatory</option>
            <option value="Antihistamine" {{ old('category', $inventoryItem->category ?? '') === 'Antihistamine' ? 'selected' : '' }}>Antihistamine</option>
            <option value="Cough & Cold" {{ old('category', $inventoryItem->category ?? '') === 'Cough & Cold' ? 'selected' : '' }}>Cough & Cold</option>
            <option value="Vitamins & Supplements" {{ old('category', $inventoryItem->category ?? '') === 'Vitamins & Supplements' ? 'selected' : '' }}>Vitamins & Supplements</option>
            <option value="Gastrointestinal" {{ old('category', $inventoryItem->category ?? '') === 'Gastrointestinal' ? 'selected' : '' }}>Gastrointestinal</option>
            <option value="Topical" {{ old('category', $inventoryItem->category ?? '') === 'Topical' ? 'selected' : '' }}>Topical</option>
            <option value="Vaccine" {{ old('category', $inventoryItem->category ?? '') === 'Vaccine' ? 'selected' : '' }}>Vaccine</option>
            <option value="Eye/Ear Drops" {{ old('category', $inventoryItem->category ?? '') === 'Eye/Ear Drops' ? 'selected' : '' }}>Eye/Ear Drops</option>
        </x-form.input>

        <!-- Name -->
        <x-form.input
            name="name"
            label="Item Name"
            placeholder="e.g., Paracetamol 250mg/5ml Syrup"
            :value="old('name', $inventoryItem->name ?? '')"
            required
        />

        <!-- Dosage Form -->
        <x-form.input
            name="dosage_form"
            label="Dosage Form"
            type="select"
            :value="old('dosage_form', $inventoryItem->dosage_form ?? '')"
        >
            <option value="">Select Dosage Form</option>
            <option value="Tablet" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Tablet' ? 'selected' : '' }}>Tablet</option>
            <option value="Capsule" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Capsule' ? 'selected' : '' }}>Capsule</option>
            <option value="Syrup" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Syrup' ? 'selected' : '' }}>Syrup</option>
            <option value="Suspension" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Suspension' ? 'selected' : '' }}>Suspension</option>
            <option value="Drops" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Drops' ? 'selected' : '' }}>Drops</option>
            <option value="Injection" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Injection' ? 'selected' : '' }}>Injection</option>
            <option value="Vial" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Vial' ? 'selected' : '' }}>Vial</option>
            <option value="Cream" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Cream' ? 'selected' : '' }}>Cream</option>
            <option value="Ointment" {{ old('dosage_form', $inventoryItem->dosage_form ?? '') === 'Ointment' ? 'selected' : '' }}>Ointment</option>
        </x-form.input>

        <!-- Unit -->
        <x-form.input
            name="unit"
            label="Unit"
            type="select"
            :value="old('unit', $inventoryItem->unit ?? 'tablet')"
            required
        >
            <option value="tablet" {{ old('unit', $inventoryItem->unit ?? 'tablet') === 'tablet' ? 'selected' : '' }}>Tablet</option>
            <option value="capsule" {{ old('unit', $inventoryItem->unit ?? '') === 'capsule' ? 'selected' : '' }}>Capsule</option>
            <option value="vial" {{ old('unit', $inventoryItem->unit ?? '') === 'vial' ? 'selected' : '' }}>Vial</option>
            <option value="bottle" {{ old('unit', $inventoryItem->unit ?? '') === 'bottle' ? 'selected' : '' }}>Bottle</option>
            <option value="tube" {{ old('unit', $inventoryItem->unit ?? '') === 'tube' ? 'selected' : '' }}>Tube</option>
            <option value="box" {{ old('unit', $inventoryItem->unit ?? '') === 'box' ? 'selected' : '' }}>Box</option>
            <option value="piece" {{ old('unit', $inventoryItem->unit ?? '') === 'piece' ? 'selected' : '' }}>Piece</option>
            <option value="ml" {{ old('unit', $inventoryItem->unit ?? '') === 'ml' ? 'selected' : '' }}>ml</option>
            <option value="dose" {{ old('unit', $inventoryItem->unit ?? '') === 'dose' ? 'selected' : '' }}>Dose</option>
        </x-form.input>

        <!-- Initial/Current Stock -->
        <x-form.input
            name="quantity_in_stock"
            label="{{ isset($inventoryItem) ? 'Current Stock' : 'Initial Stock' }}"
            type="number"
            min="0"
            :value="old('quantity_in_stock', $inventoryItem->quantity_in_stock ?? 0)"
            :required="!isset($inventoryItem)"
            :readonly="isset($inventoryItem)"
        />

        <!-- Minimum Stock Level -->
        <x-form.input
            name="minimum_stock_level"
            label="Min. Stock Alert"
            type="number"
            min="0"
            :value="old('minimum_stock_level', $inventoryItem->minimum_stock_level ?? 10)"
            required
        />

        <!-- Brand -->
        <x-form.input
            name="brand"
            label="Brand / Manufacturer"
            type="select"
            :value="old('brand', $inventoryItem->brand ?? '')"
        >
            <option value="">Select Brand</option>
            <option value="Unilab" {{ old('brand', $inventoryItem->brand ?? '') === 'Unilab' ? 'selected' : '' }}>Unilab</option>
            <option value="Pfizer" {{ old('brand', $inventoryItem->brand ?? '') === 'Pfizer' ? 'selected' : '' }}>Pfizer</option>
            <option value="GSK" {{ old('brand', $inventoryItem->brand ?? '') === 'GSK' ? 'selected' : '' }}>GSK</option>
            <option value="Sanofi" {{ old('brand', $inventoryItem->brand ?? '') === 'Sanofi' ? 'selected' : '' }}>Sanofi</option>
            <option value="Novartis" {{ old('brand', $inventoryItem->brand ?? '') === 'Novartis' ? 'selected' : '' }}>Novartis</option>
            <option value="AstraZeneca" {{ old('brand', $inventoryItem->brand ?? '') === 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
            <option value="MSD" {{ old('brand', $inventoryItem->brand ?? '') === 'MSD' ? 'selected' : '' }}>MSD</option>
            <option value="Roche" {{ old('brand', $inventoryItem->brand ?? '') === 'Roche' ? 'selected' : '' }}>Roche</option>
        </x-form.input>

        <!-- Batch Number -->
        <x-form.input
            name="batch_number"
            label="Batch Number"
            placeholder="Batch/Lot Number"
            :value="old('batch_number', $inventoryItem->batch_number ?? '')"
        />

        <!-- Expiry Date -->
        <x-form.input
            name="expiry_date"
            label="Expiry Date"
            type="date"
            :value="old('expiry_date', isset($inventoryItem->expiry_date) ? $inventoryItem->expiry_date->format('Y-m-d') : '')"
        />
    </div>
</div>

<!-- Optional Details (Collapsed by Default) -->
<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <button type="button" onclick="toggleOptional()" class="flex w-full items-center justify-between text-left">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Optional Details</h2>
        <span id="optionalToggle" class="text-sm text-blue-600 dark:text-blue-400">+ Show</span>
    </button>
    
    <div id="optionalSection" class="mt-4 hidden space-y-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Generic Name -->
            <x-form.input
                name="generic_name"
                label="Generic Name"
                placeholder="Scientific name"
                :value="old('generic_name', $inventoryItem->generic_name ?? '')"
            />

            <!-- Strength -->
            <x-form.input
                name="strength"
                label="Strength/Dosage"
                placeholder="e.g., 500mg, 10ml"
                :value="old('strength', $inventoryItem->strength ?? '')"
            />

            <!-- Manufacture Date -->
            <x-form.input
                name="manufacture_date"
                label="Manufacture Date"
                type="date"
                :value="old('manufacture_date', isset($inventoryItem->manufacture_date) ? $inventoryItem->manufacture_date->format('Y-m-d') : '')"
            />

            <!-- Storage Location -->
            <x-form.input
                name="storage_location"
                label="Storage Location"
                type="select"
                :value="old('storage_location', $inventoryItem->storage_location ?? '')"
            >
                <option value="">Select Location</option>
                <option value="Cabinet A" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Cabinet A' ? 'selected' : '' }}>Cabinet A</option>
                <option value="Cabinet B" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Cabinet B' ? 'selected' : '' }}>Cabinet B</option>
                <option value="Shelf 1" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Shelf 1' ? 'selected' : '' }}>Shelf 1</option>
                <option value="Shelf 2" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Shelf 2' ? 'selected' : '' }}>Shelf 2</option>
                <option value="Shelf 3" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Shelf 3' ? 'selected' : '' }}>Shelf 3</option>
                <option value="Refrigerator" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Refrigerator' ? 'selected' : '' }}>Refrigerator</option>
                <option value="Freezer" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Freezer' ? 'selected' : '' }}>Freezer</option>
                <option value="Vaccine Refrigerator" {{ old('storage_location', $inventoryItem->storage_location ?? '') === 'Vaccine Refrigerator' ? 'selected' : '' }}>Vaccine Refrigerator</option>
            </x-form.input>

            <!-- Supplier -->
            <x-form.input
                name="supplier_name"
                label="Supplier"
                type="select"
                :value="old('supplier_name', $inventoryItem->supplier_name ?? '')"
            >
                <option value="">Select Supplier</option>
                <option value="United Laboratories Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'United Laboratories Inc.' ? 'selected' : '' }}>United Laboratories Inc.</option>
                <option value="Pfizer Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'Pfizer Philippines Inc.' ? 'selected' : '' }}>Pfizer Philippines Inc.</option>
                <option value="GlaxoSmithKline Philippines" {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'GlaxoSmithKline Philippines' ? 'selected' : '' }}>GlaxoSmithKline Philippines</option>
                <option value="Sanofi-Aventis Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'Sanofi-Aventis Philippines Inc.' ? 'selected' : '' }}>Sanofi-Aventis Philippines Inc.</option>
                <option value="Novartis Healthcare Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'Novartis Healthcare Philippines Inc.' ? 'selected' : '' }}>Novartis Healthcare Philippines Inc.</option>
                <option value="AstraZeneca Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'AstraZeneca Philippines Inc.' ? 'selected' : '' }}>AstraZeneca Philippines Inc.</option>
                <option value="MSD Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'MSD Philippines Inc.' ? 'selected' : '' }}>MSD Philippines Inc.</option>
                <option value="Wyeth Philippines Inc." {{ old('supplier_name', $inventoryItem->supplier_name ?? '') === 'Wyeth Philippines Inc.' ? 'selected' : '' }}>Wyeth Philippines Inc.</option>
            </x-form.input>

            <!-- Supplier Contact -->
            <x-form.input
                name="supplier_contact"
                label="Supplier Contact"
                placeholder="Phone, email, or address"
                :value="old('supplier_contact', $inventoryItem->supplier_contact ?? '')"
            />

            <!-- Unit Cost -->
            <x-form.input
                name="unit_cost"
                label="Unit Cost"
                type="number"
                step="0.01"
                min="0"
                placeholder="0.00"
                :value="old('unit_cost', $inventoryItem->unit_cost ?? '')"
            />

            <!-- Selling Price -->
            <x-form.input
                name="selling_price"
                label="Selling Price"
                type="number"
                step="0.01"
                min="0"
                placeholder="0.00"
                :value="old('selling_price', $inventoryItem->selling_price ?? '')"
            />
        </div>

        <!-- Description -->
        <x-form.input
            name="description"
            label="Description"
            type="textarea"
            placeholder="Additional details"
            :value="old('description', $inventoryItem->description ?? '')"
            rows="2"
        />

        <!-- Notes -->
        <x-form.input
            name="notes"
            label="Internal Notes"
            type="textarea"
            placeholder="Any additional notes"
            :value="old('notes', $inventoryItem->notes ?? '')"
            rows="2"
        />

        <!-- Checkboxes -->
        <div class="space-y-2">
            <label class="flex items-center gap-2">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $inventoryItem->is_active ?? true) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                >
                <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
            </label>

            <label class="flex items-center gap-2">
                <input
                    type="checkbox"
                    name="requires_prescription"
                    value="1"
                    {{ old('requires_prescription', $inventoryItem->requires_prescription ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                >
                <span class="text-sm text-gray-700 dark:text-gray-300">Requires Prescription</span>
            </label>

            <label class="flex items-center gap-2">
                <input
                    type="checkbox"
                    name="is_controlled_substance"
                    value="1"
                    {{ old('is_controlled_substance', $inventoryItem->is_controlled_substance ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                >
                <span class="text-sm text-gray-700 dark:text-gray-300">Controlled Substance</span>
            </label>
        </div>
    </div>
</div>

<script>
function toggleOptional() {
    const section = document.getElementById('optionalSection');
    const toggle = document.getElementById('optionalToggle');
    if (section.classList.contains('hidden')) {
        section.classList.remove('hidden');
        toggle.textContent = '- Hide';
    } else {
        section.classList.add('hidden');
        toggle.textContent = '+ Show';
    }
}
</script>
