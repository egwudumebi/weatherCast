<?php

namespace App\Providers;

use App\Services\WeatherService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;

class WeatherServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(WeatherService::class, function ($app) {
            return new WeatherService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Configure HTTP client defaults for weather service
        Http::macro('weather', function () {
            return Http::baseUrl(config('weather.service_url'))
                ->timeout(config('weather.timeout'))
                ->withHeaders([
                    'Accept' => 'application/json',
                    'User-Agent' => 'WeatherCast-Laravel/1.0'
                ]);
        });
    }
}
