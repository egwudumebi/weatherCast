@extends('layouts.app')

@section('title', 'Weather Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-10 dark:opacity-5 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-10 dark:opacity-5 animate-blob animation-delay-2000"></div>
        <div class="absolute top-40 left-40 w-80 h-80 bg-pink-400 rounded-full mix-blend-multiply filter blur-xl opacity-10 dark:opacity-5 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Hero Section -->
    <div class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16">
            <div class="text-center">
                <h1 class="font-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white mb-4 sm:mb-6">
                    <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-blue-600 bg-clip-text text-transparent">
                        Weather Forecast
                    </span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 mb-6 sm:mb-8 max-w-2xl mx-auto leading-relaxed">
                    Get real-time weather updates and 5-day forecasts for any city worldwide
                </p>
                
                <!-- Enhanced Search Bar -->
                <div class="max-w-lg mx-auto relative mb-6 sm:mb-8">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="city-search" 
                                placeholder="Enter city name..."
                                value="{{ $initialCity ?? '' }}"
                                class="w-full px-4 sm:px-6 py-3 sm:py-4 pl-10 sm:pl-12 pr-16 sm:pr-20 text-base sm:text-lg rounded-2xl border-2 border-gray-200 dark:border-gray-600 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:border-blue-500 focus:ring-0 transition-all duration-300 hover:shadow-lg focus:shadow-xl"
                            >
                            <i class="fas fa-search absolute left-3 sm:left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <button 
                                id="search-btn" 
                                class="absolute right-1 sm:right-2 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-3 sm:px-6 py-1.5 sm:py-2 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 text-sm sm:text-base"
                            >
                                <i class="fas fa-search mr-1 hidden sm:inline"></i>
                                <span class="hidden sm:inline">Search</span>
                                <span class="sm:hidden">🔍</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Search Suggestions -->
                    <div id="search-suggestions" class="absolute top-full left-0 right-0 mt-2 bg-white/95 dark:bg-gray-700/95 backdrop-blur-sm rounded-xl shadow-xl border border-gray-200 dark:border-gray-600 hidden z-20 max-h-60 overflow-y-auto"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 sm:pb-12 lg:pb-16">
        <!-- Quick Access Section -->
        @auth
            <div class="mb-6 sm:mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6">
                    @if($favoriteLocations->count() > 0)
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                            <h3 class="font-display text-lg sm:text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-pink-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-heart text-white text-sm"></i>
                                </div>
                                Favorite Locations
                            </h3>
                            <div class="space-y-2">
                                @foreach($favoriteLocations as $location)
                                    <button 
                                        class="quick-location-btn w-full text-left p-3 rounded-xl bg-gray-50/80 dark:bg-gray-700/80 hover:bg-gradient-to-r hover:from-red-50 hover:to-pink-50 dark:hover:from-gray-600 dark:hover:to-gray-500 transition-all duration-300 transform hover:scale-105 border border-transparent hover:border-red-200 dark:hover:border-red-800"
                                        data-city="{{ $location->name }}, {{ $location->country }}"
                                    >
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $location->name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $location->country }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($recentLocations->count() > 0)
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                            <h3 class="font-display text-lg sm:text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-clock text-white text-sm"></i>
                                </div>
                                Recent Searches
                            </h3>
                            <div class="space-y-2">
                                @foreach($recentLocations as $location)
                                    <button 
                                        class="quick-location-btn w-full text-left p-3 rounded-xl bg-gray-50/80 dark:bg-gray-700/80 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 dark:hover:from-gray-600 dark:hover:to-gray-500 transition-all duration-300 transform hover:scale-105 border border-transparent hover:border-blue-200 dark:hover:border-blue-800"
                                        data-city="{{ $location->name }}, {{ $location->country }}"
                                    >
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $location->name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $location->country }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endauth

        <!-- Weather Display Area -->
        <div id="weather-content" class="space-y-8">
            <!-- Enhanced Current Weather Card -->
            <div id="current-weather" class="hidden">
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-2xl transition-all duration-300">
                    <div class="p-4 sm:p-6 lg:p-8">
                        <div class="flex flex-col lg:flex-row items-center justify-between">
                            <div class="text-center lg:text-left mb-6 lg:mb-0 flex-1">
                                <h2 id="current-city" class="font-display text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mb-2"></h2>
                                <p id="current-date" class="text-sm sm:text-base text-gray-600 dark:text-gray-300 mb-4"></p>
                                <div class="flex items-center justify-center lg:justify-start">
                                    <span id="current-condition" class="text-4xl sm:text-5xl lg:text-6xl mr-3 sm:mr-4"></span>
                                    <div>
                                        <div id="current-temp" class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white"></div>
                                        <div id="current-description" class="text-base sm:text-lg text-gray-600 dark:text-gray-300"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full lg:w-auto">
                                <div class="bg-gray-50/80 dark:bg-gray-700/80 backdrop-blur-sm rounded-2xl p-3 sm:p-4 text-center hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors duration-300">
                                    <i class="fas fa-thermometer-half text-xl sm:text-2xl text-blue-500 mb-2"></i>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Feels Like</div>
                                    <div id="current-feels-like" class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white"></div>
                                </div>
                                
                                <div class="bg-gray-50/80 dark:bg-gray-700/80 backdrop-blur-sm rounded-2xl p-3 sm:p-4 text-center hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors duration-300">
                                    <i class="fas fa-tint text-xl sm:text-2xl text-blue-500 mb-2"></i>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Humidity</div>
                                    <div id="current-humidity" class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white"></div>
                                </div>
                                
                                <div class="bg-gray-50/80 dark:bg-gray-700/80 backdrop-blur-sm rounded-2xl p-3 sm:p-4 text-center hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors duration-300">
                                    <i class="fas fa-wind text-xl sm:text-2xl text-blue-500 mb-2"></i>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Wind</div>
                                    <div id="current-wind" class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white"></div>
                                </div>
                                
                                <div class="bg-gray-50/80 dark:bg-gray-700/80 backdrop-blur-sm rounded-2xl p-3 sm:p-4 text-center hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors duration-300">
                                    <i class="fas fa-eye text-xl sm:text-2xl text-blue-500 mb-2"></i>
                                    <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Visibility</div>
                                    <div id="current-visibility" class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Enhanced Action Buttons -->
                        <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4 mt-6">
                            <button id="add-to-favorites" class="hidden bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition-all duration-300 flex items-center justify-center transform hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-heart mr-2"></i>
                                <span class="hidden sm:inline">Add to Favorites</span>
                                <span class="sm:hidden">Add Favorite</span>
                            </button>
                            <button id="remove-from-favorites" class="hidden bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition-all duration-300 flex items-center justify-center transform hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-heart-broken mr-2"></i>
                                <span class="hidden sm:inline">Remove from Favorites</span>
                                <span class="sm:hidden">Remove</span>
                            </button>
                            <button id="refresh-weather" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition-all duration-300 flex items-center justify-center transform hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-sync-alt mr-2"></i>
                                Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Forecast Cards -->
            <div id="forecast-section" class="hidden">
                <h3 class="font-display text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mb-6 text-center">
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">5-Day Forecast</span>
                </h3>
                <div id="forecast-cards" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 lg:gap-6"></div>
            </div>
        </div>

        <!-- Enhanced Welcome Message -->
        <div id="welcome-message" class="text-center py-8 sm:py-12">
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 hover:shadow-2xl transition-all duration-300">
                <div class="inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full shadow-2xl mb-6 animate-pulse">
                    <i class="fas fa-cloud-sun text-3xl sm:text-4xl text-white"></i>
                </div>
                <h3 class="font-display text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Welcome to WeatherCast
                    </span>
                </h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6 max-w-md mx-auto leading-relaxed">
                    Search for any city to get current weather conditions and detailed forecasts.
                </p>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    <p>Try searching for: "London", "New York", "Tokyo", or "Paris"</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentWeatherData = null;
    let isFavorite = false;

    // Search functionality
    const searchInput = document.getElementById('city-search');
    const searchBtn = document.getElementById('search-btn');
    const searchSuggestions = document.getElementById('search-suggestions');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => {
                searchCities(query);
            }, 300);
        } else {
            searchSuggestions.classList.add('hidden');
        }
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch();
        }
    });

    searchBtn.addEventListener('click', performSearch);

    // Quick location buttons
    document.querySelectorAll('.quick-location-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const city = this.dataset.city;
            searchInput.value = city;
            performSearch();
        });
    });

    async function searchCities(query) {
        try {
            const response = await fetch(`/api/weather/search?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                displaySearchSuggestions(data.data);
            } else {
                searchSuggestions.classList.add('hidden');
            }
        } catch (error) {
            console.error('Search error:', error);
            searchSuggestions.classList.add('hidden');
        }
    }

    function displaySearchSuggestions(cities) {
        searchSuggestions.innerHTML = '';
        
        cities.forEach(city => {
            const suggestion = document.createElement('div');
            suggestion.className = 'p-3 hover:bg-gray-50 dark:hover:bg-gray-600 cursor-pointer border-b border-gray-100 dark:border-gray-600 last:border-b-0';
            suggestion.innerHTML = `
                <div class="font-medium text-gray-900 dark:text-white">${city.name}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">${city.country}${city.state ? ', ' + city.state : ''}</div>
            `;
            
            suggestion.addEventListener('click', function() {
                searchInput.value = `${city.name}, ${city.country}`;
                searchSuggestions.classList.add('hidden');
                performSearch();
            });
            
            searchSuggestions.appendChild(suggestion);
        });
        
        searchSuggestions.classList.remove('hidden');
    }

    async function performSearch() {
        const query = searchInput.value.trim();
        if (!query) return;
        
        searchSuggestions.classList.add('hidden');
        showLoading();
        
        try {
            await Promise.all([
                fetchCurrentWeather(query),
                fetchWeatherForecast(query)
            ]);
        } catch (error) {
            console.error('Search error:', error);
            showToast('Failed to fetch weather data', 'error');
        } finally {
            hideLoading();
        }
    }

    async function fetchCurrentWeather(city) {
        try {
            const response = await fetch(`/api/weather/current?city=${encodeURIComponent(city)}`);
            const data = await response.json();
            
            if (data.success) {
                displayCurrentWeather(data.data);
                currentWeatherData = data.data;
                checkFavoriteStatus();
            } else {
                showToast(data.error || 'Failed to fetch current weather', 'error');
            }
        } catch (error) {
            console.error('Current weather error:', error);
            showToast('Failed to fetch current weather', 'error');
        }
    }

    async function fetchWeatherForecast(city) {
        try {
            const response = await fetch(`/api/weather/forecast?city=${encodeURIComponent(city)}`);
            const data = await response.json();
            
            if (data.success) {
                displayWeatherForecast(data.data);
            } else {
                showToast(data.error || 'Failed to fetch weather forecast', 'error');
            }
        } catch (error) {
            console.error('Forecast error:', error);
            showToast('Failed to fetch weather forecast', 'error');
        }
    }

    function displayCurrentWeather(weather) {
        document.getElementById('current-city').textContent = `${weather.city}, ${weather.country}`;
        document.getElementById('current-date').textContent = new Date(weather.current.timestamp).toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        document.getElementById('current-condition').textContent = weather.current.condition.emoji;
        document.getElementById('current-temp').textContent = `${weather.current.temperature}°C`;
        document.getElementById('current-description').textContent = weather.current.condition.description;
        document.getElementById('current-feels-like').textContent = `${weather.current.feels_like}°C`;
        document.getElementById('current-humidity').textContent = `${weather.current.humidity}%`;
        document.getElementById('current-wind').textContent = `${weather.current.wind.speed} m/s`;
        document.getElementById('current-visibility').textContent = `${weather.current.visibility} km`;
        
        document.getElementById('welcome-message').classList.add('hidden');
        document.getElementById('current-weather').classList.remove('hidden');
    }

    function displayWeatherForecast(forecast) {
        const forecastCards = document.getElementById('forecast-cards');
        forecastCards.innerHTML = '';
        
        forecast.forecast.forEach(day => {
            const card = document.createElement('div');
            card.className = 'bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-200 dark:border-gray-700 text-center hover:shadow-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-1';
            
            const date = new Date(day.date);
            const dayName = date.toLocaleDateString('en-US', { weekday: 'short' });
            const monthDay = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
            
            card.innerHTML = `
                <div class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-2">${dayName}</div>
                <div class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mb-3">${monthDay}</div>
                <div class="text-3xl sm:text-4xl mb-3">${day.condition.emoji}</div>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white">${day.temp_max}°C</span>
                        <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">High</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white">${day.temp_min}°C</span>
                        <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-300">Low</span>
                    </div>
                    <div class="pt-2 border-t border-gray-200 dark:border-gray-600">
                        <div class="text-xs text-gray-500 dark:text-gray-400">Humidity: ${day.humidity_avg}%</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Wind: ${day.wind_avg} m/s</div>
                    </div>
                </div>
            `;
            
            forecastCards.appendChild(card);
        });
        
        document.getElementById('forecast-section').classList.remove('hidden');
    }

    async function checkFavoriteStatus() {
        if (!{{ auth()->check() ? 'true' : 'false' }}) return;
        
        try {
            const response = await fetch('/api/weather/favorites');
            const data = await response.json();
            
            if (data.success) {
                const currentCity = currentWeatherData?.city;
                const currentCountry = currentWeatherData?.country;
                
                isFavorite = data.data.some(loc => 
                    loc.name === currentCity && loc.country === currentCountry
                );
                
                updateFavoriteButtons();
            }
        } catch (error) {
            console.error('Favorite status check error:', error);
        }
    }

    function updateFavoriteButtons() {
        const addBtn = document.getElementById('add-to-favorites');
        const removeBtn = document.getElementById('remove-from-favorites');
        
        if (isFavorite) {
            addBtn.classList.add('hidden');
            removeBtn.classList.remove('hidden');
        } else {
            addBtn.classList.remove('hidden');
            removeBtn.classList.add('hidden');
        }
    }

    // Favorite buttons
    document.getElementById('add-to-favorites').addEventListener('click', async function() {
        if (!{{ auth()->check() ? 'true' : 'false' }}) {
            showToast('Please sign in to add favorites', 'error');
            return;
        }
        
        try {
            const response = await fetch('/api/weather/favorites', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    city: currentWeatherData.city,
                    country: currentWeatherData.country,
                    latitude: currentWeatherData.coordinates.lat,
                    longitude: currentWeatherData.coordinates.lon
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                isFavorite = true;
                updateFavoriteButtons();
                showToast('Added to favorites', 'success');
            } else {
                showToast(data.error || 'Failed to add to favorites', 'error');
            }
        } catch (error) {
            console.error('Add favorite error:', error);
            showToast('Failed to add to favorites', 'error');
        }
    });

    document.getElementById('remove-from-favorites').addEventListener('click', async function() {
        try {
            // Find the location ID first
            const response = await fetch('/api/weather/favorites');
            const data = await response.json();
            
            if (data.success) {
                const location = data.data.find(loc => 
                    loc.name === currentWeatherData.city && loc.country === currentWeatherData.country
                );
                
                if (location) {
                    const deleteResponse = await fetch('/api/weather/favorites', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            location_id: location.id
                        })
                    });
                    
                    const deleteData = await deleteResponse.json();
                    
                    if (deleteData.success) {
                        isFavorite = false;
                        updateFavoriteButtons();
                        showToast('Removed from favorites', 'success');
                    } else {
                        showToast(deleteData.error || 'Failed to remove from favorites', 'error');
                    }
                }
            }
        } catch (error) {
            console.error('Remove favorite error:', error);
            showToast('Failed to remove from favorites', 'error');
        }
    });

    // Refresh button
    document.getElementById('refresh-weather').addEventListener('click', function() {
        if (currentWeatherData) {
            performSearch();
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
            searchSuggestions.classList.add('hidden');
        }
    });

    // Auto-search if there's an initial city
    @if(isset($initialCity) && $initialCity)
        performSearch();
    @endif
});
</script>
@endpush
@endsection
