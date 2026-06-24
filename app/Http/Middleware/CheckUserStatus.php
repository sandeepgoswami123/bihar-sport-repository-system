<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        // Check web guard (athletes)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            if (isset($user->status) && $user->status === 'inactive') {
                Auth::guard('web')->logout();
                return $this->handleDisabledUser($request);
            }
        }
        
        // Check state_admin guard
        if (Auth::guard('state_admin')->check()) {
            $user = Auth::guard('state_admin')->user();
            if (isset($user->status) && $user->status === 'inactive') {
                Auth::guard('state_admin')->logout();
                return $this->handleDisabledAdmin($request);
            }
        }
        
        // Check super_admin guard (they don't get disabled)
        if (Auth::guard('super_admin')->check()) {
            // Super admins are not subject to status checks
        }
        
        return $next($request);
    }
    
    private function handleDisabledUser($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your account has been disabled. Please contact the administrator.'
            ], 403);
        }
        
        return redirect()->route('login')->withErrors([
            'email' => 'Your account has been disabled. Please contact the administrator.'
        ]);
    }
    
    private function handleDisabledAdmin($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your account has been disabled. Please contact the administrator.'
            ], 403);
        }
        
        return redirect()->route('admin.login.form')->withErrors([
            'email' => 'Your account has been disabled. Please contact the administrator.'
        ]);
    }
}