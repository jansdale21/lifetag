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

// Patient Search API (for NFC scan page)
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/patients/search', [App\Http\Controllers\Admin\PatientController::class, 'apiSearch']);
    Route::get('/patients/{patient}', [App\Http\Controllers\Admin\PatientController::class, 'apiShow']);
    Route::get('/patients/{patient}/appointments', [App\Http\Controllers\Admin\PatientController::class, 'apiAppointments']);
    Route::get('/visits/today', [App\Http\Controllers\Admin\KioskController::class, 'todaysVisits']);
});
