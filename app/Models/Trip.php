<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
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
        'share_token',
        'started_at',
        'completed_at',
    ];

    /** Generate and save a unique share token */
    public function generateShareToken(): string
    {
        $token = bin2hex(random_bytes(16)); // 32-char hex
        $this->update(['share_token' => $token]);
        return $token;
    }

    /** Revoke the share token */
    public function revokeShareToken(): void
    {
        $this->update(['share_token' => null]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function gpsLogs()
    {
        return $this->hasMany(GpsLog::class);
    }
}
