<?php

namespace App\Http\Controllers;

use App\Models\WeatherLocation;
use App\Models\WeatherHistory;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WeatherController extends Controller
{
    private $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    /**
     * Display the main weather dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $favoriteLocations = collect();
        $recentLocations = collect();
        $initialCity = $request->get('city');

        if ($user) {
            $favoriteLocations = WeatherLocation::where('user_id', $user->id)
                ->favorites()
                ->get();
            
            $recentLocations = WeatherLocation::where('user_id', $user->id)
                ->recent()
                ->get();
        }

        return view('weather.dashboard', compact('favoriteLocations', 'recentLocations', 'initialCity'));
    }

    /**
     * Get current weather for a city
     */
    public function getCurrentWeather(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string|max:255',
            'units' => 'sometimes|in:metric,imperial'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 400);
        }

        $city = $request->input('city');
        $units = $request->input('units', 'metric');

        $result = $this->weatherService->getCurrentWeather($city, $units);

        if ($result['success']) {
            // Save location for authenticated users
            if (Auth::check()) {
                $this->saveLocation($city, $result['data']);
            }

            return response()->json($result);
        }

        return response()->json($result, 503);
    }

    /**
     * Get weather forecast for a city
     */
    public function getWeatherForecast(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city' => 'required|string|max:255',
            'units' => 'sometimes|in:metric,imperial'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 400);
        }

        $city = $request->input('city');
        $units = $request->input('units', 'metric');

        $result = $this->weatherService->getWeatherForecast($city, $units);

        if ($result['success']) {
            return response()->json($result);
        }

        return response()->json($result, 503);
    }

    /**
     * Search for cities
     */
    public function searchCities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2|max:255',
            'limit' => 'sometimes|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 400);
        }

        $query = $request->input('q');
        $limit = $request->input('limit', 5);

        $result = $this->weatherService->searchCities($query, $limit);

        return response()->json($result);
    }

    /**
     * Add location to favorites
     */
    public function addToFavorites(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 400);
        }

        $location = WeatherLocation::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'name' => $request->input('city'),
                'country' => $request->input('country')
            ],
            [
                'state' => $request->input('state', ''),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'is_favorite' => true,
                'last_updated' => now()
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Location added to favorites',
            'location' => $location
        ]);
    }

    /**
     * Remove location from favorites
     */
    public function removeFromFavorites(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'location_id' => 'required|integer|exists:weather_locations,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 400);
        }

        $location = WeatherLocation::where('id', $request->input('location_id'))
            ->where('user_id', Auth::id())
            ->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'error' => 'Location not found'
            ], 404);
        }

        $location->update(['is_favorite' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Location removed from favorites'
        ]);
    }

    /**
     * Get user's favorite locations
     */
    public function getFavorites()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $favorites = WeatherLocation::where('user_id', Auth::id())
            ->favorites()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $favorites
        ]);
    }

    /**
     * Get user's recent locations
     */
    public function getRecentLocations()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'error' => 'Authentication required'
            ], 401);
        }

        $recent = WeatherLocation::where('user_id', Auth::id())
            ->recent()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recent
        ]);
    }

    /**
     * Save location for user
     */
    private function saveLocation(string $city, array $weatherData)
    {
        try {
            WeatherLocation::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'name' => $city
                ],
                [
                    'country' => $weatherData['country'] ?? '',
                    'state' => '',
                    'latitude' => $weatherData['coordinates']['lat'] ?? 0,
                    'longitude' => $weatherData['coordinates']['lon'] ?? 0,
                    'is_favorite' => false,
                    'last_updated' => now()
                ]
            );
        } catch (\Exception $e) {
            \Log::error("Failed to save location: " . $e->getMessage());
        }
    }
}
