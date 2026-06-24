<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FirstTimeLoginMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isAthlete()) {
            $athlete = Auth::user();
            
            // Check if this is first time login (password never changed)
            if (is_null($athlete->password_changed_at)) {
                return redirect()->route('password.change.form')
                    ->with('info', 'Please change your password to continue.');
            }
        }

        return $next($request);
    }
}