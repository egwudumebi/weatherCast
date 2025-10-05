<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'weather_location_id',
        'temperature',
        'feels_like',
        'humidity',
        'pressure',
        'visibility',
        'uv_index',
        'condition_main',
        'condition_description',
        'condition_icon',
        'wind_speed',
        'wind_direction',
        'recorded_at'
    ];

    protected $casts = [
        'temperature' => 'float',
        'feels_like' => 'float',
        'humidity' => 'integer',
        'pressure' => 'integer',
        'visibility' => 'float',
        'uv_index' => 'float',
        'wind_speed' => 'float',
        'wind_direction' => 'integer',
        'recorded_at' => 'datetime'
    ];

    /**
     * Get the location that owns the weather history
     */
    public function weatherLocation()
    {
        return $this->belongsTo(WeatherLocation::class);
    }
}
