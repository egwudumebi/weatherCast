#!/bin/bash

# Weather Forecast Application Setup Script
# This script sets up the complete development environment

set -e

echo "🌤️  Weather Forecast Application Setup"
echo "======================================"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Check prerequisites
print_status "Checking prerequisites..."

if ! command_exists php; then
    print_error "PHP is not installed. Please install PHP 8.2 or higher."
    exit 1
fi

if ! command_exists composer; then
    print_error "Composer is not installed. Please install Composer."
    exit 1
fi

if ! command_exists node; then
    print_error "Node.js is not installed. Please install Node.js 18 or higher."
    exit 1
fi

if ! command_exists npm; then
    print_error "npm is not installed. Please install npm."
    exit 1
fi

if ! command_exists python3; then
    print_error "Python 3 is not installed. Please install Python 3.11 or higher."
    exit 1
fi

print_success "All prerequisites are installed!"

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_VERSION;")
print_status "PHP version: $PHP_VERSION"

if [[ $(echo "$PHP_VERSION" | cut -d. -f1) -lt 8 ]]; then
    print_error "PHP 8.2 or higher is required. Current version: $PHP_VERSION"
    exit 1
fi

# Setup Laravel
print_status "Setting up Laravel application..."

if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        print_success "Created .env file from .env.example"
    else
        print_error ".env.example file not found!"
        exit 1
    fi
else
    print_warning ".env file already exists, skipping..."
fi

# Install Laravel dependencies
print_status "Installing Laravel dependencies..."
composer install --optimize-autoloader

# Install Node.js dependencies
print_status "Installing Node.js dependencies..."
npm install

# Generate application key
print_status "Generating application key..."
php artisan key:generate

# Create database file for SQLite
if [ ! -f database/database.sqlite ]; then
    print_status "Creating SQLite database..."
    touch database/database.sqlite
    print_success "SQLite database created"
fi

# Run migrations
print_status "Running database migrations..."
php artisan migrate --force

# Build frontend assets
print_status "Building frontend assets..."
npm run build

print_success "Laravel setup completed!"

# Setup Python service
print_status "Setting up Python weather service..."

cd weather_service

# Create virtual environment if it doesn't exist
if [ ! -d "venv" ]; then
    print_status "Creating Python virtual environment..."
    python3 -m venv venv
    print_success "Virtual environment created"
fi

# Activate virtual environment
print_status "Activating virtual environment..."
source venv/bin/activate

# Install Python dependencies
print_status "Installing Python dependencies..."
pip install -r requirements.txt

# Create .env file for Python service
if [ ! -f .env ]; then
    print_status "Creating Python service .env file..."
    cat > .env << EOF
# Weather Service Configuration
OPENWEATHER_API_KEY=your_openweather_api_key_here
REDIS_URL=redis://localhost:6379
PORT=5000
DEBUG=False
LOG_LEVEL=INFO
EOF
    print_success "Python service .env file created"
    print_warning "Please update the OpenWeatherMap API key in weather_service/.env"
else
    print_warning "Python service .env file already exists, skipping..."
fi

cd ..

print_success "Python service setup completed!"

# Setup Redis (optional)
if command_exists redis-server; then
    print_status "Redis is available. You can start it with: redis-server"
else
    print_warning "Redis is not installed. Install Redis for caching and rate limiting."
fi

# Final instructions
echo ""
echo "🎉 Setup completed successfully!"
echo ""
echo "Next steps:"
echo "1. Update your OpenWeatherMap API key in weather_service/.env"
echo "2. Start Redis server (if installed): redis-server"
echo "3. Start the Python weather service:"
echo "   cd weather_service && source venv/bin/activate && python run.py"
echo "4. Start the Laravel application:"
echo "   php artisan serve"
echo "5. Visit http://localhost:8000 in your browser"
echo ""
echo "For Docker setup, run: docker-compose up -d"
echo ""
echo "📚 Read the DEVELOPMENT_GUIDE.md for detailed information"
echo ""
