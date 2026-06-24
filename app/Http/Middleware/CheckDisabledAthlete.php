<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckDisabledAthlete
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $athlete = Auth::user();
            
            // Check if athlete account is disabled (inactive status)
            if ($athlete->status === 'inactive') {
                Auth::logout();
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account has been disabled. Please contact administrator.'
                    ], 403);
                }
                
                return redirect()->route('athlete.login')
                    ->with('error', 'Your account has been disabled. Please contact administrator.');
            }
        }
        
        return $next($request);
    }
}