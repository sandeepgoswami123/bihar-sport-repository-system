<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSuspendedAthlete
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $athlete = Auth::user();
            
            // Check if athlete is suspended
            if ($athlete->is_suspended) {
                // Suspended athletes can login and view but cannot perform actions
                $allowedRoutes = [
                    'athlete.dashboard',
                    'athlete.profile',
                    'athlete.logout'
                ];
                
                // Allow GET requests to view pages
                if ($request->isMethod('get') && in_array($request->route()->getName(), $allowedRoutes)) {
                    // Add suspension notice to the session
                    session()->flash('suspension_notice', 'Your account is suspended. You can view your information but cannot make any changes.');
                    return $next($request);
                }
                
                // Block all POST, PUT, DELETE actions
                if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Your account is suspended. You cannot perform any actions. Please contact administrator.'
                        ], 403);
                    }
                    
                    return redirect()->back()->with('error', 'Your account is suspended. You cannot perform any actions. Please contact administrator.');
                }
                
                // Block access to other routes
                return redirect()->route('athlete.dashboard')
                    ->with('warning', 'Your account is suspended. Access is limited to viewing your profile only.');
            }
        }
        
        return $next($request);
    }
}