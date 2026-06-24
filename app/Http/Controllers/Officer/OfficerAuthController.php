<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('officer.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('officer')->attempt($credentials, $request->filled('remember'))) {
            $officer = Auth::guard('officer')->user();
            
            if ($officer->status !== 'active') {
                Auth::guard('officer')->logout();
                return back()->withErrors(['email' => 'Your account is not active.']);
            }

            return redirect()->intended(route('officer.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('officer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('officer.login');
    }
}