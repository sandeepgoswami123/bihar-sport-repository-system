<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;

class CheckSuspendedStateAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (AuthService::isStateAdmin()) {
            $stateAdmin = AuthService::user();
            
            // Check if state admin is suspended
            if ($stateAdmin->is_suspended) {
                // Suspended state admins can login and view but cannot perform actions
                $allowedRoutes = [
                    'admin.dashboard',
                    'admin.profile.show',
                    'admin.logout',
                    'federation-admin.dashboard',
                    'federation-admin.profile',
                    'federation-admin.profile.edit'
                ];
                
                // Allow GET requests to view pages
                if ($request->isMethod('get') && in_array($request->route()->getName(), $allowedRoutes)) {
                    // Add suspension notice to the session
                    session()->flash('suspension_notice', 'Your account is suspended. You can view your information but cannot make any changes.');
                    return $next($request);
                }
                
                // Block all POST, PUT, DELETE actions
                if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
                    // Special handling for contact change requests
                    if ($request->is('contact/change/*')) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Your account is suspended. You cannot change your contact information. Please contact Super Administrator.'
                        ], 403);
                    }
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Your account is suspended. You cannot perform any actions. Please contact Super Administrator.'
                        ], 403);
                    }
                    
                    return redirect()->back()->with('error', 'Your account is suspended. You cannot perform any actions. Please contact Super Administrator.');
                }
                
                // Block access to other routes - redirect to appropriate dashboard
                $dashboardRoute = $request->is('federation-admin/*') ? 'federation-admin.dashboard' : 'admin.dashboard';
                return redirect()->route($dashboardRoute)
                    ->with('warning', 'Your account is suspended. Access is limited to viewing your profile only.');
            }
        }
        
        return $next($request);
    }
}