<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission = null)
    {
        if (!AuthService::isAdmin()) {
            \Illuminate\Support\Facades\Log::warning('Non-admin access attempt', [
                'route' => $request->route() ? $request->route()->getName() : 'unknown',
                'ip' => $request->ip()
            ]);
            abort(403, 'Admin authentication required');
        }
        
        // Super Admin has all permissions
        if (AuthService::isSuperAdmin()) {
            \Illuminate\Support\Facades\Log::info('Super admin access granted', [
                'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
                'route' => $request->route() ? $request->route()->getName() : 'unknown',
                'permission' => $permission
            ]);
            return $next($request);
        }
        
        // Check specific permission for State Admin
        if (AuthService::isStateAdmin()) {
            if (!$permission) {
                return $next($request);
            }
            
            $hasPermission = AuthService::hasPermission($permission);
            
            \Illuminate\Support\Facades\Log::info('State admin permission check', [
                'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
                'route' => $request->route() ? $request->route()->getName() : 'unknown',
                'permission' => $permission,
                'granted' => $hasPermission
            ]);
            
            if (!$hasPermission) {
                abort(403, "Access denied. You don't have permission to {$permission}");
            }
            
            return $next($request);
        }
        
        abort(403, 'Access denied');
    }
}