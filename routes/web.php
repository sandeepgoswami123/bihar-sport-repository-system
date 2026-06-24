<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AadhaarController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Middleware\CheckRejectedAthlete;
use App\Http\Middleware\CheckSuspendedAthlete;
use App\Http\Middleware\CheckUserStatus;

// Frontend Routes
Route::get('/', function(){ return view('frontend.index'); })->name('welcome');
Route::get('/kyc-guide', function(){ return view('frontend.kyc-guide'); })->name('kyc.guide');

// Registration Flow
Route::get('/registration', [RegistrationController::class, 'showRegistrationFlow'])->middleware(CheckRejectedAthlete::class)->name('registration.flow');
Route::post('/registration/send-email-otp', [RegistrationController::class, 'sendEmailOtp'])->name('registration.send-email-otp');
Route::post('/registration/verify-email-otp', [RegistrationController::class, 'verifyEmailOtp'])->name('registration.verify-email-otp');
Route::post('/registration/send-mobile-otp', [RegistrationController::class, 'sendMobileOtp'])->name('registration.send-mobile-otp');
Route::post('/registration/verify-mobile-otp', [RegistrationController::class, 'verifyMobileOtp'])->name('registration.verify-mobile-otp');
Route::post('/registration/generate-otp', [RegistrationController::class, 'generateAadhaarOtp'])->name('registration.generate-otp');
Route::post('/registration/verify-otp', [RegistrationController::class, 'verifyAadhaarOtp'])->name('registration.verify-otp');
Route::post('/registration/save-state-documents', [RegistrationController::class, 'saveStateDocuments'])->middleware('auth')->name('registration.save-state-documents');
Route::post('/registration/update-state', [RegistrationController::class, 'updateState'])->middleware('auth')->name('registration.update-state');
Route::post('/registration/update-documents', [RegistrationController::class, 'updateDocuments'])->middleware('auth')->name('registration.update-documents');
Route::post('/registration/submit-for-approval', [RegistrationController::class, 'submitForApproval'])->middleware('auth')->name('registration.submit-for-approval');
Route::post('/registration/complete', [RegistrationController::class, 'completeRegistration'])->middleware('auth')->name('registration.complete');


// Registration status check
Route::get('/registration-status', function() {
    if (!Auth::check()) {
        return redirect()->route('welcome');
    }
    
    // Redirect to registration flow for step-by-step process
    return redirect()->route('registration.flow');
})->name('registration.status');

