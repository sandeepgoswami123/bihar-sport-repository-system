<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');
        
        // Check if API key is provided
        if (!$apiKey) {
            return response()->json([
                'status' => false,
                'message' => 'API key is required'
            ], 401);
        }
        
        // Validate API key (you can store this in config or database)
        $validApiKey = config('app.api_key', '8es751f8-8933-4d03-991c-2c6f3e8f4e5a'); // Use config or fallback
        
        if ($apiKey !== $validApiKey) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid API key'
            ], 401);
        }
        
        return $next($request);
    }
}