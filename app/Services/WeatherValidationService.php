<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class WeatherValidationService
{
    /**
     * Validate city name
     */
    public function validateCityName(string $city): string
    {
        $validator = Validator::make(['city' => $city], [
            'city' => 'required|string|max:255|regex:/^[a-zA-Z\s\-\',.]+$/'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return trim($city);
    }

    /**
     * Validate units parameter
     */
    public function validateUnits(string $units): string
    {
        $validator = Validator::make(['units' => $units], [
            'units' => 'sometimes|in:metric,imperial'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $units ?: config('weather.default_units', 'metric');
    }

    /**
     * Validate coordinates
     */
    public function validateCoordinates(float $latitude, float $longitude): array
    {
        $validator = Validator::make([
            'latitude' => $latitude,
            'longitude' => $longitude
        ], [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return [
            'lat' => round($latitude, 8),
            'lon' => round($longitude, 8)
        ];
    }

    /**
     * Sanitize and validate search query
     */
    public function validateSearchQuery(string $query): string
    {
        $validator = Validator::make(['q' => $query], [
            'q' => 'required|string|min:2|max:255|regex:/^[a-zA-Z0-9\s\-\',.]+$/'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return trim(strip_tags($query));
    }

    /**
     * Validate limit parameter
     */
    public function validateLimit(int $limit): int
    {
        $validator = Validator::make(['limit' => $limit], [
            'limit' => 'sometimes|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $limit ?: 5;
    }
}
