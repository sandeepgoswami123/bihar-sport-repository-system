<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordChangeController extends Controller
{
    public function show()
    {
        return view('frontend.auth.change-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();

        if (!Hash::check($request->current_password, $athlete->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $athlete->update([
            'password' => Hash::make($request->password),
            'password_changed_at' => now(),
        ]);

        return redirect()->route('athlete.dashboard')->with('success', 'Password changed successfully!');
    }
}