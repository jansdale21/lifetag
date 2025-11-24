<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Email availability check for registration
Route::post('/check-email', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $exists = \App\Models\User::where('email', $request->email)->exists();

    return response()->json([
        'available' => ! $exists,
    ]);
})->middleware('throttle:10,1');

// Appointment slots API
Route::get('/appointment-slots', function () {
    return response()->json(
        \App\Models\AppointmentSlot::query()
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get(['id', 'day_of_week', 'start_time', 'end_time', 'max_capacity', 'is_active'])
    )->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache');
});

Route::get('/appointment-slots/availability', function (Request $request) {
    $request->validate([
        'date' => 'required|date',
    ]);

    $date = $request->date;
    $slots = \App\Models\AppointmentSlot::where('is_active', true)->get();

    $availability = $slots->map(function ($slot) use ($date) {
        return [
            'id' => $slot->id,
            'booked' => $slot->getBookedCount($date),
            'available' => $slot->getAvailableCapacity($date),
            'has_availability' => $slot->hasAvailability($date),
        ];
    });

    return response()->json($availability);
});

// Root API endpoint for testing
Route::get('/', function () {
    return response()->json([
        'message' => 'LifeTag API is running!',
        'status' => 'success',
        'timestamp' => now(),
        'version' => '1.0.0',
    ]);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now(),
        'service' => 'LifeTag API',
    ]);
});

// Public API routes (no authentication required)
Route::prefix('v1')->group(function () {
    // Add public routes here
});

// Protected API routes (authentication required)
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // Add protected routes here
});

// NFC Tag API Routes (for Node.js tools)
Route::middleware('auth:sanctum')->prefix('nfc-tags')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\NfcTagController::class, 'apiIndex']);
    Route::get('/{uid}', [App\Http\Controllers\Admin\NfcTagController::class, 'apiShow']);
    Route::post('/', [App\Http\Controllers\Admin\NfcTagController::class, 'apiStore']);
    Route::post('/{uid}/scan', [App\Http\Controllers\Admin\NfcTagController::class, 'apiScan']);
});

// NFC Scanner Status and Scan Notifications (no auth required for internal use)
Route::get('/nfc/scanner-status', [App\Http\Controllers\Admin\NfcTagController::class, 'scannerStatus']);
Route::post('/nfc/notify-scan', [App\Http\Controllers\Admin\NfcTagController::class, 'notifyScan']);
Route::get('/nfc/last-scan', [App\Http\Controllers\Admin\NfcTagController::class, 'getLastScan']);
Route::delete('/nfc/last-scan', [App\Http\Controllers\Admin\NfcTagController::class, 'clearLastScan']);

// Kiosk API (no auth for public kiosk use)
Route::get('/nfc-tags', function (Request $request) {
    $limit = $request->input('limit', 10);

    return response()->json([
        'data' => \App\Models\NfcTag::with('patient:id,first_name,last_name')
            ->limit($limit)
            ->get(),
    ]);
});

// Kiosk patient search (no auth required for public kiosk)
Route::get('/kiosk/patients/search', function (Request $request) {
    $query = $request->input('q', '');

    if (strlen($query) < 2) {
        return response()->json(['data' => []]);
    }

    $patients = \App\Models\Patient::where(function ($q) use ($query) {
        // Search in individual fields
        $q->where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('contact_number', 'like', "%{$query}%")
            // Search in concatenated full name
            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"]);
    })
        ->select('id', 'first_name', 'last_name', 'contact_number', 'date_of_birth')
        ->limit(20)
        ->get();

    return response()->json(['data' => $patients]);
});

// Patient Search API (for NFC scan page - requires auth)
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/patients/search', [App\Http\Controllers\Admin\PatientController::class, 'apiSearch']);
    Route::get('/patients/{patient}', [App\Http\Controllers\Admin\PatientController::class, 'apiShow']);
    Route::get('/patients/{patient}/appointments', [App\Http\Controllers\Admin\PatientController::class, 'apiAppointments']);
    Route::get('/visits/today', [App\Http\Controllers\Admin\KioskController::class, 'todaysVisits']);
});
