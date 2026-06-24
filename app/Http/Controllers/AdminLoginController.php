<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SuperAdmin;
use App\Models\StateAdmin;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255'
        ]);

        // Clear any existing sessions
        Auth::guard('web')->logout();
        Auth::guard('super_admin')->logout();
        Auth::guard('state_admin')->logout();
        Auth::guard('academy')->logout();
        Auth::guard('officer')->logout();

        // Try SuperAdmin authentication
        if (Auth::guard('super_admin')->attempt($credentials)) {
            $superAdmin = Auth::guard('super_admin')->user();
            \App\Services\ActivityLogService::logSuperAdmin($superAdmin->id, $superAdmin->name, 'login', null, null, 'Super Admin logged in successfully');
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $superAdmin->name . '!');
        }

        // Try StateAdmin authentication
        if (Auth::guard('state_admin')->attempt($credentials)) {
            $stateAdmin = Auth::guard('state_admin')->user();
            
            // Check if Federation Admin account is disabled
            if ($stateAdmin->status === 'inactive') {
                Auth::guard('state_admin')->logout();
                return back()->with('error', 'Your account has been disabled. Please contact the administrator.');
            }
            
            \App\Services\ActivityLogService::logStateAdmin($stateAdmin->id, $stateAdmin->name, 'login', null, null, 'Federation Admin logged in successfully');
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            return redirect()->route('federation-admin.dashboard')->with('success', 'Welcome back, ' . $stateAdmin->name . '!');
        }

        // Try Academy authentication
        if (Auth::guard('academy')->attempt($credentials)) {
            $academy = Auth::guard('academy')->user();
            
            if ($academy->status !== 'active') {
                Auth::guard('academy')->logout();
                return back()->with('error', 'Your academy account is not active.');
            }
            
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            return redirect()->route('academy.dashboard')->with('success', 'Welcome back, ' . $academy->name . '!');
        }

        // Try Officer authentication
        if (Auth::guard('officer')->attempt($credentials)) {
            $officer = Auth::guard('officer')->user();
            
            if ($officer->status !== 'active') {
                Auth::guard('officer')->logout();
                return back()->with('error', 'Your officer account is not active.');
            }
            
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            return redirect()->route('officer.dashboard')->with('success', 'Welcome back, ' . $officer->name . '!');
        }

        return back()->with('error', 'Invalid credentials');
    }
    
    public function logout(Request $request)
    {
        // Log logout before clearing session
        if (Auth::guard('super_admin')->check()) {
            $user = Auth::guard('super_admin')->user();
            \App\Services\ActivityLogService::logSuperAdmin($user->id, $user->name, 'logout', null, null, 'Super Admin logged out successfully');
        } elseif (Auth::guard('state_admin')->check()) {
            $user = Auth::guard('state_admin')->user();
            \App\Services\ActivityLogService::logStateAdmin($user->id, $user->name, 'logout', null, null, 'Federation Admin logged out successfully');
        }
        
        // Clear all guard sessions
        Auth::guard('web')->logout();
        Auth::guard('super_admin')->logout();
        Auth::guard('state_admin')->logout();
        Auth::guard('academy')->logout();
        Auth::guard('officer')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully.');
    }
}