// Login routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Password Reset - Athlete
Route::get('password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('password/email', [PasswordResetController::class, 'sendAthleteResetLink'])->name('password.email');
Route::get('password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');



// Register page (Google OAuth only)
Route::get('/register', function() {
    return view('frontend.auth.register');
})->name('register');

// Google OAuth
Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');

// Authenticated frontend routes
Route::middleware(['auth', 'check.user.status', CheckRejectedAthlete::class, CheckSuspendedAthlete::class])->group(function(){
    // Password Change (First Time Login)
    Route::get('change-password', [PasswordChangeController::class, 'show'])->name('password.change.form');
    Route::post('change-password', [PasswordChangeController::class, 'update'])->name('password.change');
    
    // KYC Process
    Route::get('aadhaar', [AadhaarController::class, 'showForm'])->middleware('registration.flow')->name('aadhaar.form');
    Route::post('aadhaar/generate', [AadhaarController::class, 'generateOtp'])->name('aadhaar.generate');
    Route::post('aadhaar/submit', [AadhaarController::class, 'submitOtp'])->name('aadhaar.submit');
    Route::post('aadhaar/resend', [AadhaarController::class, 'resendOtp'])->name('aadhaar.resend');
    
    // AJAX route for getting coaches by academy
    Route::get('api/coaches-by-academy', [\App\Http\Controllers\AthleteDashboardController::class, 'getCoachesByAcademy'])->name('api.coaches-by-academy');
});



// Send Approval Reminder
Route::post('send-approval-reminder', [RegistrationController::class, 'sendApprovalReminder'])->middleware(['auth', CheckRejectedAthlete::class])->name('send.approval.reminder');

// Check Registration Status
Route::get('check-registration-status', [RegistrationController::class, 'checkStatus'])->middleware(['auth', CheckRejectedAthlete::class])->name('check.registration.status');

// Real-time Validation Routes
Route::post('validate/aadhaar', [\App\Http\Controllers\ValidationController::class, 'validateAadhaar'])->name('validate.aadhaar');
Route::post('validate/email', [\App\Http\Controllers\ValidationController::class, 'validateEmail'])->name('validate.email');
Route::post('validate/mobile', [\App\Http\Controllers\ValidationController::class, 'validateMobile'])->name('validate.mobile');

// File serving route
Route::get('files/{path}', [\App\Http\Controllers\FileController::class, 'serve'])->where('path', '.*')->name('files.serve');

// Contact Change Routes
Route::middleware(['web'])->group(function() {
    Route::post('/contact/change/request', [\App\Http\Controllers\ContactChangeController::class, 'requestChange'])->name('contact.change.request');
    Route::post('/contact/change/verify', [\App\Http\Controllers\ContactChangeController::class, 'verifyChange'])->name('contact.change.verify');
});

// API Routes for Academy
Route::prefix('api')->group(function() {
    Route::get('/athletes/search/{unique_id}', function($unique_id) {
        $userRole = request('user_role', 'athlete');
        
        $athlete = \App\Models\Athlete::with('state')
            ->where('unique_id', $unique_id)
            ->where('is_approved', true)
            ->where('user_role', $userRole)
            ->first();
        
        if ($athlete) {
            // Get academy athlete data if exists
            $academyAthlete = \App\Models\AcademyAthlete::with(['academy', 'state'])
                ->where('unique_id', $unique_id)
                ->first();
            
            // Get academy coach data if exists
            $academyCoach = \App\Models\AcademyCoach::with(['academy', 'state'])
                ->where('unique_id', $unique_id)
                ->first();
            
            // Get academy scientist data if exists
            $academyScientist = \App\Models\AcademyScientist::with(['academy', 'state'])
                ->where('unique_id', $unique_id)
                ->first();
            
            // Get discipline names if academy athlete exists
            $disciplineNames = [];
            if ($academyAthlete && $academyAthlete->academy) {
                $sportsListNames = $academyAthlete->academy->sports_list_names ?? [];
                foreach ($academyAthlete->discipline as $disciplineId) {
                    $disciplineNames[] = $sportsListNames[$disciplineId] ?? $disciplineId;
                }
            }
            
            // Get discipline names for coach
            $coachDisciplineNames = [];
            if ($academyCoach && $academyCoach->academy) {
                $sportsListNames = $academyCoach->academy->sports_list_names ?? [];
                foreach ($academyCoach->discipline as $disciplineId) {
                    $coachDisciplineNames[] = $sportsListNames[$disciplineId] ?? $disciplineId;
                }
            }
            
            // Get discipline names for scientist
            $scientistDisciplineNames = [];
            if ($academyScientist && $academyScientist->academy) {
                $sportsListNames = $academyScientist->academy->sports_list_names ?? [];
                foreach ($academyScientist->discipline as $disciplineId) {
                    $scientistDisciplineNames[] = $sportsListNames[$disciplineId] ?? $disciplineId;
                }
            }
            
            return response()->json([
                'success' => true,
                'athlete' => [
                    'id' => $athlete->id,
                    'unique_id' => $athlete->unique_id,
                    'name' => $athlete->name,
                    'email' => $athlete->email,
                    'email_verified_at' => $athlete->email_verified_at,
                    'phone' => $athlete->phone,
                    'phone_verified_at' => $athlete->phone_verified_at,
                    'mobile' => $athlete->phone,
                    'gender' => $athlete->gender,
                    'dob' => $athlete->dob ? $athlete->dob->format('d M Y') : null,
                    'father_name' => $athlete->father_name,
                    'blood_group' => $athlete->blood_group,
                    'bio' => $athlete->bio,
                    'photo' => $athlete->photo_url,
                    'aadhaar_photo' => $athlete->aadhaar_photo,
                    'address' => $athlete->address,
                    'aadhaar_number' => $athlete->aadhaar_number,
                    'aadhaar_ref' => $athlete->aadhaar_ref,
                    'aadhaar_status' => $athlete->aadhaar_status,
                    'aadhaar_data' => $athlete->aadhaar_data,
                    'state_id' => $athlete->state_id,
                    'state_name' => $athlete->state ? $athlete->state->name : null,
                    'sports' => $athlete->sports,
                    'documents' => $athlete->documents,
                    'user_role' => $athlete->user_role,
                    'role' => $athlete->role,
                    'status' => $athlete->status,
                    'is_approved' => $athlete->is_approved,
                    'approved_at' => $athlete->approved_at,
                    'source' => $athlete->source,
                    'created_at' => $athlete->created_at,
                    'updated_at' => $athlete->updated_at,
                    'height' => $athlete->height,
                    'weight' => $athlete->weight,
                    'education' => $athlete->education,
                    'medical_history' => $athlete->medical_history,
                    'kit_details' => $athlete->kit_details,
                    'bank_info' => $athlete->bank_info,
                    'languages' => $athlete->languages,
                    'success_story' => $athlete->success_story,

                    'achievements' => $athlete->achievements,
                    'academy_id' => $athlete->academy_id,
                    'academy_name' => $athlete->academy ? $athlete->academy->name : null,
                    'coach_id' => $athlete->coach_id,
                    'coach_name' => $athlete->coach ? $athlete->coach->name : null,
                    'academy_athlete' => $academyAthlete ? [
                        'academy_name' => $academyAthlete->academy ? $academyAthlete->academy->name : null,
                        'academy_unique_id' => $academyAthlete->academy ? $academyAthlete->academy->unique_id : null,
                        'discipline' => $disciplineNames,
                        'doj' => $academyAthlete->doj ? $academyAthlete->doj->format('d M Y') : null,
                        'period_upto' => $academyAthlete->period_upto ? $academyAthlete->period_upto->format('d M Y') : null,
                        'academy_type' => $academyAthlete->academy_type,
                        'location_category' => $academyAthlete->location_category,
                        'status' => $academyAthlete->status,
                        'source' => $academyAthlete->source,
                        'mashal_id' => $academyAthlete->mashal_id,
                        'transferred_from_academy_id' => $academyAthlete->transferred_from_academy_id,
                    ] : null,
                    'academy_coach' => $academyCoach ? [
                        'academy_name' => $academyCoach->academy ? $academyCoach->academy->name : null,
                        'academy_unique_id' => $academyCoach->academy ? $academyCoach->academy->unique_id : null,
                        'academy_state' => $academyCoach->academy && $academyCoach->academy->state ? $academyCoach->academy->state->name : null,
                        'discipline' => $coachDisciplineNames,
                        'doj' => $academyCoach->doj ? $academyCoach->doj->format('d M Y') : null,
                        'period_upto' => $academyCoach->period_upto ? $academyCoach->period_upto->format('d M Y') : null,
                        'academy_type' => $academyCoach->academy_type,
                        'location_category' => $academyCoach->location_category,
                        'status' => $academyCoach->status,
                        'state_name' => $academyCoach->state ? $academyCoach->state->name : null,
                    ] : null,
                    'academy_scientist' => $academyScientist ? [
                        'academy_name' => $academyScientist->academy ? $academyScientist->academy->name : null,
                        'academy_unique_id' => $academyScientist->academy ? $academyScientist->academy->unique_id : null,
                        'academy_state' => $academyScientist->academy && $academyScientist->academy->state ? $academyScientist->academy->state->name : null,
                        'discipline' => $scientistDisciplineNames,
                        'category' => $academyScientist->category,
                        'doj' => $academyScientist->doj ? $academyScientist->doj->format('d M Y') : null,
                        'period_upto' => $academyScientist->period_upto ? $academyScientist->period_upto->format('d M Y') : null,
                        'academy_type' => $academyScientist->academy_type,
                        'location_category' => $academyScientist->location_category,
                        'status' => $academyScientist->status,
                        'state_name' => $academyScientist->state ? $academyScientist->state->name : null,
                    ] : null,
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => ucfirst($userRole) . ' not found'
        ]);
    });
    
    Route::get('/athletes/list', function() {
        $userRole = request('user_role', 'athlete');
        
        $athletes = \App\Models\Athlete::where('is_approved', true)
            ->where('user_role', $userRole)
            ->select('unique_id', 'name', 'email', 'gender', 'phone', 'state_id')
            ->orderBy('name')
            ->get()
            ->map(function($athlete) {
                return [
                    'unique_id' => $athlete->unique_id,
                    'name' => $athlete->name,
                    'email' => $athlete->email,
                    'gender' => $athlete->gender,
                    'mobile' => $athlete->phone,
                    'state_id' => $athlete->state_id
                ];
            });
        
        return response()->json([
            'success' => true,
            'athletes' => $athletes
        ]);
    });
});

// Unified Admin Login Routes
Route::get('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'login']);
Route::post('/admin/logout', [\App\Http\Controllers\AdminLoginController::class, 'logout'])->name('admin.logout');

// Academy Login Redirects
Route::get('/academy/login', function() {
    return redirect()->route('admin.login');
})->name('academy.login');

// Officer Login Redirects  
Route::get('/officer/login', function() {
    return redirect()->route('admin.login');
});

// Academy Routes
Route::prefix('academy')->name('academy.')->group(function() {
    // Academy Logout Route
    Route::post('/logout', [\App\Http\Controllers\AdminLoginController::class, 'logout'])->name('logout');
    
    // Academy Dashboard Routes (Protected)
    Route::middleware(['auth:academy'])->group(function() {
        Route::get('/dashboard', [\App\Http\Controllers\Academy\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\Academy\DashboardController::class, 'profile'])->name('profile');
        Route::get('/athletes', [\App\Http\Controllers\Academy\DashboardController::class, 'athletes'])->name('athletes');
        Route::get('/athletes/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'viewAthlete'])->name('athletes.view');
        Route::post('/athletes', [\App\Http\Controllers\Academy\DashboardController::class, 'storeAthlete'])->name('athletes.store');
        Route::get('/athletes/{id}/edit', [\App\Http\Controllers\Academy\DashboardController::class, 'editAthlete'])->name('athletes.edit');
        Route::put('/athletes/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'updateAthlete'])->name('athletes.update');
        Route::delete('/athletes/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'deleteAthlete'])->name('athletes.delete');
        Route::post('/athletes/{id}/transfer', [\App\Http\Controllers\Academy\DashboardController::class, 'transferAthlete'])->name('athletes.transfer');
        
        Route::get('/coaches', [\App\Http\Controllers\Academy\DashboardController::class, 'coaches'])->name('coaches');
        Route::get('/coaches/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'viewCoach'])->name('coaches.view');
        Route::post('/coaches', [\App\Http\Controllers\Academy\DashboardController::class, 'storeCoach'])->name('coaches.store');
        Route::get('/coaches/{id}/edit', [\App\Http\Controllers\Academy\DashboardController::class, 'editCoach'])->name('coaches.edit');
        Route::put('/coaches/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'updateCoach'])->name('coaches.update');
        Route::delete('/coaches/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'deleteCoach'])->name('coaches.delete');
        Route::post('/coaches/{id}/transfer', [\App\Http\Controllers\Academy\DashboardController::class, 'transferCoach'])->name('coaches.transfer');
        
        Route::get('/sports-scientists', [\App\Http\Controllers\Academy\DashboardController::class, 'sportsScientists'])->name('sports-scientists');
        Route::get('/sports-scientists/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'viewScientist'])->name('sports-scientists.view');
        Route::post('/sports-scientists', [\App\Http\Controllers\Academy\DashboardController::class, 'storeScientist'])->name('sports-scientists.store');
        Route::get('/sports-scientists/{id}/edit', [\App\Http\Controllers\Academy\DashboardController::class, 'editScientist'])->name('sports-scientists.edit');
        Route::put('/sports-scientists/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'updateScientist'])->name('sports-scientists.update');
        Route::delete('/sports-scientists/{id}', [\App\Http\Controllers\Academy\DashboardController::class, 'deleteScientist'])->name('sports-scientists.delete');
        Route::post('/sports-scientists/{id}/transfer', [\App\Http\Controllers\Academy\DashboardController::class, 'transferScientist'])->name('sports-scientists.transfer');
        
        Route::get('/transfer-history', [\App\Http\Controllers\Academy\DashboardController::class, 'transferHistory'])->name('transfer-history');
    });
});

// API route for academies list
Route::get('/api/academies/list', function() {
    $currentAcademyId = Auth::guard('academy')->id();
    $academies = \App\Models\Academy::where('id', '!=', $currentAcademyId)
        ->where('status', 'active')
        ->select('id', 'name', 'unique_id')
        ->orderBy('name')
        ->get();
    
    return response()->json(['academies' => $academies]);
})->middleware('auth:academy');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth:super_admin,state_admin'])->group(function() {
    // Proposal Routes
    Route::get('/proposals/{id}/return-comments', [\App\Http\Controllers\Admin\ProposalController::class, 'getReturnComments'])->name('proposals.return-comments');
    Route::get('/proposals/stakeholder/search', [\App\Http\Controllers\Admin\ProposalController::class, 'searchStakeholder'])->name('proposals.stakeholder.search');
    
    // Eklavya Portal Routes
    Route::prefix('eklavya')->name('eklavya.')->group(function() {
        Route::prefix('academy')->name('academy.')->group(function() {
            Route::get('/create', [\App\Http\Controllers\Admin\AcademyController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Admin\AcademyController::class, 'store'])->name('store');
            Route::get('/view', [\App\Http\Controllers\Admin\AcademyController::class, 'index'])->name('view');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\AcademyController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\AcademyController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\AcademyController::class, 'destroy'])->name('destroy');
            Route::get('/districts', [\App\Http\Controllers\Admin\AcademyController::class, 'getDistricts'])->name('districts');
        });
    });
});

