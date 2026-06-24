<?php

namespace App\Http\Controllers\Academy\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('academy')->check()) {
            return redirect()->route('academy.dashboard');
        }
        return view('academy.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'unique_id';
        
        $credentials = [
            $loginField => $request->login,
            'password' => $request->password
        ];

        if (Auth::guard('academy')->attempt($credentials, $request->filled('remember'))) {
            $academy = Auth::guard('academy')->user();
            
            if ($academy->status !== 'active') {
                Auth::guard('academy')->logout();
                return back()->with('error', 'Your account has been disabled. Please contact the administrator.');
            }
            
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            
            return redirect()->route('academy.dashboard')->with('success', 'Welcome back, ' . $academy->name . '!');
        }

        return back()->with('error', 'Invalid academy credentials');
    }

    public function logout(Request $request)
    {
        Auth::guard('academy')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('academy.login')->with('success', 'You have been logged out successfully.');
    }
}