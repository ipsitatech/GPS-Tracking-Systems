<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\GpsLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TripController extends Controller
{
    /**
     * Start a new trip
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'driver_name' => 'required|string',
            'driver_phone' => 'nullable|string',
            'customer_name' => 'nullable|string',
            'start_lat' => 'required|numeric',
            'start_lng' => 'required|numeric',
            'end_lat' => 'required|numeric',
            'end_lng' => 'required|numeric',
        ]);

        $trip = Trip::create(array_merge($validated, [
            'current_lat' => $validated['start_lat'],
            'current_lng' => $validated['start_lng'],
            'status' => 'active',
            'started_at' => Carbon::now(),
        ]));

        return response()->json([
            'success' => true,
            'trip' => $trip,
        ]);
    }

    /**
     * Update driver GPS location
     */
    public function updateLocation(Request $request, $id)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed' => 'nullable|numeric',
            'accuracy' => 'nullable|numeric',
        ]);

        $trip = Trip::findOrFail($id);

        if ($trip->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Trip is not active',
            ], 400);
        }

        // Update current location
        $trip->update([
            'current_lat' => $validated['latitude'],
            'current_lng' => $validated['longitude'],
        ]);

        // Log GPS data
        GpsLog::create([
            'trip_id' => $trip->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'speed' => $validated['speed'] ?? null,
            'accuracy' => $validated['accuracy'] ?? null,
            'recorded_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'trip' => $trip,
        ]);
    }

    /**
     * Get current trip location
     */
    public function getLocation($id)
    {
        $trip = Trip::findOrFail($id);

        return response()->json([
            'success' => true,
            'trip' => $trip,
            'location' => [
                'lat' => $trip->current_lat,
                'lng' => $trip->current_lng,
            ],
        ]);
    }

    /**
     * End a trip
     */
    public function end($id)
    {
        $trip = Trip::findOrFail($id);

        $trip->update([
            'status' => 'completed',
            'completed_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'trip' => $trip,
        ]);
    }

    /**
     * Get active trips
     */
    public function getActiveTrips()
    {
        $trips = Trip::where('status', 'active')->get();

        return response()->json([
            'success' => true,
            'trips' => $trips,
        ]);
    }
}
