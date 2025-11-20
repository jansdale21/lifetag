@extends('layouts.admin')

@section('title', 'Data Export')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Export</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Export your data to CSV format for backup or analysis</p>
    </div>

    <!-- Export Form Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <!-- Data Type Selection -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Data Type</label>
            <select id="exportType" class="w-full px-4 py-3 text-base border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                <option value="">-- Choose data to export --</option>
                <option value="patients">Patient Data ({{ $counts['patients'] }} records)</option>
                <option value="vaccinations">Vaccination Records ({{ $counts['vaccinations'] }} records)</option>
                <option value="appointments">Appointments ({{ $counts['appointments'] }} records)</option>
                <option value="nfc-tags">NFC Tags ({{ $counts['nfc_tags'] }} records)</option>
                <option value="accounts">User Accounts ({{ $counts['accounts'] }} records)</option>
                <option value="audit-logs">Audit Logs ({{ $counts['audit_logs'] }} records)</option>
            </select>
        </div>

        <!-- Dynamic Filter Section -->
        <div id="filterSection" class="hidden">
            <hr class="my-6 border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Filter Options</h3>
            
            <form id="exportForm" action="#" method="POST" class="space-y-4">
                @csrf
                
                <!-- Patients Filters -->
                <div id="filter-patients" class="filter-group hidden">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                            <input type="date" name="date_from" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                            <input type="date" name="date_to" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Vaccinations Filters -->
                <div id="filter-vaccinations" class="filter-group hidden">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                            <input type="date" name="date_from" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                            <input type="date" name="date_to" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Appointments Filters -->
                <div id="filter-appointments" class="filter-group hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                            <input type="date" name="date_from" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                            <input type="date" name="date_to" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- NFC Tags Filters -->
                <div id="filter-nfc-tags" class="filter-group hidden">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="">All Tags</option>
                            <option value="assigned">Assigned</option>
                            <option value="unassigned">Unassigned</option>
                        </select>
                    </div>
                </div>

                <!-- Accounts Filters -->
                <div id="filter-accounts" class="filter-group hidden">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                        <select name="role" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="doctor">Doctor</option>
                            <option value="patient">Patient</option>
                            <option value="parent">Parent</option>
                        </select>
                    </div>
                </div>

                <!-- Audit Logs Filters -->
                <div id="filter-audit-logs" class="filter-group hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Action</label>
                        <select name="action" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="">All Actions</option>
                            <option value="create">Create</option>
                            <option value="update">Update</option>
                            <option value="delete">Delete</option>
                            <option value="view">View</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                            <input type="date" name="date_from" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                            <input type="date" name="date_to" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Export Button -->
                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export to CSV
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Box -->
    <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <div class="flex gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-blue-800 dark:text-blue-300">
                <p class="font-medium mb-1">Export Information</p>
                <ul class="list-disc list-inside space-y-1 text-blue-700 dark:text-blue-400">
                    <li>All exports are generated in CSV format</li>
                    <li>Use filters to export specific data</li>
                    <li>Large exports may take a few moments to generate</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const exportType = document.getElementById('exportType');
    const filterSection = document.getElementById('filterSection');
    const exportForm = document.getElementById('exportForm');
    const filterGroups = document.querySelectorAll('.filter-group');

    const exportRoutes = {
        'patients': '{{ route('admin.exports.patients') }}',
        'vaccinations': '{{ route('admin.exports.vaccinations') }}',
        'appointments': '{{ route('admin.exports.appointments') }}',
        'nfc-tags': '{{ route('admin.exports.nfc-tags') }}',
        'accounts': '{{ route('admin.exports.accounts') }}',
        'audit-logs': '{{ route('admin.exports.audit-logs') }}'
    };

    exportType.addEventListener('change', function() {
        const selectedType = this.value;
        
        // Hide all filter groups
        filterGroups.forEach(group => {
            group.classList.add('hidden');
        });

        if (selectedType) {
            // Show filter section
            filterSection.classList.remove('hidden');
            
            // Show selected filter group
            const selectedFilter = document.getElementById('filter-' + selectedType);
            if (selectedFilter) {
                selectedFilter.classList.remove('hidden');
            }

            // Update form action
            exportForm.action = exportRoutes[selectedType];
        } else {
            // Hide filter section
            filterSection.classList.add('hidden');
        }
    });

    // Prevent form submission if no export type selected
    exportForm.addEventListener('submit', function(e) {
        if (!exportType.value) {
            e.preventDefault();
            alert('Please select a data type to export');
            return false;
        }
    });
</script>
@endpush
@endsection
