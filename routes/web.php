<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserSettingController;
use App\Http\Controllers\GeofenceController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ── Public share view (no auth required) ──────────────────────────────────────
Route::get('/share/{token}', [TripController::class , 'publicView'])->name('trip.public');

// ── Authenticated routes ──────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard & trips
    Route::get('/dashboard', [TripController::class , 'index'])->name('dashboard');
    Route::get('/trips/{trip}', [TripController::class , 'show'])->name('trips.show');
    Route::post('/trips', [TripController::class , 'store'])->name('trips.store');
    Route::post('/trips/{trip}/initialize', [TripController::class , 'initialize'])->name('trips.initialize');

    // Feature 2: Share live trip link
    Route::post('/trips/{trip}/share', [TripController::class , 'share'])->name('trips.share');
    Route::post('/trips/{trip}/revoke-share', [TripController::class , 'revokeShare'])->name('trips.revokeShare');

        // User Settings
        Route::get('/settings', [UserSettingController::class , 'get'])->name('settings.get');
        Route::post('/settings', [UserSettingController::class , 'save'])->name('settings.save');
        Route::post('/settings/delete-location', [UserSettingController::class , 'deleteLocationHistory'])->name('settings.deleteLocation');

        // Feature 3: Geofences
        Route::get('/geofences', [GeofenceController::class , 'index'])->name('geofences.index');
        Route::post('/geofences', [GeofenceController::class , 'store'])->name('geofences.store');
        Route::delete('/geofences/{geofence}', [GeofenceController::class , 'destroy'])->name('geofences.destroy');
        Route::post('/geofences/check', [GeofenceController::class , 'check'])->name('geofences.check');
    });

require __DIR__ . '/auth.php';
