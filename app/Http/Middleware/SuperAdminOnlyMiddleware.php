<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;

class SuperAdminOnlyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!AuthService::check()) {
            return redirect()->route('admin.login.form');
        }
        
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Super Admin access required');
        }

        return $next($request);
    }
}