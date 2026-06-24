<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\SuperAdmin;
use App\Models\StateAdmin;
use App\Models\Athlete;
use App\Mail\PasswordResetMail;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('frontend.auth.forgot-password');
    }

    public function sendAthleteResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Rate limiting - max 3 attempts per hour per IP
        $key = 'password_reset_' . $request->ip();
        $attempts = cache()->get($key, 0);
        if ($attempts >= 3) {
            return back()->withErrors(['email' => 'Too many reset attempts. Please try again in 1 hour.']);
        }
        cache()->put($key, $attempts + 1, 3600); // 1 hour

        $email = $request->email;
        
        // Only check athlete table
        $user = Athlete::where('email', '=', $email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'No athlete account found with this email address.']);
        }

        $userType = 'athlete';

        // Delete existing tokens for this email
        DB::table('password_resets')->where('email', '=', $email)->delete();

        // Generate new token
        $token = Str::random(60);

        // Store token
        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'user_type' => $userType,
            'created_at' => now(),
        ]);

        // Send email
        try {
            Mail::to($email)->send(new PasswordResetMail($user, $token, $userType));
            return back()->with('success', 'Password reset link sent to your email address.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send reset email. Please try again.']);
        }
    }

    public function showAdminForgotForm()
    {
        return view('frontend.auth.admin-forgot-password');
    }

    public function sendAdminResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Rate limiting - max 3 attempts per hour per IP
        $key = 'admin_password_reset_' . $request->ip();
        $attempts = cache()->get($key, 0);
        if ($attempts >= 3) {
            return back()->withErrors(['email' => 'Too many reset attempts. Please try again in 1 hour.']);
        }
        cache()->put($key, $attempts + 1, 3600); // 1 hour

        $email = $request->email;
        $user = null;
        $userType = null;

        // Only check admin tables
        if ($user = SuperAdmin::where('email', '=', $email)->first()) {
            $userType = 'super_admin';
        } elseif ($user = StateAdmin::where('email', '=', $email)->first()) {
            $userType = 'state_admin';
        }

        if (!$user) {
            return back()->withErrors(['email' => 'No admin account found with this email address.']);
        }

        // Delete existing tokens for this email
        DB::table('password_resets')->where('email', '=', $email)->delete();

        // Generate new token
        $token = Str::random(60);

        // Store token
        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'user_type' => $userType,
            'created_at' => now(),
        ]);

        // Send email
        try {
            Mail::to($email)->send(new PasswordResetMail($user, $token, $userType));
            return back()->with('success', 'Password reset link sent to your email address.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send reset email. Please try again.']);
        }
    }

    public function sendResetLink(Request $request)
    {
        // Legacy method - redirect to athlete reset
        return $this->sendAthleteResetLink($request);
    }

    public function showResetForm($token)
    {
        // Find user type from token for display purposes
        $userType = null;
        $allResets = DB::table('password_resets')
            ->where('created_at', '>', now()->subHours(24))
            ->get();
            
        foreach ($allResets as $reset) {
            if (Hash::check($token, $reset->token)) {
                $userType = $reset->user_type;
                break;
            }
        }
        
        return view('frontend.auth.reset-password', compact('token', 'userType'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Find token record
        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
            return back()->withErrors(['email' => 'Invalid or expired reset token.']);
        }

        // Check if token is expired (24 hours)
        if (now()->diffInHours($resetRecord->created_at) > 24) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Reset token has expired.']);
        }

        // Verify user still exists in the correct table
        $userExists = false;
        switch ($resetRecord->user_type) {
            case 'super_admin':
                $userExists = SuperAdmin::where('email', $request->email)->exists();
                break;
            case 'state_admin':
                $userExists = StateAdmin::where('email', $request->email)->exists();
                break;
            case 'athlete':
                $userExists = Athlete::where('email', $request->email)->exists();
                break;
        }

        if (!$userExists) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'User account not found.']);
        }

        // Update password based on user type
        $updated = false;
        switch ($resetRecord->user_type) {
            case 'super_admin':
                $updated = SuperAdmin::where('email', $request->email)
                    ->update(['password' => Hash::make($request->password)]);
                break;
            case 'state_admin':
                $updated = StateAdmin::where('email', $request->email)
                    ->update(['password' => Hash::make($request->password)]);
                break;
            case 'athlete':
                $updated = Athlete::where('email', $request->email)
                    ->update(['password' => Hash::make($request->password)]);
                break;
        }

        if ($updated) {
            // Log password reset activity
            \Illuminate\Support\Facades\Log::info('Password reset completed', [
                'email' => $request->email,
                'user_type' => $resetRecord->user_type,
                'ip' => $request->ip(),
                'timestamp' => now(),
                'redirect_url' => $resetRecord->user_type === 'athlete' ? '/login' : '/admin/login'
            ]);

            // Delete the token
            DB::table('password_resets')->where('email', $request->email)->delete();
            
            // Get appropriate redirect URL and message
            $redirectData = $this->getRedirectData($resetRecord->user_type);
            
            return redirect($redirectData['url'])->with('success', $redirectData['message']);
        }

        return back()->withErrors(['email' => 'Failed to reset password.']);
    }
    
    /**
     * Get redirect URL and message based on user type
     */
    private function getRedirectData($userType)
    {
        switch ($userType) {
            case 'super_admin':
                return [
                    'url' => route('admin.login.form'),
                    'message' => 'Password reset successfully. You can now login as Super Admin.'
                ];
            case 'state_admin':
                return [
                    'url' => route('admin.login.form'),
                    'message' => 'Password reset successfully. You can now login as Federation Admin.'
                ];
            case 'athlete':
                return [
                    'url' => route('login'),
                    'message' => 'Password reset successfully! You are now on the Athlete Login page. Use your email and new password to login.'
                ];
            default:
                return [
                    'url' => route('login'),
                    'message' => 'Password reset successfully! Please login with your new password.'
                ];
        }
    }
}