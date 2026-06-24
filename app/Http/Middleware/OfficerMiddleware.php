<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('officer')->check()) {
            return redirect()->route('officer.login');
        }

        $officer = Auth::guard('officer')->user();
        
        if ($officer->status !== 'active') {
            Auth::guard('officer')->logout();
            return redirect()->route('officer.login')->with('error', 'Your account is not active.');
        }

        return $next($request);
    }
}