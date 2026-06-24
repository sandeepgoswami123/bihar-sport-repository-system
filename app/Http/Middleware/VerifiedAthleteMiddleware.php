<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Athlete;

class VerifiedAthleteMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var Athlete $athlete */
        $athlete = Auth::user();

        // Redirect admins to admin dashboard
        if ($athlete->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Check if athlete has completed registration
        if (!$athlete->unique_id || $athlete->aadhaar_status !== 'verified' || !$athlete->is_approved) {
            return redirect()->route('registration.flow')
                ->with('warning', 'Please complete your registration process to access the dashboard.');
        }

        return $next($request);
    }
}