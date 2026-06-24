<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ContactUniquenessService;

class ValidationController extends Controller
{
    /**
     * Real-time Aadhaar uniqueness validation
     */
    public function validateAadhaar(Request $request)
    {
        $request->validate([
            'aadhaar_number' => 'required|digits:12'
        ]);

        $aadhaarNumber = $request->aadhaar_number;
        $excludeId = Auth::check() ? Auth::id() : null;

        // Check system-wide uniqueness
        $isUnique = ContactUniquenessService::isAadhaarUnique($aadhaarNumber, 'athletes', $excludeId);

        if (!$isUnique) {
            return response()->json([
                'valid' => false,
                'message' => 'This Aadhaar number is already registered with another email in the system.'
            ]);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Aadhaar number is available.'
        ]);
    }

    /**
     * Real-time email uniqueness validation
     */
    public function validateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;
        $excludeId = Auth::check() ? Auth::id() : null;
        $userType = 'athletes';

        if (Auth::check()) {
            $user = Auth::user();
            if ($user instanceof \App\Models\StateAdmin) {
                $userType = 'state_admins';
            } elseif ($user instanceof \App\Models\SuperAdmin) {
                $userType = 'super_admins';
            }
        }

        $isUnique = ContactUniquenessService::isEmailUnique($email, $userType, $excludeId);

        if (!$isUnique) {
            return response()->json([
                'valid' => false,
                'message' => 'This email is already registered in the system.'
            ]);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Email is available.'
        ]);
    }

    /**
     * Real-time mobile uniqueness validation
     */
    public function validateMobile(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|min:10|max:15'
        ]);

        $mobile = $request->mobile;
        $excludeId = Auth::check() ? Auth::id() : null;
        $userType = 'athletes';

        if (Auth::check()) {
            $user = Auth::user();
            if ($user instanceof \App\Models\StateAdmin) {
                $userType = 'state_admins';
            } elseif ($user instanceof \App\Models\SuperAdmin) {
                $userType = 'super_admins';
            }
        }

        $isUnique = ContactUniquenessService::isPhoneUnique($mobile, $userType, $excludeId);

        if (!$isUnique) {
            return response()->json([
                'valid' => false,
                'message' => 'This mobile number is already registered in the system.'
            ]);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Mobile number is available.'
        ]);
    }
}