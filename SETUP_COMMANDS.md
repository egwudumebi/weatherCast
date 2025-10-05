# 🚀 Quick Setup Commands

## Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- Python 3.11+
- Redis (optional but recommended)

## Quick Start Commands

### 1. Install Dependencies

# Navigate to weather service directory (you're already here)
cd weather_service
py -m venv venv
# Activate virtual environment (Windows command)
venv\Scripts\activate

# Install dependencies (if not already done)
pip install -r requirements.txt

# Start the Python weather service
python run.py
```bash
# Laravel dependencies
composer install

# Node.js dependencies
npm install

# Python dependencies
cd weather_service
python -m venv venv
source venv/bin/activate  # Windows: venv\Scripts\activate
pip install -r requirements.txt
cd ..
```

### 2. Environment Setup

```bash
# Laravel environment
cp .env.example .env
php artisan key:generate

# Python environment
cd weather_service
cp .env.example .env
# Edit .env and add your OpenWeatherMap API key
cd ..
```

### 3. Database Setup

```bash
# Create SQLite database
touch database/database.sqlite

# Run migrations
php artisan migrate
```

### 4. Build Assets

```bash
npm run build
```

### 5. Start Services

```bash
# Terminal 1: Python Weather Service
cd weather_service
source venv/bin/activate
python run.py

# Terminal 2: Laravel Application
php artisan serve

# Terminal 3: Redis (optional)
redis-server
```

### 6. Access Application

Open [http://localhost:8000](http://localhost:8000) in your browser.

## Docker Setup (Alternative)

```bash
# Add API key to environment
echo "OPENWEATHER_API_KEY=your_api_key_here" >> .env

# Start all services
docker-compose up -d

# Run migrations
docker-compose exec laravel php artisan migrate

# Access at http://localhost
```

## Development Commands

### Laravel Commands
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Run tests
php artisan test

# Generate API documentation
php artisan route:list

# Queue processing
php artisan queue:work
```

### Python Commands
```bash
cd weather_service
source venv/bin/activate

# Run with development server
python run.py

# Run with Gunicorn (production)
gunicorn --bind 0.0.0.0:5000 --workers 4 app:app

# Run tests
python -m pytest
```

### Asset Management
```bash
# Development with hot reload
npm run dev

# Production build
npm run build

# Watch for changes
npm run watch
```

## Troubleshooting

### Common Issues

1. **Weather service not responding**
   ```bash
   # Check if service is running
   curl http://localhost:5000/health
   
   # Check logs
   tail -f weather_service/logs/app.log
   ```

2. **Database connection issues**
   ```bash
   # Check database file
   ls -la database/database.sqlite
   
   # Recreate database
   rm database/database.sqlite
   touch database/database.sqlite
   php artisan migrate
   ```

3. **Frontend not loading**
   ```bash
   # Rebuild assets
   npm run build
   
   # Clear Laravel cache
   php artisan view:clear
   ```

4. **API key issues**
   ```bash
   # Verify API key in Python service
   grep OPENWEATHER_API_KEY weather_service/.env
   
   # Test API key
   curl "http://api.openweathermap.org/data/2.5/weather?q=London&appid=YOUR_API_KEY"
   ```

## Production Deployment

### Laravel Optimization
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Python Service
```bash
cd weather_service
source venv/bin/activate

# Install production dependencies
pip install gunicorn

# Run with Gunicorn
gunicorn --bind 0.0.0.0:5000 --workers 4 --timeout 120 app:app
```

### Docker Production
```bash
# Build and start production containers
docker-compose --profile production up -d
```

## Environment Variables Reference

### Laravel (.env)
```env
APP_NAME=WeatherCast
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

WEATHER_SERVICE_URL=http://localhost:5000
WEATHER_SERVICE_TIMEOUT=30
WEATHER_CACHE_TTL_CURRENT=600
WEATHER_CACHE_TTL_FORECAST=1800
WEATHER_DEFAULT_UNITS=metric
WEATHER_RATE_LIMITING=true
WEATHER_RATE_LIMIT=60
```

### Python Service (weather_service/.env)
```env
OPENWEATHER_API_KEY=your_openweather_api_key_here
REDIS_URL=redis://localhost:6379
PORT=5000
DEBUG=False
LOG_LEVEL=INFO
```

## Useful URLs

- **Application**: http://localhost:8000
- **Weather Service Health**: http://localhost:5000/health
- **Laravel Routes**: `php artisan route:list`
- **API Documentation**: Available in DEVELOPMENT_GUIDE.md

## Getting Help

1. Check the [DEVELOPMENT_GUIDE.md](DEVELOPMENT_GUIDE.md) for detailed information
2. Review the [README.md](README.md) for project overview
3. Check logs in `storage/logs/` and `weather_service/logs/`
4. Verify all services are running and accessible
