<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geofence extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'center_lat',
        'center_lng',
        'radius_meters',
        'color',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'center_lat' => 'float',
        'center_lng' => 'float',
        'radius_meters' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
