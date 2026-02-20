<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* |-------------------------------------------------------------------------- | API Routes |-------------------------------------------------------------------------- | | Here is where you can register API routes for your application. These | routes are loaded by the RouteServiceProvider within a group which | is assigned the "api" middleware group. Enjoy building your API! | */

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// GPS Tracking Routes
use App\Http\Controllers\Api\TripController;

Route::post('/trips/start', [TripController::class , 'start']);
Route::post('/trips/{id}/location', [TripController::class , 'updateLocation']);
Route::get('/trips/{id}/location', [TripController::class , 'getLocation']);
Route::post('/trips/{id}/end', [TripController::class , 'end']);
Route::get('/trips/active', [TripController::class , 'getActiveTrips']);
