from flask import Flask, request, jsonify
from flask_cors import CORS
import requests
import os
import redis
import json
from datetime import datetime, timedelta
from functools import wraps
import time
import logging
from dotenv import load_dotenv

# Load environment variables from .env file
load_dotenv()

app = Flask(__name__)
CORS(app)

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Configuration
OPENWEATHER_API_KEY = os.getenv('OPENWEATHER_API_KEY', 'your_api_key_here')
OPENWEATHER_BASE_URL = 'https://api.openweathermap.org/data/2.5'
REDIS_URL = os.getenv('REDIS_URL', 'redis://localhost:6379')

# Rate limiting configuration
RATE_LIMIT_REQUESTS = 60  # requests per minute
RATE_LIMIT_WINDOW = 60  # seconds

# Initialize Redis for caching and rate limiting
try:
    redis_client = redis.from_url(REDIS_URL, decode_responses=True)
    redis_client.ping()
    logger.info("Redis connection established")
except Exception as e:
    logger.warning(f"Redis connection failed: {e}")
    redis_client = None

def rate_limit(f):
    """Rate limiting decorator"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if not redis_client:
            return f(*args, **kwargs)
        
        client_ip = request.remote_addr
        current_time = int(time.time())
        window_start = current_time - RATE_LIMIT_WINDOW
        
        # Clean old entries
        redis_client.zremrangebyscore(f"rate_limit:{client_ip}", 0, window_start)
        
        # Count current requests
        current_requests = redis_client.zcard(f"rate_limit:{client_ip}")
        
        if current_requests >= RATE_LIMIT_REQUESTS:
            return jsonify({
                'error': 'Rate limit exceeded',
                'message': f'Maximum {RATE_LIMIT_REQUESTS} requests per minute allowed'
            }), 429
        
        # Add current request
        redis_client.zadd(f"rate_limit:{client_ip}", {str(current_time): current_time})
        redis_client.expire(f"rate_limit:{client_ip}", RATE_LIMIT_WINDOW)
        
        return f(*args, **kwargs)
    return decorated_function

def cache_key(city, units='metric'):
    """Generate cache key for weather data"""
    return f"weather:{city.lower()}:{units}"

def celsius_to_fahrenheit(celsius):
    """Convert Celsius to Fahrenheit"""
    return (celsius * 9/5) + 32

def kelvin_to_celsius(kelvin):
    """Convert Kelvin to Celsius"""
    return kelvin - 273.15

def kelvin_to_fahrenheit(kelvin):
    """Convert Kelvin to Fahrenheit"""
    celsius = kelvin_to_celsius(kelvin)
    return celsius_to_fahrenheit(celsius)

def get_weather_icon(condition_code, is_day=True):
    """Map weather condition codes to icons"""
    icons = {
        '01': '☀️' if is_day else '🌙',  # clear sky
        '02': '⛅',  # few clouds
        '03': '☁️',  # scattered clouds
        '04': '☁️',  # broken clouds
        '09': '🌧️',  # shower rain
        '10': '🌦️',  # rain
        '11': '⛈️',  # thunderstorm
        '13': '❄️',  # snow
        '50': '🌫️',  # mist
    }
    return icons.get(condition_code[:2], '🌤️')

def process_weather_data(data, units='metric'):
    """Process and optimize weather data"""
    processed = {
        'city': data['name'],
        'country': data['sys']['country'],
        'coordinates': {
            'lat': data['coord']['lat'],
            'lon': data['coord']['lon']
        },
        'current': {
            'temperature': round(data['main']['temp'], 1),
            'feels_like': round(data['main']['feels_like'], 1),
            'humidity': data['main']['humidity'],
            'pressure': data['main']['pressure'],
            'visibility': data.get('visibility', 0) / 1000,  # Convert to km
            'uv_index': data.get('uvi', 0),
            'condition': {
                'main': data['weather'][0]['main'],
                'description': data['weather'][0]['description'].title(),
                'icon': data['weather'][0]['icon'],
                'emoji': get_weather_icon(data['weather'][0]['icon'])
            },
            'wind': {
                'speed': data['wind']['speed'],
                'direction': data['wind'].get('deg', 0)
            },
            'timestamp': datetime.now().isoformat()
        }
    }
    
    # Add temperature conversion if needed
    if units == 'metric':
        processed['current']['temperature_f'] = round(celsius_to_fahrenheit(data['main']['temp']), 1)
        processed['current']['feels_like_f'] = round(celsius_to_fahrenheit(data['main']['feels_like']), 1)
    else:
        processed['current']['temperature_c'] = round((data['main']['temp'] - 32) * 5/9, 1)
        processed['current']['feels_like_c'] = round((data['main']['feels_like'] - 32) * 5/9, 1)
    
    return processed

@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'timestamp': datetime.now().isoformat(),
        'service': 'weather-microservice'
    })

@app.route('/weather/current', methods=['GET'])
@rate_limit
def get_current_weather():
    """Get current weather for a city"""
    try:
        city = request.args.get('city')
        units = request.args.get('units', 'metric')
        
        if not city:
            return jsonify({'error': 'City parameter is required'}), 400
        
        # Check cache first
        cache_key_str = cache_key(city, units)
        if redis_client:
            cached_data = redis_client.get(cache_key_str)
            if cached_data:
                logger.info(f"Cache hit for {city}")
                return jsonify(json.loads(cached_data))
        
        # Fetch from OpenWeatherMap API
        url = f"{OPENWEATHER_BASE_URL}/weather"
        params = {
            'q': city,
            'appid': OPENWEATHER_API_KEY,
            'units': units
        }
        
        response = requests.get(url, params=params, timeout=10)
        response.raise_for_status()
        
        weather_data = response.json()
        processed_data = process_weather_data(weather_data, units)
        
        # Cache the result for 10 minutes
        if redis_client:
            redis_client.setex(cache_key_str, 600, json.dumps(processed_data))
            logger.info(f"Data cached for {city}")
        
        return jsonify(processed_data)
        
    except requests.exceptions.RequestException as e:
        logger.error(f"API request failed: {e}")
        return jsonify({'error': 'Weather service unavailable'}), 503
    except Exception as e:
        logger.error(f"Unexpected error: {e}")
        return jsonify({'error': 'Internal server error'}), 500

@app.route('/weather/forecast', methods=['GET'])
@rate_limit
def get_weather_forecast():
    """Get 5-day weather forecast for a city"""
    try:
        city = request.args.get('city')
        units = request.args.get('units', 'metric')
        
        if not city:
            return jsonify({'error': 'City parameter is required'}), 400
        
        # Check cache first
        cache_key_str = f"forecast:{city.lower()}:{units}"
        if redis_client:
            cached_data = redis_client.get(cache_key_str)
            if cached_data:
                logger.info(f"Forecast cache hit for {city}")
                return jsonify(json.loads(cached_data))
        
        # Fetch from OpenWeatherMap API
        url = f"{OPENWEATHER_BASE_URL}/forecast"
        params = {
            'q': city,
            'appid': OPENWEATHER_API_KEY,
            'units': units
        }
        
        response = requests.get(url, params=params, timeout=10)
        response.raise_for_status()
        
        forecast_data = response.json()
        
        # Process forecast data
        processed_forecast = {
            'city': forecast_data['city']['name'],
            'country': forecast_data['city']['country'],
            'coordinates': {
                'lat': forecast_data['city']['coord']['lat'],
                'lon': forecast_data['city']['coord']['lon']
            },
            'forecast': []
        }
        
        # Group forecasts by date
        daily_forecasts = {}
        for item in forecast_data['list']:
            date = datetime.fromtimestamp(item['dt']).date()
            if date not in daily_forecasts:
                daily_forecasts[date] = []
            daily_forecasts[date].append(item)
        
        # Process each day
        for date, forecasts in list(daily_forecasts.items())[:5]:  # Limit to 5 days
            day_data = {
                'date': date.isoformat(),
                'day_name': date.strftime('%A'),
                'temperatures': [],
                'conditions': [],
                'humidity': [],
                'wind_speed': []
            }
            
            for forecast in forecasts:
                day_data['temperatures'].append(forecast['main']['temp'])
                day_data['conditions'].append(forecast['weather'][0]['icon'])
                day_data['humidity'].append(forecast['main']['humidity'])
                day_data['wind_speed'].append(forecast['wind']['speed'])
            
            # Calculate daily averages and extremes
            day_data['temp_min'] = round(min(day_data['temperatures']), 1)
            day_data['temp_max'] = round(max(day_data['temperatures']), 1)
            day_data['temp_avg'] = round(sum(day_data['temperatures']) / len(day_data['temperatures']), 1)
            day_data['humidity_avg'] = round(sum(day_data['humidity']) / len(day_data['humidity']), 1)
            day_data['wind_avg'] = round(sum(day_data['wind_speed']) / len(day_data['wind_speed']), 1)
            
            # Most common condition for the day
            condition_counts = {}
            for condition in day_data['conditions']:
                condition_counts[condition] = condition_counts.get(condition, 0) + 1
            most_common_condition = max(condition_counts, key=condition_counts.get)
            
            day_data['condition'] = {
                'icon': most_common_condition,
                'emoji': get_weather_icon(most_common_condition)
            }
            
            # Clean up temporary data
            del day_data['temperatures']
            del day_data['conditions']
            del day_data['humidity']
            del day_data['wind_speed']
            
            processed_forecast['forecast'].append(day_data)
        
        # Cache the result for 30 minutes
        if redis_client:
            redis_client.setex(cache_key_str, 1800, json.dumps(processed_forecast))
            logger.info(f"Forecast data cached for {city}")
        
        return jsonify(processed_forecast)
        
    except requests.exceptions.RequestException as e:
        logger.error(f"Forecast API request failed: {e}")
        return jsonify({'error': 'Weather forecast service unavailable'}), 503
    except Exception as e:
        logger.error(f"Unexpected forecast error: {e}")
        return jsonify({'error': 'Internal server error'}), 500

@app.route('/weather/search', methods=['GET'])
def search_cities():
    """Search for cities by name"""
    try:
        query = request.args.get('q', '')
        limit = int(request.args.get('limit', 5))
        
        if len(query) < 2:
            return jsonify({'error': 'Query must be at least 2 characters long'}), 400
        
        # Use OpenWeatherMap's geocoding API
        url = f"{OPENWEATHER_BASE_URL}/find"
        params = {
            'q': query,
            'appid': OPENWEATHER_API_KEY,
            'limit': limit
        }
        
        response = requests.get(url, params=params, timeout=10)
        response.raise_for_status()
        
        cities = response.json()
        
        # Process city data
        processed_cities = []
        for city in cities.get('list', []):
            processed_cities.append({
                'name': city['name'],
                'country': city['sys']['country'],
                'state': city.get('state', ''),
                'coordinates': {
                    'lat': city['coord']['lat'],
                    'lon': city['coord']['lon']
                }
            })
        
        return jsonify({'cities': processed_cities})
        
    except requests.exceptions.RequestException as e:
        logger.error(f"City search API request failed: {e}")
        return jsonify({'error': 'City search service unavailable'}), 503
    except Exception as e:
        logger.error(f"Unexpected search error: {e}")
        return jsonify({'error': 'Internal server error'}), 500

if __name__ == '__main__':
    port = int(os.getenv('PORT', 5000))
    debug = os.getenv('DEBUG', 'False').lower() == 'true'
    app.run(host='0.0.0.0', port=port, debug=debug)
