<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!AuthService::isAdmin()) {
            return redirect()->route('admin.login.form');
        }

        // Redirect State Admins to federation-admin routes
        if (AuthService::isStateAdmin()) {
            $currentRoute = $request->route()->getName();
            
            // Map admin routes to federation-admin routes
            $routeMapping = [
                'admin.dashboard' => 'federation-admin.dashboard',
                'admin.profile.show' => 'federation-admin.profile',
                'admin.profile.edit' => 'federation-admin.profile.edit',
                'admin.proposals.index' => 'federation-admin.proposals.index',
                'admin.proposals.create' => 'federation-admin.proposals.create',
                'admin.categories.index' => 'federation-admin.categories.index',
                'admin.tournaments.index' => 'federation-admin.tournaments.index',
                'admin.athlete-management.athletes' => 'federation-admin.athletes.index',
                'admin.applications.pending' => 'federation-admin.applications.pending',
                'admin.kyc.dashboard' => 'federation-admin.kyc.dashboard',
            ];
            
            // If current route has a federation-admin equivalent, redirect
            if (isset($routeMapping[$currentRoute])) {
                return redirect()->route($routeMapping[$currentRoute]);
            }
            
            // For other admin routes, redirect to federation-admin dashboard
            if (str_starts_with($currentRoute, 'admin.')) {
                return redirect()->route('federation-admin.dashboard')
                    ->with('info', 'You have been redirected to the Federation Admin panel.');
            }
        }

        return $next($request);
    }
}