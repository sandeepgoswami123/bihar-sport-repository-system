<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Services\CashfreeService;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Mail\ReRegistrationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    protected $cashfreeService;

    public function __construct(CashfreeService $cashfreeService)
    {
        $this->cashfreeService = $cashfreeService;
    }

    public function showRegistrationFlow()
    {
        try {
            if (!Auth::check()) {
                return redirect()->route('welcome');
            }

            /** @var \App\Models\Athlete $athlete */
            $athlete = Auth::user();
            
            if (!$athlete) {
                Auth::logout();
                return redirect()->route('welcome')->with('message', 'Your registration was auto-rejected. You can start a new registration.');
            }
            
            return view('frontend.registration.flow', compact('athlete'));
        } catch (\Exception $e) {
            Log::error('Registration flow error', ['error' => $e->getMessage()]);
            return redirect()->route('welcome')->with('error', 'Please try again.');
        }
    }
    


    public function generateAadhaarOtp(Request $request)
    {
        try {
            /** @var \App\Models\Athlete $athlete */
            $athlete = Auth::user();
            
            // Handle resend case
            if ($request->has('resend') && $request->resend) {
                // Try to get Aadhaar number from session first, then from athlete record
                $aadhaarNumber = session('registration.aadhaar_input') ?: $athlete->aadhaar_number;
                if (!$aadhaarNumber) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Session expired, please generate a new OTP by entering your Aadhaar number again.'
                    ]);
                }
            } else {
                // System-wide Aadhaar uniqueness check first
                if ($request->filled('aadhaar_number')) {
                    if (!\App\Services\ContactUniquenessService::isAadhaarUnique($request->aadhaar_number, 'athletes', Auth::id())) {
                        // Get detailed usage information for logging
                        $usageInfo = \App\Services\ContactUniquenessService::getFieldUsageInfo('aadhaar_number', $request->aadhaar_number);
                        
                        Log::warning('Aadhaar uniqueness violation attempt', [
                            'aadhaar_number' => 'XXXX-XXXX-' . substr($request->aadhaar_number, -4),
                            'athlete_id' => Auth::id(),
                            'athlete_email' => Auth::user()->email,
                            'usage_info' => $usageInfo,
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent()
                        ]);
                        
                        return response()->json([
                            'success' => false,
                            'message' => 'This Aadhaar number is already registered with another account.'
                        ]);
                    }
                }
                
                $request->validate([
                    'aadhaar_number' => [
                        'required',
                        'digits:12',
                        new \App\Rules\UniqueEncryptedAadhaar(Auth::id(), 'athletes')
                    ]
                ], [
                    'aadhaar_number.required' => 'Aadhaar number is required.',
                    'aadhaar_number.digits' => 'Aadhaar number must be exactly 12 digits.',
                ]);
                $aadhaarNumber = $request->aadhaar_number;
                
                // Additional check for pending registrations with same Aadhaar
                $existingAthletes = Athlete::whereNotNull('aadhaar_number')
                    ->where('id', '!=', Auth::id())
                    ->whereIn('aadhaar_status', ['verified', 'submitted_for_approval'])
                    ->where('is_approved', false)
                    ->get();
                    
                foreach ($existingAthletes as $existingAthlete) {
                    try {
                        $existingAadhaar = $existingAthlete->aadhaar_number; // This will decrypt automatically
                        if ($existingAadhaar === $aadhaarNumber) {
                            Log::warning('Aadhaar pending registration conflict', [
                                'aadhaar_number' => 'XXXX-XXXX-' . substr($aadhaarNumber, -4),
                                'current_athlete_id' => Auth::id(),
                                'existing_athlete_id' => $existingAthlete->id,
                                'existing_athlete_email' => $existingAthlete->email
                            ]);
                            
                            return response()->json([
                                'success' => false,
                                'message' => 'This Aadhaar number is already being used in another pending registration. Please wait for that registration to be processed or contact support.'
                            ]);
                        }
                    } catch (\Exception $e) {
                        // Skip if decryption fails
                        continue;
                    }
                }
                
                // Clear any existing session data for fresh OTP generation
                session()->forget(['registration.otp_ref', 'registration.aadhaar_input']);
            }
            
            // Generate OTP using Cashfree service
            $result = $this->cashfreeService->generateAadhaarOtp($aadhaarNumber);
            
            if ($result['success']) {
                // Store in session with longer expiry
                session([
                    'registration.otp_ref' => $result['ref_id'],
                    'registration.aadhaar_input' => $aadhaarNumber,
                    'registration.otp_generated_at' => now()->timestamp
                ]);
                
                // Also store in athlete record as backup
                $athlete->update([
                    'aadhaar_number' => $aadhaarNumber,
                    'aadhaar_ref' => $result['ref_id'],
                    'aadhaar_status' => 'otp_generated'
                ]);
            }
            
            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ]);
        } catch (\Exception $e) {
            Log::error('Aadhaar OTP generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'athlete_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to process request. Please try again.'
            ]);
        }
    }

    public function verifyAadhaarOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'aadhaar_number' => [
                'required',
                'digits:12',
                new \App\Rules\UniqueEncryptedAadhaar(Auth::id(), 'athletes')
            ]
        ], [
            'otp.required' => 'OTP is required.',
            'otp.digits' => 'OTP must be exactly 6 digits.',
            'aadhaar_number.required' => 'Aadhaar number is required.',
            'aadhaar_number.digits' => 'Aadhaar number must be exactly 12 digits.',
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        $aadhaarNumber = $request->aadhaar_number;

        // Get ref_id from session first, then from athlete record as fallback
        $ref = session('registration.otp_ref') ?: $athlete->aadhaar_ref;
        if (!$ref) {
            return response()->json([
                'success' => false, 
                'message' => 'Session expired, please generate a new OTP.'
            ], 422);
        }
        
        // Final uniqueness check before verification
        if (!\App\Services\ContactUniquenessService::isAadhaarUnique($aadhaarNumber, 'athletes', Auth::id())) {
            Log::warning('Aadhaar uniqueness violation during OTP verification', [
                'aadhaar_number' => 'XXXX-XXXX-' . substr($aadhaarNumber, -4),
                'athlete_id' => Auth::id(),
                'athlete_email' => Auth::user()->email
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'This Aadhaar number is already registered with another account.'
            ], 422);
        }
        
        // Verify OTP using Cashfree service
        $result = $this->cashfreeService->verifyAadhaarOtp($ref, $request->otp, $aadhaarNumber);
        
        if ($result['success'] && isset($result['data'])) {
            // Get the actual Aadhaar data from Cashfree response
            $cashfreeData = $result['data']['aadhaar_data'] ?? $result['data'];
            
            Log::info('Cashfree Aadhaar data received', ['data' => $cashfreeData]);
            
            // Process photo like federation project
            $base64Photo = null;
            if (!empty($cashfreeData['photo_link'])) {
                if (!preg_match('#^https?://#i', $cashfreeData['photo_link'])) {
                    $base64Photo = 'data:image/jpeg;base64,' . $cashfreeData['photo_link'];
                } else {
                    try {
                        $imgResponse = \Illuminate\Support\Facades\Http::get($cashfreeData['photo_link']);
                        if ($imgResponse->successful()) {
                            $mime = $imgResponse->header('Content-Type', 'image/jpeg');
                            $rawBody = $imgResponse->body();
                            $base64Photo = 'data:' . $mime . ';base64,' . base64_encode($rawBody);
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to fetch Aadhaar photo', ['error' => $e->getMessage()]);
                    }
                }
            }

            $splitAddress = $cashfreeData['split_address'] ?? [];

            // Handle landmark variations
            if (!isset($splitAddress['landmark'])) {
                if (isset($splitAddress['lm'])) {
                    $splitAddress['landmark'] = $splitAddress['lm'];
                } elseif (isset($splitAddress['landMark'])) {
                    $splitAddress['landmark'] = $splitAddress['landMark'];
                } elseif (isset($splitAddress['land_mark'])) {
                    $splitAddress['landmark'] = $splitAddress['land_mark'];
                }
            }

            // Handle pincode variations
            if (!isset($splitAddress['pc'])) {
                if (isset($splitAddress['pincode'])) {
                    $splitAddress['pc'] = $splitAddress['pincode'];
                } elseif (isset($splitAddress['postalCode'])) {
                    $splitAddress['pc'] = $splitAddress['postalCode'];
                } elseif (isset($splitAddress['po'])) {
                    $splitAddress['pc'] = $splitAddress['po'];
                }
            }

            $aadhaarDetails = [
                'name' => $cashfreeData['name'] ?? '',
                'dob' => $cashfreeData['dob'] ?? '',
                'gender' => $cashfreeData['gender'] ?? '',
                'care_of' => $cashfreeData['care_of'] ?? '',
                'address' => $cashfreeData['address'] ?? '',
                'split_address' => $splitAddress,
                'year_of_birth' => $cashfreeData['year_of_birth'] ?? '',
                'aadhaar_number' => $aadhaarNumber,
            ];
            
            Log::info('Processed Aadhaar details', ['details' => $aadhaarDetails]);
            
            $athlete->update([
                'name' => $aadhaarDetails['name'] ?: $athlete->name, // Update name with Aadhaar name
                'aadhaar_status' => 'verified',
                'aadhaar_data' => $aadhaarDetails,
                'aadhaar_photo' => $base64Photo
            ]);
            
            Log::info('Athlete updated with Aadhaar data', ['athlete_id' => $athlete->id, 'has_data' => !empty($aadhaarDetails)]);
            
            // Clear session data after successful verification
            session()->forget(['registration.otp_ref', 'registration.aadhaar_input', 'registration.otp_generated_at']);
            
            // Log KYC verification
            \App\Services\ActivityLogService::logAthlete(
                $athlete->id,
                $athlete->name,
                'verify_kyc',
                'athlete',
                $athlete->id,
                "Completed KYC verification"
            );
        }
        
        return response()->json($result);
    }

    public function sendEmailOtp(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                new \App\Rules\UniqueEmail(Auth::id(), 'athletes')
            ]
        ]);
        
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if ($athlete->email !== $request->email) {
            return response()->json(['success' => false, 'message' => 'Email does not match your account.']);
        }
        
        // Global validation check
        $validationErrors = \App\Services\GlobalValidationService::validateContacts(
            ['email' => $request->email], 
            'athletes', 
            Auth::id()
        );
        
        if (!empty($validationErrors)) {
            return response()->json([
                'success' => false, 
                'message' => $validationErrors['email']
            ]);
        }
        
        OtpService::generateOtp($request->email, 'email');
        
        return response()->json(['success' => true, 'message' => 'OTP sent to your email address.']);
    }
    
    public function verifyEmailOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        try {
            if (OtpService::verifyOtp($athlete->email, 'email', $request->otp)) {
                return response()->json(['success' => true, 'message' => 'Email verified successfully!']);
            }
            
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.']);
        } catch (\Exception $e) {
            Log::error('Email OTP verification failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.']);
        }
    }
    
    public function sendMobileOtp(Request $request)
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Global validation check first
        $validationErrors = \App\Services\GlobalValidationService::validateContacts(
            ['mobile' => $request->mobile], 
            'athletes', 
            Auth::id()
        );
        
        if (!empty($validationErrors)) {
            return response()->json([
                'success' => false, 
                'message' => $validationErrors['mobile']
            ]);
        }
        
        // Extract country code and phone number
        $mobile = $request->mobile;
        $countryCode = null;
        $phoneNumber = null;
        
        // Parse full number with country code
        if (preg_match('/^(\+\d{1,4})(\d+)$/', $mobile, $matches)) {
            $countryCode = $matches[1];
            $phoneNumber = $matches[2];
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid phone number format. Please include country code.'
            ]);
        }
        
        // Validate using PhoneValidationService
        $validation = \App\Services\PhoneValidationService::validatePhone($countryCode, $phoneNumber);
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message']
            ]);
        }
        
        $request->validate([
            'mobile' => [
                'required',
                'string',
                new \App\Rules\UniqueMobile(Auth::id(), 'athletes')
            ]
        ]);
        
        Log::info('Mobile OTP request initiated', [
            'mobile' => $request->mobile,
            'athlete_id' => $athlete->id,
            'athlete_email' => $athlete->email
        ]);
        
        try {
            $athlete->update(['phone' => $request->mobile]);
            Log::info('Athlete phone updated, generating OTP', ['mobile' => $request->mobile]);
            
            OtpService::generateOtp($request->mobile, 'mobile');
            
            Log::info('Mobile OTP generated and sent successfully', ['mobile' => $request->mobile]);
            
            return response()->json([
                'success' => true, 
                'message' => 'OTP sent successfully to your mobile number.'
            ]);
        } catch (\Exception $e) {
            Log::error('Mobile OTP generation failed', [
                'mobile' => $request->mobile,
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Unable to send OTP. Please check your internet connection and try again.'
            ]);
        }
    }
    
    public function verifyMobileOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete->phone) {
            return response()->json([
                'success' => false, 
                'message' => 'Mobile number not found. Please send OTP first.'
            ]);
        }
        
        try {
            if (OtpService::verifyOtp($athlete->phone, 'mobile', $request->otp)) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Mobile number verified successfully!'
                ]);
            }
            
            return response()->json([
                'success' => false, 
                'message' => 'Invalid OTP. Please check and try again.'
            ]);
        } catch (\Exception $e) {
            Log::error('Mobile OTP verification failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false, 
                'message' => 'Invalid OTP. Please check and try again.'
            ]);
        }
    }

    public function saveStateDocuments(Request $request)
    {
        $request->validate([
            'state_id' => 'required|string|max:255',
            'documents' => 'required|array|min:1',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        $documentPaths = [];
        
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $filename = time() . '_' . $key . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/athletes/documents', $filename, 'public');
                $documentPaths[$key] = $path;
            }
        }
        
        $athlete->update([
            'state_id' => $request->state_id,
            'documents' => $documentPaths
        ]);

        // Log state and documents save
        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'save_state_documents',
            'athlete',
            $athlete->id,
            "Saved state selection and documents"
        );

        return response()->json([
            'success' => true,
            'message' => 'State and documents saved successfully!'
        ]);
    }

    public function submitForApproval()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete->aadhaar_data || $athlete->is_approved) {
            return response()->json(['success' => false, 'message' => 'Invalid request.']);
        }
        
        // Mark as submitted for approval without changing aadhaar_status
        $athlete->update([
            'final_submission_status' => 'submitted',
            'submitted_for_approval_at' => now()
        ]);
        
        // Send notification to admins
        try {
            // Notify Super Admins
            $superAdmins = \App\Models\SuperAdmin::where('status', 'active')->get();
            foreach ($superAdmins as $admin) {
                Mail::to($admin->email)->send(new \App\Mail\AdminNotificationNewRegistration($athlete));
            }
            
            // Notify Federation Admins for the athlete's state
            if ($athlete->state_id) {
                $state = \App\Models\State::find($athlete->state_id);
                if ($state) {
                    $stateAdmins = \App\Models\StateAdmin::where('state_id', $state->code)
                        ->where('status', 'active')
                        ->get();
                        
                    foreach ($stateAdmins as $admin) {
                        Mail::to($admin->email)->send(new \App\Mail\AdminNotificationNewRegistration($athlete));
                    }
                    
                    Log::info('State admin notifications sent', [
                        'athlete_id' => $athlete->id,
                        'state_code' => $state->code,
                        'state_admins_count' => $stateAdmins->count()
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification email', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        // Log submission for approval
        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'submit_for_approval',
            'athlete',
            $athlete->id,
            "Submitted registration for admin approval"
        );

        return response()->json([
            'success' => true,
            'message' => 'Your registration has been submitted for admin approval. You will receive an email notification once approved.'
        ]);
    }

    public function completeRegistration()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete->is_approved || $athlete->unique_id) {
            return response()->json(['success' => false, 'message' => 'Invalid request.']);
        }
        
        // Generate unique registration ID and password
        $uniqueId = 'BSR' . date('Y') . str_pad($athlete->id, 6, '0', STR_PAD_LEFT);
        $password = Str::random(8);
        
        $athlete->update([
            'unique_id' => $uniqueId,
            'password' => bcrypt($password)
        ]);

        // Log registration completion
        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'complete_registration',
            'athlete',
            $athlete->id,
            "Completed registration after admin approval"
        );

        // Send credentials via email
        try {
            OtpService::sendCredentials($athlete->email, $uniqueId, $password);
            Log::info('Credentials email sent', [
                'athlete_id' => $athlete->id,
                'unique_id' => $uniqueId
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send credentials email', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration completed successfully! Your username and password have been sent to your registered email address.',
            'unique_id' => $uniqueId
        ]);
    }
    
    public function goBackToStep(Request $request)
    {
        $request->validate([
            'step' => 'required|integer|min:1|max:7'
        ]);
        
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Don't allow going back if already approved
        if ($athlete->is_approved) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify registration after approval.'
            ]);
        }
        
        $step = $request->step;
        
        // Reset data based on step
        switch ($step) {
            case 1: // Back to Google Login - reset everything
                $athlete->update([
                    'phone' => null,
                    'aadhaar_status' => 'pending',
                    'aadhaar_number' => null,
                    'aadhaar_ref' => null,
                    'aadhaar_data' => null,
                    'aadhaar_photo' => null
                ]);
                break;
                
            case 2: // Back to Email OTP - reset phone and aadhaar
                $athlete->update([
                    'phone' => null,
                    'aadhaar_status' => 'pending',
                    'aadhaar_number' => null,
                    'aadhaar_ref' => null,
                    'aadhaar_data' => null,
                    'aadhaar_photo' => null
                ]);
                break;
                
            case 3: // Back to Mobile OTP - reset aadhaar
                $athlete->update([
                    'aadhaar_status' => 'pending',
                    'aadhaar_number' => null,
                    'aadhaar_ref' => null,
                    'aadhaar_data' => null,
                    'aadhaar_photo' => null
                ]);
                break;
                
            case 4: // Back to Aadhaar KYC - reset submission status and clear session
                if ($athlete->aadhaar_status === 'submitted_for_approval') {
                    $athlete->update([
                        'aadhaar_status' => 'verified',
                        'aadhaar_ref' => null
                    ]);
                    // Clear session data to allow fresh OTP generation
                    session()->forget(['registration.otp_ref', 'registration.aadhaar_input']);
                }
                break;
                
            case 5: // Back to Personal Details - reset state and documents
                $athlete->update([
                    'state_id' => null,
                    'documents' => null
                ]);
                break;
                
            case 6: // Back to State & Documents - reset submission status
                if ($athlete->final_submission_status === 'submitted') {
                    $athlete->update([
                        'final_submission_status' => 'pending',
                        'submitted_for_approval_at' => null
                    ]);
                }
                break;
        }
        
        // Log the action
        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'go_back_step',
            'athlete',
            $athlete->id,
            "Went back to registration step {$step}"
        );
        
        return response()->json([
            'success' => true,
            'message' => 'Successfully went back to step ' . $step
        ]);
    }
    
    public function sendApprovalReminder()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete->submitted_for_approval_at || $athlete->is_approved || $athlete->is_rejected) {
            return response()->json(['success' => false, 'message' => 'Invalid request.']);
        }
        
        $now = now();
        $firstDeadline = $athlete->submitted_for_approval_at->copy()->addMinutes(10);
        $secondDeadline = $athlete->submitted_for_approval_at->copy()->addMinutes(15);
        
        try {
            // First deadline - send reminder
            if ($now >= $firstDeadline && !$athlete->first_reminder_sent_at) {
                // Send reminder to athlete
                \Illuminate\Support\Facades\Mail::to($athlete->email)
                    ->send(new \App\Mail\ApprovalReminderMail($athlete, false));
                
                // Send reminder to admins
                $superAdmins = \App\Models\SuperAdmin::all();
                foreach ($superAdmins as $admin) {
                    \Illuminate\Support\Facades\Mail::to($admin->email)
                        ->send(new \App\Mail\ApprovalReminderMail($athlete, true));
                }
                
                if ($athlete->state_id) {
                    $stateAdmins = \App\Models\StateAdmin::where('state_id', $athlete->state_id)
                        ->where('status', 'active')
                        ->get();
                        
                    foreach ($stateAdmins as $admin) {
                        \Illuminate\Support\Facades\Mail::to($admin->email)
                            ->send(new \App\Mail\ApprovalReminderMail($athlete, true));
                    }
                }
                
                $athlete->update(['first_reminder_sent_at' => $now]);
                
                \App\Services\ActivityLogService::logAthlete(
                    $athlete->id,
                    $athlete->name,
                    'send_first_reminder',
                    'athlete',
                    $athlete->id,
                    "Sent first approval reminder"
                );
                
                return response()->json([
                    'success' => true,
                    'message' => 'First reminder sent to administrators.'
                ]);
            }
            
            // Second deadline - auto reject and send re-registration email
            if ($now >= $secondDeadline && !$athlete->second_reminder_sent_at) {
                // Send re-registration email to athlete before deletion
                \Illuminate\Support\Facades\Mail::to($athlete->email)
                    ->send(new \App\Mail\ReRegistrationMail($athlete, false));
                
                // Send notification to admins
                $superAdmins = \App\Models\SuperAdmin::all();
                foreach ($superAdmins as $admin) {
                    \Illuminate\Support\Facades\Mail::to($admin->email)
                        ->send(new \App\Mail\ReRegistrationMail($athlete, true));
                }
                
                if ($athlete->state_id) {
                    $stateAdmins = \App\Models\StateAdmin::where('state_id', $athlete->state_id)
                        ->where('status', 'active')
                        ->get();
                        
                    foreach ($stateAdmins as $admin) {
                        \Illuminate\Support\Facades\Mail::to($admin->email)
                            ->send(new \App\Mail\ReRegistrationMail($athlete, true));
                    }
                }
                
                // Create rejected athlete record for admin tracking
                \App\Models\RejectedAthlete::create([
                    'name' => $athlete->full_name ?: $athlete->name,
                    'email' => $athlete->email,
                    'phone' => $athlete->phone,
                    'aadhaar_number' => $athlete->aadhaar_number,
                    'aadhaar_data' => $athlete->aadhaar_data,
                    'state_id' => $athlete->state_id,
                    'source' => $athlete->source ?? 'google',
                    'documents' => $athlete->documents,
                    'rejected_at' => $now,
                    'rejected_by' => null, // System auto-rejection
                    'rejection_reason' => 'Registration Auto-Rejected - No admin response within deadline',
                    'original_created_at' => $athlete->created_at
                ]);
                
                // Log athlete auto-rejection using system activity log
                \App\Services\ActivityLogService::logSystem(
                    'system',
                    0,
                    'System',
                    'auto_reject',
                    'athlete',
                    $athlete->id,
                    "Auto-rejected athlete: {$athlete->name} - No admin response within deadline"
                );
                
                // Delete from main athletes table (following existing rejection pattern)
                $athlete->delete();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Registration has been auto-rejected. You can start a new registration.'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'No action needed at this time.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send approval reminder', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process request. Please try again later.'
            ]);
        }
    }
    
    public function updateState(Request $request)
    {
        $request->validate([
            'state_id' => 'required|string|max:255'
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if ($athlete->is_approved || $athlete->final_submission_status === 'submitted') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update state after submission.'
            ]);
        }
        
        $athlete->update(['state_id' => $request->state_id]);

        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'update_state',
            'athlete',
            $athlete->id,
            "Updated state selection"
        );

        return response()->json([
            'success' => true,
            'message' => 'State updated successfully!'
        ]);
    }

    public function updateDocuments(Request $request)
    {
        $request->validate([
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if ($athlete->is_approved || $athlete->final_submission_status === 'submitted') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update documents after submission.'
            ]);
        }
        
        $documentPaths = [];
        
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $filename = time() . '_' . $key . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/athletes/documents', $filename, 'public');
                $documentPaths[$key] = $path;
            }
        }
        
        $athlete->update(['documents' => $documentPaths]);

        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'update_documents',
            'athlete',
            $athlete->id,
            "Updated documents"
        );

        return response()->json([
            'success' => true,
            'message' => 'Documents updated successfully!'
        ]);
    }

    public function checkStatus()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        if (!$athlete) {
            return response()->json([
                'success' => false,
                'message' => 'Athlete not found.',
                'redirect' => route('welcome')
            ]);
        }
        
        return response()->json([
            'success' => true,
            'athlete' => [
                'is_approved' => $athlete->is_approved,
                'is_rejected' => $athlete->is_rejected,
                'aadhaar_status' => $athlete->aadhaar_status,
                'submitted_for_approval_at' => $athlete->submitted_for_approval_at,
                'first_reminder_sent_at' => $athlete->first_reminder_sent_at,
                'second_reminder_sent_at' => $athlete->second_reminder_sent_at
            ]
        ]);
    }
}