<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'connect_timeout' => 10,
        ]);
        
        $this->baseUrl = config('weather.service_url', 'http://localhost:5000');
    }

    /**
     * Get current weather for a city
     */
    public function getCurrentWeather(string $city, string $units = 'metric'): array
    {
        $cacheKey = "weather:current:{$city}:{$units}";
        
        return Cache::remember($cacheKey, 600, function () use ($city, $units) {
            try {
                $response = $this->client->get("{$this->baseUrl}/weather/current", [
                    'query' => [
                        'city' => $city,
                        'units' => $units
                    ]
                ]);

                $data = json_decode($response->getBody()->getContents(), true);
                
                Log::info("Weather data fetched for city: {$city}");
                
                return [
                    'success' => true,
                    'data' => $data
                ];
                
            } catch (RequestException $e) {
                Log::error("Weather API request failed: " . $e->getMessage());
                
                return [
                    'success' => false,
                    'error' => 'Weather service temporarily unavailable',
                    'message' => 'Please try again later'
                ];
            }
        });
    }

    /**
     * Get weather forecast for a city
     */
    public function getWeatherForecast(string $city, string $units = 'metric'): array
    {
        $cacheKey = "weather:forecast:{$city}:{$units}";
        
        return Cache::remember($cacheKey, 1800, function () use ($city, $units) {
            try {
                $response = $this->client->get("{$this->baseUrl}/weather/forecast", [
                    'query' => [
                        'city' => $city,
                        'units' => $units
                    ]
                ]);

                $data = json_decode($response->getBody()->getContents(), true);
                
                Log::info("Weather forecast fetched for city: {$city}");
                
                return [
                    'success' => true,
                    'data' => $data
                ];
                
            } catch (RequestException $e) {
                Log::error("Weather forecast API request failed: " . $e->getMessage());
                
                return [
                    'success' => false,
                    'error' => 'Weather forecast service temporarily unavailable',
                    'message' => 'Please try again later'
                ];
            }
        });
    }

    /**
     * Search for cities
     */
    public function searchCities(string $query, int $limit = 5): array
    {
        try {
            $response = $this->client->get("{$this->baseUrl}/weather/search", [
                'query' => [
                    'q' => $query,
                    'limit' => $limit
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            
            return [
                'success' => true,
                'data' => $data['cities'] ?? []
            ];
            
        } catch (RequestException $e) {
            Log::error("City search API request failed: " . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'City search service temporarily unavailable',
                'data' => []
            ];
        }
    }

    /**
     * Check if weather service is healthy
     */
    public function healthCheck(): array
    {
        try {
            $response = $this->client->get("{$this->baseUrl}/health", [
                'timeout' => 5
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            
            return [
                'success' => true,
                'data' => $data
            ];
            
        } catch (RequestException $e) {
            return [
                'success' => false,
                'error' => 'Weather service is not responding'
            ];
        }
    }

    /**
     * Clear weather cache for a specific city
     */
    public function clearCache(string $city, string $units = 'metric'): void
    {
        Cache::forget("weather:current:{$city}:{$units}");
        Cache::forget("weather:forecast:{$city}:{$units}");
        
        Log::info("Weather cache cleared for city: {$city}");
    }
}
