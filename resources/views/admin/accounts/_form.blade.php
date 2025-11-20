<div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Account Information</h2>
    
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- Full Name -->
        <x-form.input
            name="name"
            label="Full Name"
            placeholder="Enter full name"
            :value="$account->name ?? ''"
            required
        />

        <!-- Email -->
        <x-form.input
            name="email"
            label="Email Address"
            type="email"
            placeholder="user@example.com"
            :value="$account->email ?? ''"
            required
        />

        <!-- Password -->
        <x-form.input
            name="password"
            label="{{ isset($account) ? 'New Password' : 'Password' }}"
            type="password"
            placeholder="{{ isset($account) ? 'Leave blank to keep current password' : 'Minimum 8 characters' }}"
            :required="!isset($account)"
        />

        <!-- Password Confirmation -->
        <x-form.input
            name="password_confirmation"
            label="Confirm {{ isset($account) ? 'New ' : '' }}Password"
            type="password"
            placeholder="{{ isset($account) ? 'Re-enter new password' : 'Re-enter password' }}"
            :required="!isset($account)"
        />

        <!-- Role -->
        <x-form.input
            name="role"
            label="Role"
            type="select"
            required
        >
            @if(!isset($account))
                <option value="">Select a role</option>
            @endif
            <option value="admin" {{ old('role', $account->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="parent" {{ old('role', $account->role ?? '') === 'parent' ? 'selected' : '' }}>Parent</option>
        </x-form.input>

        <!-- Contact Number -->
        <x-form.input
            name="contact_number"
            label="Contact Number"
            type="tel"
            placeholder="+1 (555) 000-0000"
            :value="$account->contact_number ?? ''"
        />
    </div>

    <!-- Account Status -->
    <div class="mt-6 flex items-center gap-3">
        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            {{ old('is_active', $account->is_active ?? true) ? 'checked' : '' }}
            class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:ring-offset-gray-800"
        />
        <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">
            Account is active{{ isset($account) ? '' : ' (user can log in immediately)' }}
        </label>
    </div>
</div>

<!-- Warning Box for Editing Own Account -->
@if(isset($account) && $account->id === auth()->id())
    <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
        <div class="flex">
            <svg class="size-5 shrink-0 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Warning</h3>
                <p class="mt-2 text-sm text-yellow-700 dark:text-yellow-400">
                    You are editing your own account. Be careful when changing your role or deactivating your account as it may affect your access to the system.
                </p>
            </div>
        </div>
    </div>
@endif

<!-- Info Box -->
<div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
    <div class="flex">
        <svg class="size-5 shrink-0 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
        </svg>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">{{ isset($account) ? 'Password Update' : 'Important Information' }}</h3>
            <div class="mt-2 text-sm text-blue-700 dark:text-blue-400">
                @if(isset($account))
                    <p>Leave the password fields blank if you don't want to change the current password. If you enter a new password, make sure to communicate it securely to the user.</p>
                @else
                    <ul class="list-inside list-disc space-y-1">
                        <li>Make sure to communicate the password securely to the user.</li>
                        <li>Users should be encouraged to change their password on first login.</li>
                        <li>Admin accounts have full access to the system.</li>
                        <li>Parent accounts can view and manage their linked children.</li>
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
