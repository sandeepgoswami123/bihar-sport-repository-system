<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Models\Athlete;

class StateAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!AuthService::isAdmin()) {
            abort(403, 'Admin authentication required');
        }
        
        // Super Admin can access all states
        if (AuthService::isSuperAdmin()) {
            return $next($request);
        }
        
        // State Admin can only access their assigned state
        if (AuthService::isStateAdmin()) {
            $stateAdmin = AuthService::user();
            $athleteId = $request->route('athlete')?->id ?? $request->route('id');
            
            if ($athleteId) {
                // Check if it's a regular athlete or rejected athlete
                $athlete = Athlete::find($athleteId);
                if (!$athlete) {
                    // Try rejected athletes table
                    $athlete = \App\Models\RejectedAthlete::find($athleteId);
                }
                
                if ($athlete) {
                    // Convert state admin string code to state ID for comparison
                    $state = \App\Models\State::where('code', $stateAdmin->state_id)->first();
                    $allowedStateId = $state ? $state->id : null;
                    
                    if ($athlete->state_id !== $allowedStateId) {
                        abort(403, 'Access denied. You can only access athletes from your assigned state.');
                    }
                }
            }
        }
        
        return $next($request);
    }
}