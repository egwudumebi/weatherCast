<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\HomeController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', [WeatherController::class, 'index'])->name('weather.dashboard');

// Weather API routes
Route::prefix('api/weather')->group(function () {
    Route::get('/current', [WeatherController::class, 'getCurrentWeather'])->name('weather.current');
    Route::get('/forecast', [WeatherController::class, 'getWeatherForecast'])->name('weather.forecast');
    Route::get('/search', [WeatherController::class, 'searchCities'])->name('weather.search');
    
    // Authenticated routes
    Route::middleware('auth')->group(function () {
        Route::post('/favorites', [WeatherController::class, 'addToFavorites'])->name('weather.favorites.add');
        Route::delete('/favorites', [WeatherController::class, 'removeFromFavorites'])->name('weather.favorites.remove');
        Route::get('/favorites', [WeatherController::class, 'getFavorites'])->name('weather.favorites.get');
        Route::get('/recent', [WeatherController::class, 'getRecentLocations'])->name('weather.recent');
    });
});

// Authentication routes (custom implementation)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Illuminate\Http\Request $request) {
    Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/home', [HomeController::class, 'index'])->name('home');
