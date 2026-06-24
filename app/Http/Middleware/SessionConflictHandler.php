<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

class SessionConflictHandler
{
    public function handle(Request $request, Closure $next)
    {
        try {
            return $next($request);
        } catch (TokenMismatchException $e) {
            // If it's an AJAX request, return JSON response
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired. Please refresh the page.',
                    'error' => 'token_mismatch'
                ], 419);
            }
            
            // For regular requests, redirect back with error
            return redirect()->back()
                ->withInput($request->except('_token', 'password'))
                ->with('error', 'Session expired. Please try again.');
        }
    }
}