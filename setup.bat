@echo off
setlocal enabledelayedexpansion

REM Weather Forecast Application Setup Script for Windows
REM This script sets up the complete development environment

echo 🌤️  Weather Forecast Application Setup
echo ======================================

REM Check if command exists
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not installed. Please install PHP 8.2 or higher.
    pause
    exit /b 1
)

where composer >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] Composer is not installed. Please install Composer.
    pause
    exit /b 1
)

where node >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] Node.js is not installed. Please install Node.js 18 or higher.
    pause
    exit /b 1
)

where npm >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] npm is not installed. Please install npm.
    pause
    exit /b 1
)

where python >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] Python 3 is not installed. Please install Python 3.11 or higher.
    pause
    exit /b 1
)

echo [SUCCESS] All prerequisites are installed!

REM Check PHP version
for /f "tokens=*" %%i in ('php -r "echo PHP_VERSION;"') do set PHP_VERSION=%%i
echo [INFO] PHP version: %PHP_VERSION%

REM Setup Laravel
echo [INFO] Setting up Laravel application...

if not exist .env (
    if exist .env.example (
        copy .env.example .env >nul
        echo [SUCCESS] Created .env file from .env.example
    ) else (
        echo [ERROR] .env.example file not found!
        pause
        exit /b 1
    )
) else (
    echo [WARNING] .env file already exists, skipping...
)

REM Install Laravel dependencies
echo [INFO] Installing Laravel dependencies...
composer install --optimize-autoloader

REM Install Node.js dependencies
echo [INFO] Installing Node.js dependencies...
npm install

REM Generate application key
echo [INFO] Generating application key...
php artisan key:generate

REM Create database file for SQLite
if not exist database\database.sqlite (
    echo [INFO] Creating SQLite database...
    type nul > database\database.sqlite
    echo [SUCCESS] SQLite database created
)

REM Run migrations
echo [INFO] Running database migrations...
php artisan migrate --force

REM Build frontend assets
echo [INFO] Building frontend assets...
npm run build

echo [SUCCESS] Laravel setup completed!

REM Setup Python service
echo [INFO] Setting up Python weather service...

cd weather_service

REM Create virtual environment if it doesn't exist
if not exist venv (
    echo [INFO] Creating Python virtual environment...
    python -m venv venv
    echo [SUCCESS] Virtual environment created
)

REM Activate virtual environment and install dependencies
echo [INFO] Installing Python dependencies...
call venv\Scripts\activate.bat
pip install -r requirements.txt

REM Create .env file for Python service
if not exist .env (
    echo [INFO] Creating Python service .env file...
    (
        echo # Weather Service Configuration
        echo OPENWEATHER_API_KEY=your_openweather_api_key_here
        echo REDIS_URL=redis://localhost:6379
        echo PORT=5000
        echo DEBUG=False
        echo LOG_LEVEL=INFO
    ) > .env
    echo [SUCCESS] Python service .env file created
    echo [WARNING] Please update the OpenWeatherMap API key in weather_service\.env
) else (
    echo [WARNING] Python service .env file already exists, skipping...
)

cd ..

echo [SUCCESS] Python service setup completed!

REM Check for Redis
where redis-server >nul 2>nul
if %errorlevel% neq 0 (
    echo [WARNING] Redis is not installed. Install Redis for caching and rate limiting.
) else (
    echo [INFO] Redis is available. You can start it with: redis-server
)

REM Final instructions
echo.
echo 🎉 Setup completed successfully!
echo.
echo Next steps:
echo 1. Update your OpenWeatherMap API key in weather_service\.env
echo 2. Start Redis server (if installed): redis-server
echo 3. Start the Python weather service:
echo    cd weather_service ^&^& venv\Scripts\activate ^&^& python run.py
echo 4. Start the Laravel application:
echo    php artisan serve
echo 5. Visit http://localhost:8000 in your browser
echo.
echo For Docker setup, run: docker-compose up -d
echo.
echo 📚 Read the DEVELOPMENT_GUIDE.md for detailed information
echo.
pause
