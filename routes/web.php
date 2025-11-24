<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\NfcTagController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:3,1');

    // Password Reset Routes
    Route::get('/password/request', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

// Logout Route (auth only - no account status check needed)
Route::middleware('auth')->post('/logout', [LogoutController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth', 'account.active'])->group(function () {

    // Admin & Staff Routes
    Route::middleware(['role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
            $stats = [
                'patients' => \App\Models\Patient::count(),
                'appointments_today' => \App\Models\Appointment::whereDate('appointment_date', today())
                    ->whereNotIn('status', ['cancelled', 'completed'])
                    ->count(),
                'pending_verifications' => \App\Models\PatientParentLink::where('verification_status', 'pending')->count(),
                'nfc_tags' => \App\Models\NfcTag::where('is_active', true)->count(),
            ];

            return view('admin.dashboard', compact('stats'));
        })->name('dashboard');

        // Clinic Settings
        Route::get('/clinic-settings', [\App\Http\Controllers\Admin\ClinicSettingController::class, 'edit'])->name('clinic-settings.edit');
        Route::patch('/clinic-settings', [\App\Http\Controllers\Admin\ClinicSettingController::class, 'update'])->name('clinic-settings.update');

        // Patient routes
        Route::resource('patients', PatientController::class);

        // Patient soft delete routes
        Route::get('/patients-trash', [PatientController::class, 'trashed'])->name('patients.trashed');
        Route::post('/patients/{id}/restore', [PatientController::class, 'restore'])->name('patients.restore');
        Route::delete('/patients/{id}/force-delete', [PatientController::class, 'forceDelete'])->name('patients.force-delete');

        // Growth Records routes
        Route::prefix('patients/{patient}')->name('patients.')->group(function () {
            Route::get('/growth', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'index'])->name('growth.index');
            Route::get('/growth/charts', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'charts'])->name('growth.charts');
            Route::get('/growth/create', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'create'])->name('growth.create');
            Route::post('/growth', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'store'])->name('growth.store');
            Route::get('/growth/{growthRecord}', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'show'])->name('growth.show');
            Route::get('/growth/{growthRecord}/edit', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'edit'])->name('growth.edit');
            Route::put('/growth/{growthRecord}', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'update'])->name('growth.update');
            Route::delete('/growth/{growthRecord}', [\App\Http\Controllers\Admin\GrowthRecordController::class, 'destroy'])->name('growth.destroy');
        });

        // Vital Signs routes
        Route::prefix('patients/{patient}')->name('patients.')->group(function () {
            Route::get('/vitals', [\App\Http\Controllers\Admin\VitalSignController::class, 'index'])->name('vitals.index');
            Route::get('/vitals/create', [\App\Http\Controllers\Admin\VitalSignController::class, 'create'])->name('vitals.create');
            Route::post('/vitals', [\App\Http\Controllers\Admin\VitalSignController::class, 'store'])->name('vitals.store');
            Route::get('/vitals/{vitalSign}', [\App\Http\Controllers\Admin\VitalSignController::class, 'show'])->name('vitals.show');
            Route::get('/vitals/{vitalSign}/edit', [\App\Http\Controllers\Admin\VitalSignController::class, 'edit'])->name('vitals.edit');
            Route::put('/vitals/{vitalSign}', [\App\Http\Controllers\Admin\VitalSignController::class, 'update'])->name('vitals.update');
            Route::delete('/vitals/{vitalSign}', [\App\Http\Controllers\Admin\VitalSignController::class, 'destroy'])->name('vitals.destroy');
        });

        // Visit routes (Unified - combines vitals, growth, diagnosis, treatment)
        Route::prefix('patients/{patient}')->name('patients.')->group(function () {
            Route::get('/visits', [\App\Http\Controllers\Admin\VisitController::class, 'index'])->name('visits.index');
            Route::get('/visits/{visit}', [\App\Http\Controllers\Admin\VisitController::class, 'show'])->name('visits.show');
            Route::get('/visits/{visit}/edit', [\App\Http\Controllers\Admin\VisitController::class, 'edit'])->name('visits.edit');
            Route::put('/visits/{visit}', [\App\Http\Controllers\Admin\VisitController::class, 'update'])->name('visits.update');
            Route::delete('/visits/{visit}', [\App\Http\Controllers\Admin\VisitController::class, 'destroy'])->name('visits.destroy');
        });

        // Simplified unified visit creation and edit routes (outside patient prefix for cleaner URLs)
        Route::get('/visits/create/{patient}', [\App\Http\Controllers\Admin\VisitController::class, 'create'])->name('visits.create');
        Route::post('/visits/store/{patient}', [\App\Http\Controllers\Admin\VisitController::class, 'store'])->name('visits.store');
        Route::get('/visits/{visit}/quick-edit', [\App\Http\Controllers\Admin\VisitController::class, 'quickEdit'])->name('visits.quick-edit');
        Route::put('/visits/{visit}/quick-update', [\App\Http\Controllers\Admin\VisitController::class, 'quickUpdate'])->name('visits.quick-update');

        // Visit trash routes
        Route::get('/visits-trash', [\App\Http\Controllers\Admin\VisitController::class, 'trashed'])->name('visits.trashed');
        Route::post('/visits/{id}/restore', [\App\Http\Controllers\Admin\VisitController::class, 'restore'])->name('visits.restore');
        Route::delete('/visits/{id}/force-delete', [\App\Http\Controllers\Admin\VisitController::class, 'forceDelete'])->name('visits.force-delete');

        // Visit prescription print/email (combined for all medications in visit)
        Route::get('/visits/{visit}/print-prescription', [\App\Http\Controllers\Admin\VisitController::class, 'printPrescription'])->name('visits.print-prescription');
        Route::post('/visits/{visit}/email-prescription', [\App\Http\Controllers\Admin\VisitController::class, 'emailPrescription'])->name('visits.email-prescription');

        // Prescription routes (outside patient prefix for direct access)
        Route::get('/prescriptions/{prescription}', [\App\Http\Controllers\Admin\PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::get('/prescriptions/{prescription}/print', [\App\Http\Controllers\Admin\PrescriptionController::class, 'print'])->name('prescriptions.print');
        Route::post('/prescriptions/{prescription}/email', [\App\Http\Controllers\Admin\PrescriptionController::class, 'email'])->name('prescriptions.email');
        Route::get('/prescriptions/{prescription}/edit', [\App\Http\Controllers\Admin\PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::put('/prescriptions/{prescription}', [\App\Http\Controllers\Admin\PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::delete('/prescriptions/{prescription}', [\App\Http\Controllers\Admin\PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

        Route::prefix('patients/{patient}')->name('patients.')->group(function () {
            Route::get('/prescriptions', [\App\Http\Controllers\Admin\PrescriptionController::class, 'index'])->name('prescriptions.index');
            Route::get('/prescriptions/create', [\App\Http\Controllers\Admin\PrescriptionController::class, 'create'])->name('prescriptions.create');
            Route::post('/prescriptions', [\App\Http\Controllers\Admin\PrescriptionController::class, 'store'])->name('prescriptions.store');
            Route::get('/prescriptions/template/{template}', [\App\Http\Controllers\Admin\PrescriptionController::class, 'loadTemplate'])->name('prescriptions.template');

            // Vaccination routes
            Route::get('/vaccinations', [\App\Http\Controllers\Admin\VaccinationController::class, 'index'])->name('vaccinations.index');
            Route::get('/vaccinations/create', [\App\Http\Controllers\Admin\VaccinationController::class, 'create'])->name('vaccinations.create');
            Route::post('/vaccinations', [\App\Http\Controllers\Admin\VaccinationController::class, 'store'])->name('vaccinations.store');
            Route::get('/vaccinations/{vaccination}/edit', [\App\Http\Controllers\Admin\VaccinationController::class, 'edit'])->name('vaccinations.edit');
            Route::put('/vaccinations/{vaccination}', [\App\Http\Controllers\Admin\VaccinationController::class, 'update'])->name('vaccinations.update');
            Route::delete('/vaccinations/{vaccination}', [\App\Http\Controllers\Admin\VaccinationController::class, 'destroy'])->name('vaccinations.destroy');
        });

        // Appointment routes - Custom routes MUST come before resource routes
        
        // Appointment soft delete routes
        Route::get('/appointments-trash', [AppointmentController::class, 'trashed'])->name('appointments.trashed');
        Route::post('/appointments/{id}/restore', [AppointmentController::class, 'restore'])->name('appointments.restore');
        Route::delete('/appointments/{id}/force-delete', [AppointmentController::class, 'forceDelete'])->name('appointments.force-delete');

        // AJAX polling endpoint
        Route::get('/appointments/ajax/count', [AppointmentController::class, 'count'])->name('appointments.count');

        // Appointment cancellation (must be before other {appointment} routes)
        Route::post('/appointments/bulk-cancel', [AppointmentController::class, 'bulkCancel'])->name('appointments.bulk-cancel');
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        
        // Appointment status update (must be before other {appointment} routes)
        Route::match(['POST', 'PATCH'], '/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
        Route::post('/appointments/{appointment}/approve', [AppointmentController::class, 'approve'])->name('appointments.approve');

        // Appointment resource routes (must be last)
        Route::resource('appointments', AppointmentController::class);

        // NFC Tag routes
        Route::resource('nfc-tags', NfcTagController::class);

        // NFC Tag soft delete routes
        Route::get('/nfc-tags-trash', [NfcTagController::class, 'trashed'])->name('nfc-tags.trashed');
        Route::post('/nfc-tags/{id}/restore', [NfcTagController::class, 'restore'])->name('nfc-tags.restore');
        Route::delete('/nfc-tags/{id}/force-delete', [NfcTagController::class, 'forceDelete'])->name('nfc-tags.force-delete');

        // NFC Tag actions
        Route::post('/nfc-tags/scan-from-socket', [NfcTagController::class, 'scanFromSocket'])->name('nfc-tags.scan-from-socket');
        Route::post('/nfc-tags/{nfcTag}/scan', [NfcTagController::class, 'scan'])->name('nfc-tags.scan');
        Route::post('/nfc-tags/{nfcTag}/toggle-status', [NfcTagController::class, 'toggleStatus'])->name('nfc-tags.toggle-status');
        Route::post('/nfc-tags/{nfcTag}/assign', [NfcTagController::class, 'assign'])->name('nfc-tags.assign');
        Route::post('/nfc-tags/{nfcTag}/unassign', [NfcTagController::class, 'unassign'])->name('nfc-tags.unassign');

        // Kiosk & NFC Scan routes
        Route::get('/kiosk', [\App\Http\Controllers\Admin\KioskController::class, 'index'])->name('kiosk.index');
        Route::get('/nfc-scan', [\App\Http\Controllers\Admin\KioskController::class, 'scanPage'])->name('nfc-scan.index');
        Route::post('/nfc-scan/process', [\App\Http\Controllers\Admin\KioskController::class, 'processScan'])->name('nfc-scan.process');
        Route::post('/nfc-scan/check-in', [\App\Http\Controllers\Admin\KioskController::class, 'checkIn'])->name('nfc-scan.check-in');
        Route::post('/nfc-scan/walk-in', [\App\Http\Controllers\Admin\KioskController::class, 'logWalkIn'])->name('nfc-scan.walk-in');
        Route::post('/nfc-scan/complete', [\App\Http\Controllers\Admin\KioskController::class, 'completeVisit'])->name('nfc-scan.complete');

        // New Kiosk Check-in System routes
        Route::get('/kiosk/checkin', [\App\Http\Controllers\Admin\KioskController::class, 'checkinPage'])->name('kiosk.checkin');
        Route::get('/kiosk/queue', [\App\Http\Controllers\Admin\KioskController::class, 'queue'])->name('kiosk.queue');
        Route::get('/kiosk/finished', [\App\Http\Controllers\Admin\KioskController::class, 'finishedConsultations'])->name('kiosk.finished');
        Route::post('/kiosk/check-in', [\App\Http\Controllers\Admin\KioskController::class, 'checkIn'])->name('kiosk.check-in');
        Route::post('/kiosk/walk-in', [\App\Http\Controllers\Admin\KioskController::class, 'walkIn'])->name('kiosk.walk-in');
        
        // AJAX polling endpoint
        Route::get('/kiosk/queue/count', [\App\Http\Controllers\Admin\KioskController::class, 'queueCount'])->name('kiosk.queue.count');

        // Appointment Slot Management routes
        Route::get('/appointment-slots', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'index'])->name('appointment-slots.index');
        Route::post('/appointment-slots', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'store'])->name('appointment-slots.store');
        Route::post('/appointment-slots/{slot}/capacity', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'updateCapacity'])->name('appointment-slots.update-capacity');
        Route::post('/appointment-slots/{slot}/toggle', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'toggle'])->name('appointment-slots.toggle');
        Route::post('/appointment-slots/day-type', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'updateDayType'])->name('appointment-slots.update-day-type');
        Route::delete('/appointment-slots/{slot}', [\App\Http\Controllers\Admin\AppointmentSlotController::class, 'destroy'])->name('appointment-slots.destroy');

        // Account management routes
        Route::resource('accounts', AccountController::class);
        Route::get('/accounts-trash', [AccountController::class, 'trashed'])->name('accounts.trashed');
        Route::post('/accounts/{id}/restore', [AccountController::class, 'restore'])->name('accounts.restore');
        Route::delete('/accounts/{id}/force-delete', [AccountController::class, 'forceDestroy'])->name('accounts.forceDestroy');
        Route::patch('/accounts/{account}/toggle-status', [AccountController::class, 'toggleStatus'])->name('accounts.toggleStatus');

        // Inventory Management routes
        Route::resource('inventory', InventoryController::class)->parameters(['inventory' => 'inventoryItem']);
        Route::get('/inventory-trashed', [InventoryController::class, 'trashed'])->name('inventory.trashed');
        Route::post('/inventory/{id}/restore', [InventoryController::class, 'restore'])->name('inventory.restore');
        Route::delete('/inventory/{id}/force-delete', [InventoryController::class, 'forceDelete'])->name('inventory.force-delete');
        Route::post('/inventory/{inventoryItem}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('inventory.adjust-stock');
        Route::post('/inventory/{inventoryItem}/mark-expired', [InventoryController::class, 'markExpired'])->name('inventory.mark-expired');
        Route::post('/inventory/{inventoryItem}/mark-damaged', [InventoryController::class, 'markDamaged'])->name('inventory.mark-damaged');
        Route::get('/inventory/{inventoryItem}/movements', [InventoryController::class, 'movements'])->name('inventory.movements');
        Route::get('/inventory-low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');
        Route::get('/inventory-expiring', [InventoryController::class, 'expiring'])->name('inventory.expiring');

        // Unavailable Dates Management
        Route::resource('unavailable-dates', \App\Http\Controllers\Admin\UnavailableDateController::class);

        // Verification Routes
        Route::get('/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{link}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{link}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{link}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');
        Route::get('/verifications-history', [\App\Http\Controllers\Admin\VerificationController::class, 'history'])->name('verifications.history');

        // Reports Routes
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/appointments-data', [\App\Http\Controllers\Admin\ReportController::class, 'appointmentsData'])->name('reports.appointments-data');
        Route::get('/reports/patients-data', [\App\Http\Controllers\Admin\ReportController::class, 'patientsData'])->name('reports.patients-data');
        Route::get('/reports/vaccinations-data', [\App\Http\Controllers\Admin\ReportController::class, 'vaccinationsData'])->name('reports.vaccinations-data');
        Route::get('/reports/inventory-data', [\App\Http\Controllers\Admin\ReportController::class, 'inventoryData'])->name('reports.inventory-data');
        Route::get('/reports/visits-data', [\App\Http\Controllers\Admin\ReportController::class, 'visitsData'])->name('reports.visits-data');
        Route::get('/reports/common-complaints', [\App\Http\Controllers\Admin\ReportController::class, 'commonComplaintsData'])->name('reports.common-complaints');
        Route::get('/reports/common-diagnoses', [\App\Http\Controllers\Admin\ReportController::class, 'commonDiagnosesData'])->name('reports.common-diagnoses');

        // Data Export Routes
        Route::get('/exports', [\App\Http\Controllers\Admin\ExportController::class, 'index'])->name('exports.index');
        Route::post('/exports/patients', [\App\Http\Controllers\Admin\ExportController::class, 'exportPatients'])->name('exports.patients');
        Route::post('/exports/vaccinations', [\App\Http\Controllers\Admin\ExportController::class, 'exportVaccinations'])->name('exports.vaccinations');
        Route::post('/exports/appointments', [\App\Http\Controllers\Admin\ExportController::class, 'exportAppointments'])->name('exports.appointments');
        Route::post('/exports/nfc-tags', [\App\Http\Controllers\Admin\ExportController::class, 'exportNfcTags'])->name('exports.nfc-tags');
        Route::post('/exports/accounts', [\App\Http\Controllers\Admin\ExportController::class, 'exportAccounts'])->name('exports.accounts');
        Route::post('/exports/audit-logs', [\App\Http\Controllers\Admin\ExportController::class, 'exportAuditLogs'])->name('exports.audit-logs');

        // Audit Logs Routes
        Route::get('/audit-logs', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/{auditLog}', [\App\Http\Controllers\Admin\AuditLogController::class, 'show'])->name('audit-logs.show');

        // Notification Routes
        Route::get('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/{notification}/mark-unread', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsUnread'])->name('notifications.mark-unread');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::get('/notifications/unread-count', [\App\Http\Controllers\Admin\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');

        Route::get('/search', function () {
            return redirect()->route('admin.dashboard')->with('info', 'Search coming soon');
        })->name('search');
    });

    // Parent Routes
    Route::middleware(['role:parent'])->prefix('parent')->name('parent.')->group(function () {
        Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('dashboard');

        // Patient/Children Routes
        Route::get('/patients', [\App\Http\Controllers\Parent\PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [\App\Http\Controllers\Parent\PatientController::class, 'show'])->name('patients.show');

        // Child Management Routes (Flow 1 & 2)
        Route::get('/children', [\App\Http\Controllers\Parent\ChildController::class, 'index'])->name('children.index');
        Route::get('/children/create', [\App\Http\Controllers\Parent\ChildController::class, 'create'])->name('children.create');
        Route::post('/children', [\App\Http\Controllers\Parent\ChildController::class, 'store'])->name('children.store');

        // NFC Tag Linking (Flow 1)
        Route::get('/children/link-search', [\App\Http\Controllers\Parent\ChildController::class, 'linkSearch'])->name('children.link-search');
        Route::post('/children/search-by-tag', [\App\Http\Controllers\Parent\ChildController::class, 'searchByTag'])->name('children.search-by-tag');
        Route::get('/children/search-by-tag', function () {
            return redirect()->route('parent.children.link-search');
        });
        Route::get('/children/{patient}/request-link-otp', [\App\Http\Controllers\Parent\ChildController::class, 'requestLinkOtp'])->name('children.request-link-otp');
        Route::post('/children/{patient}/request-link-otp', [\App\Http\Controllers\Parent\ChildController::class, 'requestLinkOtp'])->name('children.request-link-otp.submit');
        Route::get('/children/{patient}/verify-otp', [\App\Http\Controllers\Parent\ChildController::class, 'showVerifyOtp'])->name('children.verify-otp');
        Route::post('/children/{patient}/verify-otp', [\App\Http\Controllers\Parent\ChildController::class, 'verifyOtp'])->name('children.verify-otp.submit');

        // Notification Routes
        Route::get('/notifications', [\App\Http\Controllers\Parent\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\Parent\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/{notification}/mark-unread', [\App\Http\Controllers\Parent\NotificationController::class, 'markAsUnread'])->name('notifications.mark-unread');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Parent\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Parent\NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::get('/notifications/unread-count', [\App\Http\Controllers\Parent\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');

        // Appointment Routes
        Route::get('/appointments', [\App\Http\Controllers\Parent\AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/create', [\App\Http\Controllers\Parent\AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [\App\Http\Controllers\Parent\AppointmentController::class, 'store'])->name('appointments.store');
        Route::get('/appointments/{appointment}', [\App\Http\Controllers\Parent\AppointmentController::class, 'show'])->name('appointments.show');
        Route::post('/appointments/{appointment}/cancel', [\App\Http\Controllers\Parent\AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::get('/appointments/unavailable-dates/api', [\App\Http\Controllers\Parent\AppointmentController::class, 'getUnavailableDates'])->name('appointments.unavailable-dates');
    });

    // Profile Settings (Available to all authenticated users)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});
