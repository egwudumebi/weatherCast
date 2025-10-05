"""
Security utilities for the weather service
"""
import os
import hashlib
import hmac
import time
from functools import wraps
from flask import request, jsonify
import logging

logger = logging.getLogger(__name__)

def validate_api_key():
    """Validate API key from environment"""
    api_key = os.getenv('OPENWEATHER_API_KEY')
    if not api_key or api_key == 'your_api_key_here':
        logger.error("OpenWeather API key not configured")
        return False
    return True

def generate_request_hash(data, secret_key=None):
    """Generate a hash for request validation"""
    if not secret_key:
        secret_key = os.getenv('API_SECRET_KEY', 'default_secret')
    
    message = str(data).encode('utf-8')
    return hmac.new(secret_key.encode('utf-8'), message, hashlib.sha256).hexdigest()

def validate_request_signature(f):
    """Decorator to validate request signature"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if not os.getenv('API_SECRET_KEY'):
            # Skip validation if no secret key is configured
            return f(*args, **kwargs)
        
        signature = request.headers.get('X-Request-Signature')
        timestamp = request.headers.get('X-Request-Timestamp')
        
        if not signature or not timestamp:
            return jsonify({'error': 'Missing signature or timestamp'}), 401
        
        # Check timestamp to prevent replay attacks
        current_time = int(time.time())
        if abs(current_time - int(timestamp)) > 300:  # 5 minutes
            return jsonify({'error': 'Request timestamp too old'}), 401
        
        # Validate signature
        request_data = {
            'method': request.method,
            'path': request.path,
            'timestamp': timestamp,
            'body': request.get_data().decode('utf-8') if request.get_data() else ''
        }
        
        expected_signature = generate_request_hash(request_data)
        
        if not hmac.compare_digest(signature, expected_signature):
            logger.warning(f"Invalid request signature from {request.remote_addr}")
            return jsonify({'error': 'Invalid signature'}), 401
        
        return f(*args, **kwargs)
    return decorated_function

def sanitize_input(data):
    """Sanitize input data to prevent injection attacks"""
    if isinstance(data, str):
        # Remove potentially dangerous characters
        dangerous_chars = ['<', '>', '"', "'", '&', ';', '(', ')', '|', '`', '$']
        for char in dangerous_chars:
            data = data.replace(char, '')
        return data.strip()
    elif isinstance(data, dict):
        return {key: sanitize_input(value) for key, value in data.items()}
    elif isinstance(data, list):
        return [sanitize_input(item) for item in data]
    else:
        return data

def validate_city_name(city_name):
    """Validate city name format"""
    if not city_name or not isinstance(city_name, str):
        return False
    
    # Check length
    if len(city_name) < 2 or len(city_name) > 100:
        return False
    
    # Check for valid characters (letters, spaces, hyphens, apostrophes, commas, periods)
    import re
    if not re.match(r"^[a-zA-Z\s\-\',.]+$", city_name):
        return False
    
    return True

def validate_coordinates(lat, lon):
    """Validate latitude and longitude values"""
    try:
        lat = float(lat)
        lon = float(lon)
        
        if not (-90 <= lat <= 90):
            return False
        if not (-180 <= lon <= 180):
            return False
            
        return True
    except (ValueError, TypeError):
        return False

def log_security_event(event_type, details):
    """Log security-related events"""
    logger.warning(f"Security event: {event_type}", {
        'event_type': event_type,
        'details': details,
        'ip': request.remote_addr,
        'user_agent': request.headers.get('User-Agent', 'Unknown'),
        'timestamp': time.time()
    })

class SecurityHeaders:
    """Add security headers to responses"""
    
    @staticmethod
    def add_security_headers(response):
        """Add security headers to Flask response"""
        response.headers['X-Content-Type-Options'] = 'nosniff'
        response.headers['X-Frame-Options'] = 'DENY'
        response.headers['X-XSS-Protection'] = '1; mode=block'
        response.headers['Referrer-Policy'] = 'strict-origin-when-cross-origin'
        response.headers['Content-Security-Policy'] = "default-src 'self'"
        response.headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains'
        
        return response
