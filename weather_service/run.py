#!/usr/bin/env python3
"""
Weather Service Runner
This script starts the weather microservice
"""

import os
import sys
from app import app
from config import Config

if __name__ == '__main__':
    print("🌤️  Starting Weather Microservice...")
    print(f"📍 Host: {Config.HOST}")
    print(f"🔌 Port: {Config.PORT}")
    print(f"🐛 Debug: {Config.DEBUG}")
    print(f"🔑 API Key Configured: {'Yes' if Config.OPENWEATHER_API_KEY != 'your_api_key_here' else 'No'}")
    print("=" * 50)
    
    app.run(
        host=Config.HOST,
        port=Config.PORT,
        debug=Config.DEBUG
    )
