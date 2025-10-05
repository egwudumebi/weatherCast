<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeatherLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'state',
        'latitude',
        'longitude',
        'user_id',
        'is_favorite',
        'last_updated'
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_favorite' => 'boolean',
        'last_updated' => 'datetime'
    ];

    /**
     * Get the user that owns the location
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get weather history for this location
     */
    public function weatherHistory(): HasMany
    {
        return $this->hasMany(WeatherHistory::class);
    }

    /**
     * Scope for favorite locations
     */
    public function scopeFavorites($query)
    {
        return $query->where('is_favorite', true);
    }

    /**
     * Scope for recent locations
     */
    public function scopeRecent($query, $limit = 5)
    {
        return $query->orderBy('last_updated', 'desc')->limit($limit);
    }
}
