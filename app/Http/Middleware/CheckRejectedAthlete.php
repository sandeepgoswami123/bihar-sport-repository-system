<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRejectedAthlete
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // If user is authenticated but the athlete record doesn't exist (deleted due to rejection)
            if (!$user) {
                Auth::logout();
                return redirect()->route('welcome')->with('message', 'Your account has been removed. Please start a new registration.');
            }
        }
        
        return $next($request);
    }
}