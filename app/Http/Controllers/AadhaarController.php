<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Services\CashfreeService;
use App\Rules\UniqueEncryptedAadhaar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AadhaarController extends Controller
{
    private $cashfreeService;

    public function __construct(CashfreeService $cashfreeService)
    {
        $this->cashfreeService = $cashfreeService;
    }

    public function showForm()
    {
        /** @var Athlete $athlete */
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if ($athlete->is_approved) {
            return redirect()->route('dashboard')->with('success', 'Your account is already verified and approved.');
        }
        
        // Check if user should be in registration flow instead
        if (!$athlete->email_verified_at || !$athlete->phone_verified_at) {
            return redirect()->route('registration.flow')->with('message', 'Please complete the registration steps in order.');
        }

        return view('frontend.aadhaar.form', compact('athlete'));
    }

    public function generateOtp(Request $request)
    {
        try {
            $request->validate([
                'aadhaar_number' => ['required', 'digits:12', new UniqueEncryptedAadhaar(Auth::id())]
            ]);

            /** @var Athlete $athlete */
            /** @var \App\Models\Athlete $athlete */
            $athlete = Auth::user();
            
            // Call Cashfree API
            $result = $this->cashfreeService->generateAadhaarOtp($request->aadhaar_number);
            
            if ($result['success']) {
                $athlete->update([
                    'aadhaar_number' => $request->aadhaar_number,
                    'aadhaar_ref' => $result['ref_id'],
                    'aadhaar_status' => 'otp_generated'
                ]);
            }
            
            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->validator->errors();
            $message = $errors->first();
            
            Log::info('Aadhaar validation failed', [
                'aadhaar' => substr($request->aadhaar_number ?? '', 0, 4) . '****',
                'errors' => $errors->toArray()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            Log::error('Aadhaar OTP generation failed', [
                'error' => $e->getMessage(),
                'aadhaar' => substr($request->aadhaar_number ?? '', 0, 4) . '****'
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to generate OTP. Please try again.'
            ]);
        }
    }

    public function submitOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'ref_id' => 'required'
        ]);

        /** @var Athlete $athlete */
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Call Cashfree API with aadhaar_number parameter
        $result = $this->cashfreeService->verifyAadhaarOtp($request->ref_id, $request->otp, $athlete->aadhaar_number);
        
        if ($result['success']) {
            $athlete->update([
                'aadhaar_status' => 'verified'
            ]);
            
            $result['message'] = 'Aadhaar verified successfully! Waiting for admin approval.';
        }
        
        return response()->json($result);
    }

    public function resendOtp(Request $request)
    {
        /** @var Athlete $athlete */
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete->aadhaar_number) {
            return response()->json([
                'success' => false,
                'message' => 'No Aadhaar number found. Please start the verification process again.'
            ]);
        }
        
        // Call Cashfree API to resend OTP
        $result = $this->cashfreeService->generateAadhaarOtp($athlete->aadhaar_number);
        
        if ($result['success']) {
            $athlete->update([
                'aadhaar_ref' => $result['ref_id'],
                'aadhaar_status' => 'otp_generated'
            ]);
            
            $result['message'] = 'OTP resent successfully.';
        }
        
        return response()->json($result);
    }
}