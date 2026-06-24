<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Athlete;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email', 'remember'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        // Try to find athlete by email first
        $athlete = Athlete::where('email', $credentials['email'])->first();
        
        // If not found by email, try by unique_id (registration ID)
        if (!$athlete) {
            $athlete = Athlete::where('unique_id', $credentials['email'])->first();
            if ($athlete) {
                $credentials['email'] = $athlete->email; // Use email for authentication
            }
        }

        // Clear any existing admin sessions before athlete login
        if (Auth::guard('super_admin')->check()) {
            Auth::guard('super_admin')->logout();
        }
        if (Auth::guard('state_admin')->check()) {
            Auth::guard('state_admin')->logout();
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->regenerateToken();
            
            // Store login time for email change tracking
            $request->session()->put('login_time', now());
            
            /** @var \App\Models\Athlete $athlete */
            $athlete = Auth::user();
            
            // Log successful login
            \App\Services\ActivityLogService::logAthlete($athlete->id, $athlete->name, 'login', null, null, 'Athlete logged in successfully');
            
            // Check if account is disabled
            if ($athlete->status === 'inactive') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Your account has been disabled. Please contact the administrator.'])
                    ->withInput($request->only('email', 'remember'));
            }
            
            // Redirect based on athlete role and status
            if ($athlete->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // Check athlete registration status
            if (!$athlete->unique_id) {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Your registration is incomplete. Please complete the registration process.'])
                    ->withInput($request->only('email', 'remember'));
            }
            
            if ($athlete->aadhaar_status !== 'verified') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Your KYC verification is pending. Please complete Aadhaar verification.'])
                    ->withInput($request->only('email', 'remember'));
            }
            
            if (!$athlete->is_approved) {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Your registration is still under review. Please wait for admin approval.'])
                    ->withInput($request->only('email', 'remember'));
            }
            
            $redirectUrl = route('athlete.dashboard');
            return redirect()->to($redirectUrl . '?login_success=true');
        }

        return redirect()->back()
            ->withErrors(['email' => 'Invalid credentials. Please check your Registration ID/email and password.'])
            ->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        // Log logout before clearing session
        if (Auth::check()) {
            $user = Auth::user();
            \App\Services\ActivityLogService::logAthlete($user->id, $user->name, 'logout', null, null, 'Athlete logged out successfully');
        }
        
        // Clear all guard sessions
        Auth::guard('web')->logout();
        Auth::guard('super_admin')->logout();
        Auth::guard('state_admin')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('welcome')
            ->with('success', 'You have been logged out successfully.');
    }
}