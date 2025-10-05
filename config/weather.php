<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Weather Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the weather microservice integration
    |
    */

    'service_url' => env('WEATHER_SERVICE_URL', 'http://localhost:5000'),
    
    'timeout' => env('WEATHER_SERVICE_TIMEOUT', 30),
    
    'cache_ttl' => [
        'current' => env('WEATHER_CACHE_TTL_CURRENT', 600), // 10 minutes
        'forecast' => env('WEATHER_CACHE_TTL_FORECAST', 1800), // 30 minutes
    ],
    
    'default_units' => env('WEATHER_DEFAULT_UNITS', 'metric'),
    
    'supported_units' => ['metric', 'imperial'],
    
    'rate_limiting' => [
        'enabled' => env('WEATHER_RATE_LIMITING', true),
        'requests_per_minute' => env('WEATHER_RATE_LIMIT', 60),
    ],
];
