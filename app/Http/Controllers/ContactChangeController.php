<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Services\ContactChangeService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;

class ContactChangeController extends Controller
{
    public function requestChange(Request $request)
    {
        // Check if user is authenticated
        if (!AuthService::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required'], 401);
        }
        
        $user = AuthService::user();
        $userType = AuthService::getUserType();
        
        // Block Super Admins
        if (AuthService::isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Super Admin contacts cannot be changed'], 403);
        }

        try {
            $request->validate([
                'field_type' => 'required|in:email,phone',
                'new_value' => [
                    'required',
                    $request->field_type === 'email' ? 'email' : 'regex:/^(\+91[6-9]\d{9}|[6-9]\d{9})$/'
                ]
            ], [
                'field_type.required' => 'Contact type is required.',
                'field_type.in' => 'Invalid contact type. Only email or phone is allowed.',
                'new_value.required' => $request->field_type === 'email' ? 'Email address is required.' : 'Phone number is required.',
                'new_value.email' => 'Please enter a valid email address.',
                'new_value.regex' => 'Please enter a valid 10-digit Indian mobile number (with or without +91).'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->validator->errors()->all();
            return response()->json(['success' => false, 'message' => $errors[0]], 422);
        }

        // Rate limiting
        $key = "contact-change:{$userType}:{$user->id}:{$request->field_type}";
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false, 
                'message' => "Too many attempts. Try again in {$seconds} seconds."
            ], 429);
        }

        try {
            // Normalize phone number format
            $newValue = $request->new_value;
            if ($request->field_type === 'phone') {
                $newValue = preg_replace('/[^0-9]/', '', $newValue);
                if (strlen($newValue) === 10) {
                    $newValue = '+91' . $newValue;
                } elseif (strlen($newValue) === 12 && substr($newValue, 0, 2) === '91') {
                    $newValue = '+' . $newValue;
                }
            }
            
            ContactChangeService::initiateChange($user, $userType, $request->field_type, $newValue, $request);
            RateLimiter::hit($key, 300); // 5 minutes
            
            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully. Check your ' . $request->field_type . '.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            Log::error('Contact change request failed', [
                'user_id' => $user->id,
                'user_type' => $userType,
                'field_type' => $request->field_type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return specific error message from service
            $message = $e->getMessage();
            if (empty($message) || str_contains($message, 'Undefined') || str_contains($message, 'Call to')) {
                $message = 'Unable to process your request. Please try again later.';
            }
            
            return response()->json(['success' => false, 'message' => $message], 400);
        }
    }

    public function verifyChange(Request $request)
    {
        // Check if user is authenticated
        if (!AuthService::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required'], 401);
        }
        
        $user = AuthService::user();
        $userType = AuthService::getUserType();
        
        if (AuthService::isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Super Admin contacts cannot be changed'], 403);
        }

        try {
            $request->validate([
                'field_type' => 'required|in:email,phone',
                'otp' => 'required|string|size:6'
            ], [
                'field_type.required' => 'Contact type is required.',
                'field_type.in' => 'Invalid contact type.',
                'otp.required' => 'OTP is required.',
                'otp.string' => 'OTP must be a valid number.',
                'otp.size' => 'OTP must be exactly 6 digits.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->validator->errors()->all();
            return response()->json(['success' => false, 'message' => $errors[0]], 422);
        }

        try {
            ContactChangeService::verifyAndApply($user, $userType, $request->field_type, $request->otp, $request);
            
            return response()->json([
                'success' => true,
                'message' => ucfirst($request->field_type) . ' updated successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            Log::error('Contact change verification failed', [
                'user_id' => $user->id,
                'user_type' => $userType,
                'field_type' => $request->field_type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return specific error message from service
            $message = $e->getMessage();
            if (empty($message) || str_contains($message, 'Undefined') || str_contains($message, 'Call to')) {
                $message = 'Unable to verify OTP. Please try again later.';
            }
            
            return response()->json(['success' => false, 'message' => $message], 400);
        }
    }
}