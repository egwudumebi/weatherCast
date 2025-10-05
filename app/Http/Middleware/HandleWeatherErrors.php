<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Exceptions\WeatherServiceException;

class HandleWeatherErrors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            return $next($request);
        } catch (WeatherServiceException $e) {
            Log::error('Weather service error', [
                'message' => $e->getMessage(),
                'error_code' => $e->getErrorCode(),
                'service_response' => $e->getServiceResponse(),
                'request' => [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Weather service error',
                    'message' => $e->getMessage(),
                    'error_code' => $e->getErrorCode()
                ], 503);
            }

            return redirect()->back()->with('error', 'Weather service temporarily unavailable. Please try again later.');
        } catch (\Exception $e) {
            Log::error('Unexpected weather error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip' => $request->ip(),
                ]
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Internal server error',
                    'message' => 'An unexpected error occurred. Please try again later.'
                ], 500);
            }

            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }
}
