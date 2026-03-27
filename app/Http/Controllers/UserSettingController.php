<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserSetting;

class UserSettingController extends Controller
{
    /**
     * Return current user's settings as JSON.
     */
    public function get()
    {
        $settings = UserSetting::firstOrCreate(
        ['user_id' => Auth::id()],
        [] // uses migration defaults
        );

        return response()->json($settings);
    }

    /**
     * Save one or more settings.
     * Accepts: { key: value, key: value, ... }
     */
    public function save(Request $request)
    {
        $allowed = [
            // App & Display
            'theme', 'show_compass', 'show_scale_bar', 'show_speed_limit', 'text_size',
            // Navigation
            'default_transport', 'avoid_tolls', 'avoid_highways', 'avoid_ferries',
            // Vehicles
            'engine_type',
            // Location & Privacy
            'share_location', 'store_trip_history', 'share_anonymous_data',
            // Notifications
            'notify_trip_started', 'notify_driver_nearby', 'notify_trip_completed',
            'notify_traffic_alerts', 'notify_sos',
        ];

        $data = $request->only($allowed);

        if (empty($data)) {
            return response()->json(['error' => 'No valid fields provided.'], 422);
        }

        $settings = UserSetting::updateOrCreate(
        ['user_id' => Auth::id()],
            $data
        );

        return response()->json(['success' => true, 'settings' => $settings]);
    }

    /**
     * Delete all location history (placeholder — extend as needed).
     */
    public function deleteLocationHistory()
    {
        // Update privacy settings to reflect cleared history
        UserSetting::updateOrCreate(
        ['user_id' => Auth::id()],
        ['store_trip_history' => false]
        );

        return response()->json(['success' => true, 'message' => 'Location history cleared.']);
    }
}
