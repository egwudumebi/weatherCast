@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute top-40 left-40 w-80 h-80 bg-pink-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Floating Weather Icons -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 text-4xl opacity-10 animate-float">☀️</div>
        <div class="absolute top-32 right-20 text-3xl opacity-10 animate-float animation-delay-1000">⛅</div>
        <div class="absolute bottom-32 left-20 text-3xl opacity-10 animate-float animation-delay-2000">🌧️</div>
        <div class="absolute bottom-20 right-10 text-4xl opacity-10 animate-float animation-delay-3000">❄️</div>
        <div class="absolute top-1/2 left-1/4 text-2xl opacity-10 animate-float animation-delay-4000">🌈</div>
        <div class="absolute top-1/3 right-1/3 text-2xl opacity-10 animate-float animation-delay-5000">⚡</div>
    </div>

    <!-- Hero Section -->
    <div class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="text-center">
                <!-- Logo Animation -->
                <div class="mb-8 animate-fade-in-up">
                    <div class="inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 lg:w-28 lg:h-28 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full shadow-2xl mb-4 animate-pulse">
                        <i class="fas fa-cloud-sun text-3xl sm:text-4xl lg:text-5xl text-white"></i>
                    </div>
                </div>

                <h1 class="font-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 dark:text-white mb-6 animate-fade-in-up animation-delay-200">
                    <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-blue-600 bg-clip-text text-transparent animate-gradient">
                        WeatherCast
                    </span>
                </h1>
                
                <p class="text-lg sm:text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto leading-relaxed animate-fade-in-up animation-delay-400">
                    Get real-time weather updates and detailed forecasts for any city worldwide. 
                    <span class="text-blue-600 dark:text-blue-400 font-semibold">Beautiful</span>, 
                    <span class="text-purple-600 dark:text-purple-400 font-semibold">responsive</span>, and 
                    <span class="text-pink-600 dark:text-pink-400 font-semibold">always up-to-date</span>.
                </p>
                
                <!-- Enhanced Search Bar -->
                <div class="max-w-lg mx-auto relative mb-12 animate-fade-in-up animation-delay-600">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="city-search" 
                                placeholder="Enter city name..."
                                class="w-full px-6 py-4 pl-12 pr-20 text-lg rounded-2xl border-2 border-gray-200 dark:border-gray-600 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:border-blue-500 focus:ring-0 transition-all duration-300 hover:shadow-lg focus:shadow-xl"
                            >
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 transition-colors duration-200"></i>
                            <button 
                                id="search-btn" 
                                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-2 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105"
                            >
                                <i class="fas fa-search mr-1"></i>
                                Search
                            </button>
                        </div>
                    </div>
                    
                    <!-- Search Suggestions -->
                    <div id="search-suggestions" class="absolute top-full left-0 right-0 mt-2 bg-white/95 dark:bg-gray-700/95 backdrop-blur-sm rounded-xl shadow-xl border border-gray-200 dark:border-gray-600 hidden z-20 max-h-60 overflow-y-auto"></div>
                </div>

                <!-- Enhanced Call to Action -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-800">
                    <a href="{{ route('weather.dashboard') }}" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl blur opacity-0 group-hover:opacity-50 transition duration-300"></div>
                        <i class="fas fa-cloud-sun mr-2"></i>
                        Go to Dashboard
                        <i class="fas fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="group inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-gray-700 dark:text-gray-300 bg-white/80 dark:bg-gray-700/80 backdrop-blur-sm rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 border border-gray-200 dark:border-gray-600">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Sign In
                            <i class="fas fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Features Section -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="text-center mb-16 lg:mb-20">
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-6">
                <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                    Why Choose WeatherCast?
                </span>
            </h2>
            <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Experience the most accurate and beautiful weather forecasting platform with cutting-edge technology
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <!-- Feature 1 -->
            <div class="group relative bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl p-6 lg:p-8 shadow-lg hover:shadow-2xl border border-gray-200 dark:border-gray-700 text-center transition-all duration-500 transform hover:scale-105 hover:-translate-y-2">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-3xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex items-center justify-center w-16 h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mb-6 shadow-lg group-hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-bolt text-2xl lg:text-3xl text-white"></i>
                    </div>
                    <h3 class="font-display text-xl lg:text-2xl font-semibold text-gray-900 dark:text-white mb-4">
                        Real-time Data
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Get instant weather updates with data refreshed every 10 minutes from trusted meteorological sources.
                    </p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="group relative bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl p-6 lg:p-8 shadow-lg hover:shadow-2xl border border-gray-200 dark:border-gray-700 text-center transition-all duration-500 transform hover:scale-105 hover:-translate-y-2">
                <div class="absolute -inset-1 bg-gradient-to-r from-purple-500 to-pink-600 rounded-3xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex items-center justify-center w-16 h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl mb-6 shadow-lg group-hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-mobile-alt text-2xl lg:text-3xl text-white"></i>
                    </div>
                    <h3 class="font-display text-xl lg:text-2xl font-semibold text-gray-900 dark:text-white mb-4">
                        Responsive Design
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Beautiful interface that works perfectly on desktop, tablet, and mobile devices with adaptive layouts.
                    </p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="group relative bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl p-6 lg:p-8 shadow-lg hover:shadow-2xl border border-gray-200 dark:border-gray-700 text-center transition-all duration-500 transform hover:scale-105 hover:-translate-y-2 sm:col-span-2 lg:col-span-1">
                <div class="absolute -inset-1 bg-gradient-to-r from-pink-500 to-red-600 rounded-3xl blur opacity-0 group-hover:opacity-20 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex items-center justify-center w-16 h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-pink-500 to-red-600 rounded-2xl mb-6 shadow-lg group-hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-heart text-2xl lg:text-3xl text-white"></i>
                    </div>
                    <h3 class="font-display text-xl lg:text-2xl font-semibold text-gray-900 dark:text-white mb-4">
                        Personal Favorites
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Save your favorite locations and access them quickly from your personal dashboard with one-click access.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Quick Search Examples -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="text-center mb-12 lg:mb-16">
            <h3 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-6">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Try These Popular Cities
                </span>
            </h3>
            <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Click on any city to get instant weather information and beautiful forecasts
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4 lg:gap-6">
            @foreach([
                ['London', '🇬🇧'],
                ['New York', '🇺🇸'],
                ['Tokyo', '🇯🇵'],
                ['Paris', '🇫🇷'],
                ['Sydney', '🇦🇺'],
                ['Dubai', '🇦🇪'],
                ['Mumbai', '🇮🇳'],
                ['Los Angeles', '🇺🇸'],
                ['Berlin', '🇩🇪'],
                ['Rome', '🇮🇹'],
                ['Barcelona', '🇪🇸'],
                ['Singapore', '🇸🇬']
            ] as $cityData)
                <button 
                    class="group popular-city-btn bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm hover:bg-gradient-to-br hover:from-blue-50 hover:to-purple-50 dark:hover:from-gray-700 dark:hover:to-gray-600 rounded-2xl p-4 sm:p-6 shadow-lg hover:shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 text-center"
                    data-city="{{ $cityData[0] }}"
                >
                    <div class="text-2xl sm:text-3xl mb-2 group-hover:scale-110 transition-transform duration-300">{{ $cityData[1] }}</div>
                    <div class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">{{ $cityData[0] }}</div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Stats Section -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl p-8 lg:p-12 shadow-xl border border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 text-center">
                <div class="group">
                    <div class="text-3xl lg:text-4xl font-bold text-blue-600 dark:text-blue-400 mb-2 group-hover:scale-110 transition-transform duration-300">200+</div>
                    <div class="text-gray-600 dark:text-gray-300 font-medium">Cities Worldwide</div>
                </div>
                <div class="group">
                    <div class="text-3xl lg:text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2 group-hover:scale-110 transition-transform duration-300">24/7</div>
                    <div class="text-gray-600 dark:text-gray-300 font-medium">Real-time Updates</div>
                </div>
                <div class="group">
                    <div class="text-3xl lg:text-4xl font-bold text-pink-600 dark:text-pink-400 mb-2 group-hover:scale-110 transition-transform duration-300">5-Day</div>
                    <div class="text-gray-600 dark:text-gray-300 font-medium">Forecast Accuracy</div>
                </div>
                <div class="group">
                    <div class="text-3xl lg:text-4xl font-bold text-green-600 dark:text-green-400 mb-2 group-hover:scale-110 transition-transform duration-300">100%</div>
                    <div class="text-gray-600 dark:text-gray-300 font-medium">Free to Use</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('city-search');
    const searchBtn = document.getElementById('search-btn');
    const searchSuggestions = document.getElementById('search-suggestions');
    let searchTimeout;

    // Search functionality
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

    // Popular city buttons
    document.querySelectorAll('.popular-city-btn').forEach(btn => {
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
        
        // Redirect to dashboard with search query
        window.location.href = `{{ route('weather.dashboard') }}?city=${encodeURIComponent(query)}`;
    }

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
            searchSuggestions.classList.add('hidden');
        }
    });

    // Check for city parameter in URL
    const urlParams = new URLSearchParams(window.location.search);
    const cityParam = urlParams.get('city');
    if (cityParam) {
        searchInput.value = cityParam;
        performSearch();
    }
});
</script>
@endpush
@endsection