<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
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

    protected $casts = [
        'show_compass' => 'boolean',
        'show_scale_bar' => 'boolean',
        'show_speed_limit' => 'boolean',
        'text_size' => 'integer',
        'avoid_tolls' => 'boolean',
        'avoid_highways' => 'boolean',
        'avoid_ferries' => 'boolean',
        'share_location' => 'boolean',
        'store_trip_history' => 'boolean',
        'share_anonymous_data' => 'boolean',
        'notify_trip_started' => 'boolean',
        'notify_driver_nearby' => 'boolean',
        'notify_trip_completed' => 'boolean',
        'notify_traffic_alerts' => 'boolean',
        'notify_sos' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
