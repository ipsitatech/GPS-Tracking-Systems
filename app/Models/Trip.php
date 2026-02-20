<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_name',
        'driver_phone',
        'customer_name',
        'start_lat',
        'start_lng',
        'end_lat',
        'end_lng',
        'current_lat',
        'current_lng',
        'status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function gpsLogs()
    {
        return $this->hasMany(GpsLog::class);
    }
}
