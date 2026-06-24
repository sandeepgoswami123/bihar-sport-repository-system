<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        try {
            return Socialite::driver('google')->stateless()->redirect();
        } catch (\Exception $e) {
            Log::error('Google OAuth redirect failed', ['error' => $e->getMessage()]);
            return redirect()->route('welcome')->with('error', 'Please try again.');
        }
    }

    public function handleGoogleCallback()
    {
        try {
            if (request()->has('error')) {
                return redirect()->route('welcome')->with('error', 'Authentication cancelled.');
            }
            
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // Global email uniqueness check across all user tables
            if (!\App\Services\ContactUniquenessService::isEmailUnique($googleUser->getEmail(), 'athletes')) {
                $usageInfo = \App\Services\ContactUniquenessService::getFieldUsageInfo('email', $googleUser->getEmail());
                
                Log::warning('Google OAuth registration blocked - email already exists', [
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'usage_info' => $usageInfo,
                    'ip_address' => request()->ip()
                ]);
                
                return redirect()->route('welcome')->with('error', 'This email is already registered. Please use a different email or contact support.');
            }
            
            // Check if athlete exists by Google ID first
            $athlete = Athlete::where('google_id', $googleUser->getId())->first();
            
            if ($athlete) {
                // If Google email doesn't match current athlete email, it means admin changed the email
                // Allow the athlete to register with their original Google email as a new account
                if ($athlete->email !== $googleUser->getEmail()) {
                    Log::info('Google OAuth - email changed by admin, allowing new registration', [
                        'google_email' => $googleUser->getEmail(),
                        'old_athlete_email' => $athlete->email,
                        'athlete_id' => $athlete->id,
                        'google_id' => $googleUser->getId()
                    ]);
                    
                    // Clear the Google ID from the old athlete record
                    $athlete->update(['google_id' => null]);
                    
                    // Treat this as a new registration with the Google email
                    $athlete = null;
                }
            }
            
            if ($athlete) {
                // Check if registration is complete
                if ($athlete->is_approved && $athlete->aadhaar_status === 'verified' && $athlete->unique_id) {
                    // Allow Google login for completed registrations
                    Auth::login($athlete);
                    session(['login_time' => now()]);
                    return redirect()->to(route('athlete.dashboard') . '?login_success=true');
                }
                
                // For incomplete registrations, continue the flow
                Auth::login($athlete);
                session(['login_time' => now()]);
                return redirect()->route('registration.flow')->with('success', 'Google authentication successful! Continue with your registration.');
            }
            
            // Check if email exists with different Google ID
            $existingAthlete = Athlete::where('email', $googleUser->getEmail())->first();
            if ($existingAthlete) {
                Log::warning('Google OAuth blocked - email exists with different Google ID', [
                    'google_email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'existing_athlete_id' => $existingAthlete->id,
                    'existing_google_id' => $existingAthlete->google_id
                ]);
                
                return redirect()->route('welcome')->with('error', 'This email is already registered with a different Google account. Please contact support.');
            }
            
            // Create new athlete
            $athlete = Athlete::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'email_verified_at' => now(),
                'password' => bcrypt(Str::random(24)),
                'role' => 'athlete',
                'source' => 'google',
                'aadhaar_status' => 'pending',
                'is_approved' => false
            ]);
            
            Auth::login($athlete);
            session(['login_time' => now()]);
            
            Log::info('New athlete registered via Google OAuth', ['athlete_id' => $athlete->id, 'email' => $athlete->email]);
            
            return redirect()->route('registration.flow')->with('success', 'Google authentication successful! Please complete your registration process.');
            
        } catch (\Exception $e) {
            Log::error('Google OAuth callback failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return redirect()->route('welcome')->with('error', 'Authentication failed. Please try again.');
        }
    }
}