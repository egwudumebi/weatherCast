# 🌤️ WeatherCast - Modern Weather Forecast Application

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![Python](https://img.shields.io/badge/Python-3.11+-blue.svg)](https://python.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4.x-38B2AC.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A modern, full-stack weather forecast application built with **Laravel** and **Python Flask**. Features real-time weather data, 5-day forecasts, user favorites, and a beautiful responsive UI with dark/light mode support.

## ✨ Features

- 🌡️ **Real-time Weather Data** - Current conditions and detailed forecasts
- 🔍 **Smart City Search** - Auto-complete with global city database
- ❤️ **Favorites System** - Save and manage favorite locations
- 📱 **Responsive Design** - Beautiful UI that works on all devices
- 🌙 **Dark/Light Mode** - Toggle between themes with system preference detection
- 🚀 **High Performance** - Redis caching and optimized API responses
- 🔒 **Secure** - Rate limiting, input validation, and security headers
- 🐳 **Docker Ready** - Complete containerization setup
- 📊 **Analytics Ready** - Comprehensive logging and monitoring

## 🏗️ Architecture

```
┌─────────────────┐    HTTP     ┌──────────────────┐    HTTP     ┌─────────────────┐
│   Laravel App   │ ──────────► │ Python Service   │ ──────────► │ OpenWeatherMap  │
│   (Frontend +   │             │ (Weather Data    │             │     API         │
│   Backend API)  │ ◄────────── │  Processing)     │ ◄────────── │                 │
└─────────────────┘             └──────────────────┘             └─────────────────┘
         │
         │
    ┌────▼────┐
    │  Redis  │
    │ (Cache) │
    └─────────┘
```

## 🚀 Quick Start

### Option 1: Automated Setup (Recommended)

**Linux/Mac:**
```bash
chmod +x setup.sh
./setup.sh
```

**Windows:**
```cmd
setup.bat
```

### Option 2: Manual Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd weatherForecastApp
   ```

2. **Setup Laravel**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   npm run build
   ```

3. **Setup Python Service**
   ```bash
   cd weather_service
   python -m venv venv
   source venv/bin/activate  # Windows: venv\Scripts\activate
   pip install -r requirements.txt
   cp .env.example .env
   ```

4. **Configure API Key**
   - Get your free API key from [OpenWeatherMap](https://openweathermap.org/api)
   - Add it to `weather_service/.env`

5. **Start Services**
   ```bash
   # Terminal 1: Python Service
   cd weather_service
   source venv/bin/activate
   python run.py

   # Terminal 2: Laravel App
   php artisan serve
   ```

6. **Visit the Application**
   Open [http://localhost:8000](http://localhost:8000) in your browser

### Option 3: Docker Setup

```bash
# Add your OpenWeatherMap API key to .env
echo "OPENWEATHER_API_KEY=your_api_key_here" >> .env

# Start all services
docker-compose up -d

# Run migrations
docker-compose exec laravel php artisan migrate

# Visit http://localhost
```

## 🛠️ Tech Stack

### Backend
- **Laravel 12** - PHP web framework
- **Python Flask** - Microservice for weather data processing
- **MySQL/SQLite** - Database
- **Redis** - Caching and rate limiting
- **Guzzle HTTP** - HTTP client for API communication

### Frontend
- **Blade Templates** - Server-side templating
- **Tailwind CSS 4** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **Font Awesome** - Icons
- **Inter & Poppins** - Modern typography

### DevOps
- **Docker & Docker Compose** - Containerization
- **Nginx** - Reverse proxy and load balancer
- **Gunicorn** - Python WSGI server

## 📁 Project Structure

```
weatherForecastApp/
├── app/                          # Laravel application logic
│   ├── Http/Controllers/         # API controllers
│   ├── Models/                   # Eloquent models
│   ├── Services/                 # Business logic services
│   └── Providers/                # Service providers
├── resources/
│   ├── views/                    # Blade templates
│   └── css/                      # Tailwind CSS styles
├── weather_service/              # Python microservice
│   ├── app.py                    # Flask application
│   ├── config.py                 # Configuration
│   ├── security.py               # Security utilities
│   └── requirements.txt          # Python dependencies
├── database/migrations/          # Database migrations
├── routes/                       # Application routes
└── docker-compose.yml           # Docker configuration
```

## 🔌 API Documentation

### Laravel API Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| `GET` | `/api/weather/current` | Get current weather | No |
| `GET` | `/api/weather/forecast` | Get 5-day forecast | No |
| `GET` | `/api/weather/search` | Search cities | No |
| `POST` | `/api/weather/favorites` | Add to favorites | Yes |
| `DELETE` | `/api/weather/favorites` | Remove from favorites | Yes |
| `GET` | `/api/weather/favorites` | Get favorites | Yes |
| `GET` | `/api/weather/recent` | Get recent searches | Yes |

### Python Service Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/health` | Health check |
| `GET` | `/weather/current` | Current weather data |
| `GET` | `/weather/forecast` | Weather forecast data |
| `GET` | `/weather/search` | City search |

## 🎨 UI Screenshots

### Dashboard
- Clean, modern interface with gradient backgrounds
- Real-time weather cards with animated icons
- Responsive design that works on all devices

### Features
- Smart search with auto-complete suggestions
- Dark/light mode toggle with smooth transitions
- Interactive weather cards with detailed information
- Favorites management for authenticated users

## 🔧 Configuration

### Environment Variables

#### Laravel (.env)
```env
WEATHER_SERVICE_URL=http://localhost:5000
WEATHER_SERVICE_TIMEOUT=30
WEATHER_CACHE_TTL_CURRENT=600
WEATHER_CACHE_TTL_FORECAST=1800
WEATHER_DEFAULT_UNITS=metric
WEATHER_RATE_LIMITING=true
WEATHER_RATE_LIMIT=60
```

#### Python Service (weather_service/.env)
```env
OPENWEATHER_API_KEY=your_openweather_api_key_here
REDIS_URL=redis://localhost:6379
PORT=5000
DEBUG=False
LOG_LEVEL=INFO
```

## 🧪 Testing

```bash
# Laravel tests
php artisan test

# Python tests
cd weather_service
python -m pytest

# With coverage
php artisan test --coverage
pytest --cov=app
```

## 🚀 Deployment

### Production Setup

1. **Configure Environment**
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize Laravel**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

3. **Deploy with Docker**
   ```bash
   docker-compose --profile production up -d
   ```

## 📊 Performance

- **Caching**: Redis-based caching with configurable TTL
- **Rate Limiting**: API rate limiting to prevent abuse
- **Optimization**: Database indexing and query optimization
- **Compression**: Gzip compression for all responses
- **CDN Ready**: Static asset optimization for CDN delivery

## 🔒 Security

- **Input Validation**: Comprehensive data validation
- **Rate Limiting**: API request throttling
- **CSRF Protection**: Cross-site request forgery prevention
- **XSS Protection**: Output escaping and sanitization
- **Security Headers**: Comprehensive security headers
- **Error Handling**: Secure error handling without information leakage

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

- 📚 [Development Guide](DEVELOPMENT_GUIDE.md) - Comprehensive setup and development guide
- 🐛 [Issues](https://github.com/your-repo/issues) - Report bugs and request features
- 💬 [Discussions](https://github.com/your-repo/discussions) - Community discussions

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework for web artisans
- [OpenWeatherMap](https://openweathermap.org) - Weather data API
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Flask](https://flask.palletsprojects.com) - Python microframework

---

**Built with ❤️ for weather enthusiasts everywhere! 🌤️**