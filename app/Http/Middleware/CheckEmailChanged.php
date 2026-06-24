<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckEmailChanged
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $athlete = Auth::user();
            
            // Check if email was changed after login
            $loginTime = Session::get('login_time');
            if ($athlete->email_changed_at && $loginTime && $athlete->email_changed_at > $loginTime) {
                Auth::logout();
                Session::flush();
                
                return redirect()->route('welcome')->with('message', 'Your account details have been updated. Please login again.');
            }
        }
        
        return $next($request);
    }
}