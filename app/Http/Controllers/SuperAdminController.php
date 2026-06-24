<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\Role;
use App\Models\Permission;
use App\Models\StateAdmin;
use App\Services\PermissionService;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;


class SuperAdminController extends Controller
{
    private function getCurrentUser()
    {
        return AuthService::user();
    }
    
    private function getStateId()
    {
        return AuthService::getStateId();
    }

    public function dashboard()
    {
        if (AuthService::isSuperAdmin()) {
            return $this->superAdminDashboard();
        } else {
            return $this->stateAdminDashboard();
        }
    }
    
    private function superAdminDashboard()
    {
        $user = $this->getCurrentUser();
        
        // Super Admin sees all data
        $statsQuery = "SELECT 
            COUNT(*) as total_athletes,
            SUM(CASE WHEN (aadhaar_status = 'verified' OR final_submission_status = 'submitted') AND is_approved = 0 THEN 1 ELSE 0 END) as pending_approvals,
            SUM(CASE WHEN aadhaar_status = 'verified' THEN 1 ELSE 0 END) as verified_athletes,
            SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_athletes,
            SUM(CASE WHEN status = 'active' AND is_suspended = 0 THEN 1 ELSE 0 END) as active_athletes,
            SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as disabled_athletes,
            SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive_athletes,
            SUM(CASE WHEN is_suspended = 1 THEN 1 ELSE 0 END) as suspended_athletes,
            SUM(CASE WHEN aadhaar_status = 'pending' THEN 1 ELSE 0 END) as kyc_pending,
            SUM(CASE WHEN aadhaar_status = 'failed' THEN 1 ELSE 0 END) as kyc_failed,
            SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as unapproved_athletes
            FROM athletes WHERE is_rejected = 0";
        
        $stats = collect(DB::select($statsQuery))->first();
        $stats = (array) $stats;
        
        // Rejected athletes count
        $rejectedQuery = "SELECT COUNT(*) as rejected_athletes FROM rejected_athletes";
        $rejectedResult = DB::select($rejectedQuery);
        $stats['rejected_athletes'] = $rejectedResult ? $rejectedResult[0]->rejected_athletes : 0;
        
        // Calculate percentages
        $totalUsers = $stats['total_athletes'];
        $stats['approval_rate'] = $totalUsers > 0 ? round(($stats['approved_athletes'] / $totalUsers) * 100, 1) : 0;
        $stats['verification_rate'] = $totalUsers > 0 ? round(($stats['verified_athletes'] / $totalUsers) * 100, 1) : 0;
        
        // Add super admin specific stats
        $stats['total_proposals'] = \App\Models\Proposal::count();
        $stats['pending_proposals'] = \App\Models\Proposal::where('status', 'pending')->count();
        $stats['approved_proposals'] = \App\Models\Proposal::where('status', 'approved')->count();
        $stats['rejected_proposals'] = \App\Models\Proposal::where('status', 'rejected')->count();
        $stats['total_tournaments'] = \App\Models\Tournament::count();
        $stats['total_categories'] = \App\Models\Category::count();
        $stats['total_budget'] = \App\Models\Proposal::sum('proposed_budget');
        $stats['total_state_admins'] = StateAdmin::count();
        $stats['total_officers'] = \App\Models\Officer::count();
        
        // Add missing dashboard stats
        $stats['total_events'] = \App\Models\TEvent::count();
        $stats['upcoming_events'] = \App\Models\TEvent::where('created_at', '>', now()->subDays(30))->count();
        $stats['past_events'] = \App\Models\TEvent::where('created_at', '<=', now()->subDays(30))->count();
        $stats['total_achievements'] = Athlete::whereNotNull('achievements')->count();
        $stats['monthly_registrations'] = Athlete::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        // Optimized chart data
        $registrationData = collect();
        $kycStats = collect();
        
        try {
            $regQuery = "SELECT DATE(created_at) as date, COUNT(*) as count 
                        FROM athletes 
                        WHERE is_rejected = 0 AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                        GROUP BY DATE(created_at) ORDER BY date LIMIT 30";
            $registrationData = collect(DB::select($regQuery));
            
            $kycQuery = "SELECT aadhaar_status, COUNT(*) as count 
                        FROM athletes 
                        WHERE is_rejected = 0
                        GROUP BY aadhaar_status LIMIT 10";
            $kycStats = collect(DB::select($kycQuery));
        } catch (\Exception $e) {
            Log::error('Dashboard chart data query failed: ' . $e->getMessage());
        }

        $baseQuery = Athlete::where('is_rejected', false);
        
        $recent_athletes = (clone $baseQuery)->select(['id', 'name', 'email', 'created_at', 'status', 'is_approved', 'approved_by', 'approved_at'])->latest()->paginate(10, ['*'], 'recent_page');
        $pending_athletes = (clone $baseQuery)->select(['id', 'name', 'email', 'created_at'])->where('aadhaar_status', 'verified')->where('is_approved', false)->paginate(10, ['*'], 'pending_page');

        return view('admin.dashboard', compact('stats', 'recent_athletes', 'pending_athletes', 'registrationData', 'kycStats'));
    }
    
    public function stateAdminDashboard()
    {
        $user = $this->getCurrentUser();
        $stateId = $this->getStateId();
        $stateCondition = $stateId ? "AND state_id = {$stateId}" : '';
        
        // State Admin sees state-specific data
        $statsQuery = "SELECT 
            COUNT(*) as total_athletes,
            SUM(CASE WHEN (aadhaar_status = 'verified' OR final_submission_status = 'submitted') AND is_approved = 0 THEN 1 ELSE 0 END) as pending_approvals,
            SUM(CASE WHEN aadhaar_status = 'verified' THEN 1 ELSE 0 END) as verified_athletes,
            SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_athletes,
            SUM(CASE WHEN status = 'active' AND is_suspended = 0 THEN 1 ELSE 0 END) as active_athletes,
            SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive_athletes,
            SUM(CASE WHEN is_suspended = 1 THEN 1 ELSE 0 END) as suspended_athletes,
            SUM(CASE WHEN aadhaar_status = 'pending' THEN 1 ELSE 0 END) as kyc_pending,
            SUM(CASE WHEN aadhaar_status = 'failed' THEN 1 ELSE 0 END) as kyc_failed,
            SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as unapproved_athletes
            FROM athletes WHERE is_rejected = 0 {$stateCondition}";
        
        $stats = collect(DB::select($statsQuery))->first();
        $stats = (array) $stats;
        
        // Rejected athletes count for state
        $rejectedQuery = "SELECT COUNT(*) as rejected_athletes FROM rejected_athletes WHERE 1=1 {$stateCondition}";
        $rejectedResult = DB::select($rejectedQuery);
        $stats['rejected_athletes'] = $rejectedResult ? $rejectedResult[0]->rejected_athletes : 0;
        
        // Calculate percentages
        $totalUsers = $stats['total_athletes'];
        $stats['approval_rate'] = $totalUsers > 0 ? round(($stats['approved_athletes'] / $totalUsers) * 100, 1) : 0;
        $stats['verification_rate'] = $totalUsers > 0 ? round(($stats['verified_athletes'] / $totalUsers) * 100, 1) : 0;
        
        // Add state admin specific stats
        $proposalQuery = \App\Models\Proposal::where('state_admin_id', AuthService::id());
        $stats['total_proposals'] = (clone $proposalQuery)->count();
        $stats['pending_proposals'] = (clone $proposalQuery)->where('status', 'pending')->count();
        $stats['approved_proposals'] = (clone $proposalQuery)->where('status', 'approved')->count();
        $stats['rejected_proposals'] = (clone $proposalQuery)->where('status', 'rejected')->count();
        $stats['total_budget'] = (clone $proposalQuery)->sum('proposed_budget');
        
        $stats['total_tournaments'] = \App\Models\Tournament::count();
        $stats['total_categories'] = \App\Models\Category::count();
        
        // Add missing dashboard stats for state admin
        $stats['total_events'] = \App\Models\TEvent::count();
        $stats['upcoming_events'] = \App\Models\TEvent::where('created_at', '>', now()->subDays(30))->count();
        $stats['past_events'] = \App\Models\TEvent::where('created_at', '<=', now()->subDays(30))->count();
        $stats['total_achievements'] = $stateId ? Athlete::where('state_id', $stateId)->whereNotNull('achievements')->count() : 0;
        $stats['monthly_registrations'] = $stateId ? Athlete::where('state_id', $stateId)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() : 0;

        // Optimized chart data for state
        $registrationData = collect();
        $kycStats = collect();
        
        try {
            $regQuery = "SELECT DATE(created_at) as date, COUNT(*) as count 
                        FROM athletes 
                        WHERE is_rejected = 0 AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) {$stateCondition}
                        GROUP BY DATE(created_at) ORDER BY date LIMIT 30";
            $registrationData = collect(DB::select($regQuery));
            
            $kycQuery = "SELECT aadhaar_status, COUNT(*) as count 
                        FROM athletes 
                        WHERE is_rejected = 0 {$stateCondition}
                        GROUP BY aadhaar_status LIMIT 10";
            $kycStats = collect(DB::select($kycQuery));
        } catch (\Exception $e) {
            Log::error('Dashboard chart data query failed: ' . $e->getMessage());
        }

        $baseQuery = Athlete::where('is_rejected', false);
        if ($stateId) {
            $baseQuery->where('state_id', $stateId);
        }
        
        $recent_athletes = (clone $baseQuery)->select(['id', 'name', 'email', 'created_at', 'status', 'is_approved', 'approved_by', 'approved_at'])->latest()->paginate(10, ['*'], 'recent_page');
        $pending_athletes = (clone $baseQuery)->select(['id', 'name', 'email', 'created_at'])->where('aadhaar_status', 'verified')->where('is_approved', false)->paginate(10, ['*'], 'pending_page');

        return view('admin.state-dashboard', compact('stats', 'recent_athletes', 'pending_athletes', 'registrationData', 'kycStats'));
    }

    public function approvals()
    {
        $query = Athlete::where(function($q) {
                $q->where('aadhaar_status', 'verified')
                  ->orWhere('final_submission_status', 'submitted');
            })
            ->where('is_approved', false)
            ->where('is_rejected', false);
            
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }
            
        $pendingAthletes = $query->paginate(10);

        return view('admin.approvals', compact('pendingAthletes'));
    }

    public function approve(Request $request, Athlete $athlete)
    {
        // Check permission before allowing approval
        if (!AuthService::isSuperAdmin() && !AuthService::hasPermission('athletes.approve')) {
            \Illuminate\Support\Facades\Log::warning('Unauthorized approval attempt', [
                'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
                'athlete' => $athlete->id,
                'action' => 'approve'
            ]);
            abort(403, 'You do not have permission to approve athletes');
        }
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        // Prevent approval of rejected athletes
        if ($athlete->is_rejected) {
            return back()->with('error', 'Cannot approve a rejected athlete');
        }
        
        if ($athlete->aadhaar_status !== 'verified') {
            return back()->with('error', 'Athlete must complete KYC first');
        }

        // Validate user role if provided
        if ($request->has('user_role')) {
            $request->validate([
                'user_role' => 'required|in:athlete,coach,scientist,manager'
            ]);
        }

        $currentUserId = AuthService::id();
        
        // Generate unique ID and password if not already set
        if (!$athlete->unique_id) {
            $uniqueId = 'BSR' . date('Y') . str_pad($athlete->id, 6, '0', STR_PAD_LEFT);
            $password = \Illuminate\Support\Str::random(8);
            
            $updateData = [
                'is_approved' => true,
                'approved_by' => $currentUserId ?: null,
                'approved_at' => now(),
                'unique_id' => $uniqueId,
                'password' => bcrypt($password)
            ];
            
            // Set user role if provided by Super Admin
            if ($request->has('user_role')) {
                $updateData['user_role'] = $request->user_role;
            }
            
            $athlete->update($updateData);
            
            // Send credentials email
            try {
                \App\Services\OtpService::sendCredentials($athlete->email, $uniqueId, $password);
                Log::info('Credentials sent on approval', [
                    'athlete_id' => $athlete->id,
                    'unique_id' => $uniqueId
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send credentials on approval', [
                    'athlete_id' => $athlete->id,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            $updateData = [
                'is_approved' => true,
                'approved_by' => $currentUserId ?: null,
                'approved_at' => now()
            ];
            
            // Set user role if provided by Super Admin
            if ($request->has('user_role')) {
                $updateData['user_role'] = $request->user_role;
            }
            
            $athlete->update($updateData);
        }
        
        // Send approval email to athlete
        try {
            Mail::to($athlete->email)->send(new \App\Mail\RegistrationApproved($athlete));
        } catch (\Exception $e) {
            Log::error('Failed to send approval email', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage()
            ]);
        }
        
        // Send notification to admins about approval completion
        try {
            $superAdmins = \App\Models\SuperAdmin::where('status', 'active')->get();
            foreach ($superAdmins as $admin) {
                Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
            }
            
            if ($athlete->state_id) {
                $state = \App\Models\State::find($athlete->state_id);
                if ($state) {
                    $stateAdmins = \App\Models\StateAdmin::where('state_id', $state->code)->where('status', 'active')->get();
                    foreach ($stateAdmins as $admin) {
                        Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send admin approval notification', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage()
            ]);
        }
        
        // Log athlete approval
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'approve',
                'athlete',
                $athlete->id,
                "Approved Athlete: {$athlete->name}"
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'approve',
                'athlete',
                $athlete->id,
                "Approved Athlete: {$athlete->name}"
            );
        }
        
        \Illuminate\Support\Facades\Log::info('Athlete approved', [
            'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
            'athlete' => $athlete->id,
            'athlete_name' => $athlete->name
        ]);
        
        return back()->with('success', "Athlete {$athlete->name} approved successfully");
    }

    public function reject(Request $request, Athlete $athlete)
    {
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        $wasApproved = $athlete->is_approved;
        
        // Send rejection email before moving to rejected table
        try {
            \Illuminate\Support\Facades\Mail::to($athlete->email)->send(new \App\Mail\RegistrationRejected($athlete));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send rejection email', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage()
            ]);
        }
        
        // Move athlete to rejected_athletes table
        \App\Models\RejectedAthlete::create([
            'name' => $athlete->name,
            'email' => $athlete->email,
            'phone' => $athlete->phone,
            'aadhaar_number' => $athlete->aadhaar_number,
            'aadhaar_data' => $athlete->aadhaar_data,
            'state_id' => $athlete->state_id,
            'source' => $athlete->source ?: 'manual',
            'documents' => $athlete->documents,
            'rejected_at' => now(),
            'rejected_by' => AuthService::id(),
            'original_created_at' => $athlete->created_at
        ]);
        
        // Log athlete rejection
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        $actionType = $wasApproved ? 'Rejected approved athlete' : 'Rejected pending athlete';
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'reject',
                'athlete',
                $athlete->id,
                "{$actionType}: {$athlete->name}"
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'reject',
                'athlete',
                $athlete->id,
                "{$actionType}: {$athlete->name}"
            );
        }
        
        $athleteName = $athlete->name;
        
        // Delete from main athletes table
        $athlete->delete();
        
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Athlete {$athleteName} rejected successfully"
            ]);
        }
        
        return back()->with('success', "Athlete {$athleteName} rejected and moved to rejected list");
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255|regex:/^[\w\s@._-]+$/u',
            'status' => 'nullable|in:active,inactive,suspended',
            'kyc_status' => 'nullable|in:pending,otp_generated,verified,failed',
            'source' => 'nullable|in:manual,google,excel',
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = Athlete::select(['id', 'name', 'email', 'phone', 'dob', 'gender', 'aadhaar_data', 'state_id', 'documents', 'unique_id', 'status', 'is_suspended', 'source', 'aadhaar_status', 'user_role', 'is_approved', 'approved_by', 'approved_at', 'created_at', 'photo', 'aadhaar_photo', 'bio'])
            ->where('is_rejected', false);
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = trim($request->input('search'));
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'suspended') {
                $query->where('is_suspended', true);
            } else {
                $query->where('status', $request->status)->where('is_suspended', false);
            }
        }

        // Filter by KYC status
        if ($request->filled('kyc_status')) {
            $query->where('aadhaar_status', $request->kyc_status);
        }

        // Filter by source
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        
        $totalCount = $query->count();
        $requestedPerPage = $request->input('per_page', 15);
        $perPage = \App\Services\PaginationService::getSafePerPageValue($requestedPerPage, $totalCount, 15);
        $athletes = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        $statuses = ['active', 'inactive', 'suspended'];
        $kycStatuses = ['pending', 'otp_generated', 'verified', 'failed'];
        $sources = ['manual', 'google', 'excel'];

        return view('admin.athletes.index', compact('athletes', 'statuses', 'kycStatuses', 'sources'));
    }

    public function create()
    {
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Only Super Admin can create athletes');
        }
        
        return view('admin.athletes.create');
    }

    public function store(Request $request)
    {
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Only Super Admin can create athletes');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:athletes',
            'password' => 'required|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
            'state_id' => 'required|integer|exists:states,id',
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'father_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'academy_id' => 'nullable|integer|exists:academies,id',
            'coach_id' => 'nullable|integer|exists:athletes,id',
            'achievements' => 'nullable|array',
            'achievements.*.title' => 'nullable|string|max:255',
            'achievements.*.event' => 'nullable|string|max:255',
            'achievements.*.position' => 'nullable|string|max:50',
            'achievements.*.year' => 'nullable|string|max:4',
            'success_story' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'unique_id' => 'nullable|string|max:50',
            'aadhaar_number' => 'nullable|string|max:12',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'aadhaar_status' => 'nullable|in:pending,verified,failed',
            'is_approved' => 'nullable|boolean',
            // New extended profile fields
            'education' => 'nullable|array',
            'education.*.degree' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.year' => 'nullable|string|max:4',
            'languages' => 'nullable|array',
            'languages.*.name' => 'nullable|string|max:100',
            'languages.*.proficiency' => 'nullable|in:basic,intermediate,advanced,native',
            'languages.*.can_read' => 'nullable|boolean',
            'languages.*.can_write' => 'nullable|boolean',
            'languages.*.can_speak' => 'nullable|boolean',
            'medical_history' => 'nullable|array',
            'medical_history.*.condition' => 'nullable|string|max:255',
            'medical_history.*.year' => 'nullable|string|max:4',
            'medical_history.*.notes' => 'nullable|string|max:500',
            'kit_details' => 'nullable|array',
            'kit_details.*.item' => 'nullable|string|max:255',
            'kit_details.*.size' => 'nullable|string|max:50',
            'kit_details.*.brand' => 'nullable|string|max:100',
            'kit_details.*.notes' => 'nullable|string|max:500',
            'bank_info.account_holder' => 'nullable|string|max:255',
            'bank_info.account_number' => 'nullable|string|max:50',
            'bank_info.ifsc_code' => 'nullable|string|max:20',
            'bank_info.bank_name' => 'nullable|string|max:255'
        ]);
        
        // Global validation check
        $validationErrors = \App\Services\GlobalValidationService::validateContacts(
            $request->only(['email', 'phone', 'aadhaar_number']), 
            'athletes'
        );
        
        if (!empty($validationErrors)) {
            return back()->withErrors($validationErrors)->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'state_id' => $request->state_id,
            'phone' => $request->phone,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'father_name' => $request->father_name,
            'bio' => $request->bio,
            'blood_group' => $request->blood_group,
            'height' => $request->height,
            'weight' => $request->weight,
            'academy_id' => $request->academy_id,
            'coach_id' => $request->coach_id,
            'achievements' => $request->achievements ? array_filter($request->achievements, function($achievement) {
                return !empty($achievement['title']) || !empty($achievement['event']);
            }) : null,
            'success_story' => $request->success_story,
            'aadhaar_number' => $request->aadhaar_number,
            'aadhaar_status' => $request->aadhaar_status ?: 'pending',
            'is_approved' => $request->is_approved ? true : false,
            'email_verified_at' => now(),
            'unique_id' => $request->unique_id ?: ('BSR' . str_pad((Athlete::count() ?: 0) + 1, 6, '0', STR_PAD_LEFT)),
            // New extended profile fields
            'education' => $request->education ? array_filter($request->education, function($education) {
                return !empty($education['degree']) || !empty($education['institution']);
            }) : null,
            'languages' => $request->languages ? array_filter($request->languages, function($language) {
                return !empty($language['name']);
            }) : null,
            'medical_history' => $request->medical_history ? array_filter($request->medical_history, function($medical) {
                return !empty($medical['condition']);
            }) : null,
            'kit_details' => $request->kit_details ? array_filter($request->kit_details, function($kit) {
                return !empty($kit['item']);
            }) : null,
            'bank_info' => $request->bank_info ? array_filter($request->bank_info) : null
        ];
        
        // Handle approval tracking
        if ($request->is_approved) {
            $data['approved_by'] = AuthService::id();
            $data['approved_at'] = now();
        }
        
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $photoPath = $request->file('photo')->store('uploads/athletes/photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        // Handle document uploads
        if ($request->hasFile('documents')) {
            $documentPaths = [];
            foreach ($request->file('documents') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('uploads/athletes/documents', 'public');
                    $documentPaths[] = $path;
                }
            }
            if (!empty($documentPaths)) {
                $data['documents'] = $documentPaths; // Store as array, model will handle JSON encoding
            }
        }
        
        $athlete = Athlete::create($data);

        // Log athlete creation
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'create',
            'athlete',
            $athlete->id,
            "Created Athlete: {$athlete->name} ({$athlete->email})"
        );

        return redirect()->route('admin.athlete-management.athletes')->with('success', 'Athlete created successfully');
    }

    public function show(Athlete $athlete)
    {
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        return view('admin.athletes.show', compact('athlete'));
    }
    
    public function edit(Athlete $athlete)
    {
        // Check permission before allowing edit
        if (!AuthService::isSuperAdmin() && !AuthService::hasPermission('athletes.manage')) {
            \Illuminate\Support\Facades\Log::warning('Unauthorized edit attempt', [
                'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
                'athlete' => $athlete->id,
                'action' => 'edit'
            ]);
            abort(403, 'You do not have permission to edit athletes');
        }
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        // Removed approver relationship loading as it's been replaced with getApproverName() method
        return view('admin.athletes.edit', compact('athlete'));
    }

    public function update(Request $request, Athlete $athlete)
    {
        // Check permission before allowing update
        if (!AuthService::isSuperAdmin() && !AuthService::hasPermission('athletes.manage')) {
            \Illuminate\Support\Facades\Log::warning('Unauthorized update attempt', [
                'admin' => AuthService::user() ? AuthService::user()->email : 'unknown',
                'athlete' => $athlete->id,
                'action' => 'update'
            ]);
            abort(403, 'You do not have permission to update athletes');
        }
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        $request->validate([
            'name' => ($athlete->aadhaar_data && isset($athlete->aadhaar_data['name'])) ? 'nullable|string|max:255' : 'required|string|max:255',
            'email' => 'required|email|unique:athletes,email,' . $athlete->id,
            'password' => 'nullable|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
            'state_id' => 'nullable|integer|exists:states,id',
            'aadhaar_status' => 'nullable|in:pending,otp_generated,verified,failed',
            'is_approved' => 'nullable|boolean',
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'father_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'aadhaar_number' => 'nullable|string|max:12',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'unique_id' => 'nullable|string|max:50',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            // New extended profile fields
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'academy_id' => 'nullable|exists:academies,id',
            'coach_id' => 'nullable|exists:athletes,id',
            'success_story' => 'nullable|string|max:1000',
            'education' => 'nullable|array',
            'education.*.degree' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.year' => 'nullable|string|max:4',
            'languages' => 'nullable|array',
            'languages.*.name' => 'nullable|string|max:100',
            'languages.*.proficiency' => 'nullable|in:basic,intermediate,advanced,native',
            'languages.*.can_read' => 'nullable|boolean',
            'languages.*.can_write' => 'nullable|boolean',
            'languages.*.can_speak' => 'nullable|boolean',
            'medical_history' => 'nullable|array',
            'medical_history.*.condition' => 'nullable|string|max:255',
            'medical_history.*.year' => 'nullable|string|max:4',
            'medical_history.*.notes' => 'nullable|string|max:500',
            'kit_details' => 'nullable|array',
            'kit_details.*.item' => 'nullable|string|max:255',
            'kit_details.*.size' => 'nullable|string|max:50',
            'kit_details.*.brand' => 'nullable|string|max:100',
            'kit_details.*.notes' => 'nullable|string|max:500',
            'bank_info.account_holder' => 'nullable|string|max:255',
            'bank_info.account_number' => 'nullable|string|max:50',
            'bank_info.ifsc_code' => 'nullable|string|max:20',
            'bank_info.bank_name' => 'nullable|string|max:255',
            'achievements' => 'nullable|array',
            'achievements.*.title' => 'nullable|string|max:255',
            'achievements.*.event' => 'nullable|string|max:255',
            'achievements.*.position' => 'nullable|string|max:50',
            'achievements.*.year' => 'nullable|string|max:4'
        ]);
        
        // Global validation check for changed fields
        $fieldsToValidate = [];
        if ($request->filled('email') && $request->email !== $athlete->email) {
            $fieldsToValidate['email'] = $request->email;
        }
        if ($request->filled('phone') && $request->phone !== $athlete->phone) {
            $fieldsToValidate['phone'] = $request->phone;
        }
        if ($request->filled('aadhaar_number') && $request->aadhaar_number !== $athlete->aadhaar_number) {
            $fieldsToValidate['aadhaar_number'] = $request->aadhaar_number;
        }
        
        if (!empty($fieldsToValidate)) {
            $validationErrors = \App\Services\GlobalValidationService::validateContacts(
                $fieldsToValidate, 
                'athletes', 
                $athlete->id
            );
            
            if (!empty($validationErrors)) {
                return back()->withErrors($validationErrors)->withInput();
            }
        }

        // Handle individual field updates
        if ($request->has('update_field')) {
            $fieldToUpdate = $request->input('update_field');
            if ($fieldToUpdate === 'documents') {
                $allowedFields = [];
            } else {
                $allowedFields = [$fieldToUpdate];
            }
        } else {
            // Prevent updating Aadhaar-derived fields if they exist in aadhaar_data
            $allowedFields = ['email', 'status', 'state_id', 'phone', 'bio', 'blood_group', 'unique_id', 'aadhaar_status', 'is_approved', 'height', 'weight', 'academy_id', 'coach_id', 'success_story'];
        }
        
        // Only allow updating these fields if they're not from Aadhaar verification
        if (!($athlete->aadhaar_data && isset($athlete->aadhaar_data['name']))) {
            $allowedFields[] = 'name';
        }
        if (!($athlete->aadhaar_data && isset($athlete->aadhaar_data['dob']))) {
            $allowedFields[] = 'dob';
        }
        if (!($athlete->aadhaar_data && isset($athlete->aadhaar_data['gender']))) {
            $allowedFields[] = 'gender';
        }
        if (!($athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))) {
            $allowedFields[] = 'father_name';
        }
        if (!$athlete->aadhaar_number) {
            $allowedFields[] = 'aadhaar_number';
        }
        
        // Add new extended profile fields to allowed fields
        $allowedFields = array_merge($allowedFields, [
            'education', 'languages', 'medical_history', 'kit_details', 'bank_info', 'achievements'
        ]);
        
        $data = $request->only($allowedFields);
        
        // Process array fields to filter empty entries
        if (isset($data['education'])) {
            $data['education'] = array_filter($data['education'], function($education) {
                return !empty($education['degree']) || !empty($education['institution']);
            });
            if (empty($data['education'])) {
                $data['education'] = null;
            }
        }
        
        if (isset($data['languages'])) {
            $data['languages'] = array_filter($data['languages'], function($language) {
                return !empty($language['name']);
            });
            if (empty($data['languages'])) {
                $data['languages'] = null;
            }
        }
        
        if (isset($data['medical_history'])) {
            $data['medical_history'] = array_filter($data['medical_history'], function($medical) {
                return !empty($medical['condition']);
            });
            if (empty($data['medical_history'])) {
                $data['medical_history'] = null;
            }
        }
        
        if (isset($data['kit_details'])) {
            $data['kit_details'] = array_filter($data['kit_details'], function($kit) {
                return !empty($kit['item']);
            });
            if (empty($data['kit_details'])) {
                $data['kit_details'] = null;
            }
        }
        
        if (isset($data['achievements'])) {
            $data['achievements'] = array_filter($data['achievements'], function($achievement) {
                return !empty($achievement['title']) || !empty($achievement['event']);
            });
            if (empty($data['achievements'])) {
                $data['achievements'] = null;
            }
        }
        
        if (isset($data['bank_info'])) {
            $data['bank_info'] = array_filter($data['bank_info']);
            if (empty($data['bank_info'])) {
                $data['bank_info'] = null;
            }
        }
        
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            if ($athlete->photo && Storage::disk('public')->exists($athlete->photo)) {
                Storage::disk('public')->delete($athlete->photo);
            }
            
            $photoPath = $request->file('photo')->store('uploads/athletes/photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        if ($request->filled('aadhaar_status')) {
            $data['aadhaar_status'] = $request->aadhaar_status;
        }
        
        // Handle document uploads
        if ($request->hasFile('documents')) {
            // Delete old documents if they exist
            if ($athlete->documents) {
                $oldDocs = $athlete->documents; // Use model accessor directly
                if (is_array($oldDocs)) {
                    foreach ($oldDocs as $oldDoc) {
                        if (Storage::disk('public')->exists($oldDoc)) {
                            Storage::disk('public')->delete($oldDoc);
                        }
                    }
                }
            }
            
            // Upload new documents
            $documentPaths = [];
            foreach ($request->file('documents') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('uploads/athletes/documents', 'public');
                    $documentPaths[] = $path;
                }
            }
            if (!empty($documentPaths)) {
                $data['documents'] = $documentPaths; // Store as array, model will handle JSON encoding
            }
        }
        
        if ($request->has('is_approved')) {
            $newApprovalStatus = (bool) $request->is_approved;
            $data['is_approved'] = $newApprovalStatus;
            
            if ($newApprovalStatus && !$athlete->is_approved) {
                $data['approved_by'] = AuthService::id();
                $data['approved_at'] = now();
                
                // Generate unique ID and password if not already set
                if (!$athlete->unique_id) {
                    $uniqueId = 'BSR' . date('Y') . str_pad($athlete->id, 6, '0', STR_PAD_LEFT);
                    $password = \Illuminate\Support\Str::random(8);
                    
                    $data['unique_id'] = $uniqueId;
                    $data['password'] = Hash::make($password);
                    
                    // Send credentials email
                    try {
                        \App\Services\OtpService::sendCredentials($athlete->email, $uniqueId, $password);
                    } catch (\Exception $e) {
                        Log::error('Failed to send credentials on status change approval', [
                            'athlete_id' => $athlete->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                
                // Send approval email when status changes to approved
                try {
                    // Update athlete first so the email has the latest data
                    $athlete->update($data);
                    $freshAthlete = $athlete->fresh();
                    Mail::to($athlete->email)->send(new \App\Mail\RegistrationApproved($freshAthlete));
                    
                    // Send notification to admins about approval completion
                    $superAdmins = \App\Models\SuperAdmin::where('status', 'active')->get();
                    foreach ($superAdmins as $admin) {
                        Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($freshAthlete));
                    }
                    
                    if ($freshAthlete->state_id) {
                        $state = \App\Models\State::find($freshAthlete->state_id);
                        if ($state) {
                            $stateAdmins = \App\Models\StateAdmin::where('state_id', $state->code)->where('status', 'active')->get();
                            foreach ($stateAdmins as $admin) {
                                Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($freshAthlete));
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send approval email on status change', [
                        'athlete_id' => $athlete->id,
                        'error' => $e->getMessage()
                    ]);
                }
            } elseif (!$newApprovalStatus && $athlete->is_approved) {
                $data['approved_by'] = null;
                $data['approved_at'] = null;
            }
        }

        $oldValues = $athlete->getOriginal();
        
        // Track email changes for logout enforcement
        if (isset($data['email']) && $data['email'] !== $athlete->email) {
            $data['email_changed_at'] = now();
        }
        
        $athlete->update($data);

        // Log athlete update
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'update',
                'athlete',
                $athlete->id,
                "Updated Athlete: {$athlete->name}",
                $oldValues,
                $athlete->toArray()
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'update',
                'athlete',
                $athlete->id,
                "Updated Athlete: {$athlete->name}",
                $oldValues,
                $athlete->toArray()
            );
        }

        return redirect()->route('admin.athlete-management.athletes.edit', $athlete)->with('success', 'Athlete updated successfully');
    }

    public function destroy(Athlete $athlete)
    {
        if (!AuthService::isSuperAdmin()) {
            abort(403, 'Only Super Admin can delete athletes');
        }
        
        if ($athlete->role === 'super-admin' && Athlete::where('role', 'super-admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete last super admin');
        }

        // Log athlete deletion
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'delete',
            'athlete',
            $athlete->id,
            "Deleted Athlete: {$athlete->name} ({$athlete->email})"
        );
        
        // Model deletion will automatically trigger file cleanup via boot() method
        $athlete->delete();
        return back()->with('success', 'Athlete deleted successfully');
    }

    public function bulkApprove(Request $request)
    {
        $athleteIds = $request->input('athlete_ids', []);
        $athletes = Athlete::whereIn('id', $athleteIds)->get();
        
        // Validate user role if provided
        if ($request->has('user_role')) {
            $request->validate([
                'user_role' => 'required|in:athlete,coach,scientist,manager'
            ]);
        }
        
        foreach ($athletes as $athlete) {
            // Generate unique ID and password if not already set
            if (!$athlete->unique_id) {
                $uniqueId = 'BSR' . date('Y') . str_pad($athlete->id, 6, '0', STR_PAD_LEFT);
                $password = \Illuminate\Support\Str::random(8);
                
                $updateData = [
                    'is_approved' => true,
                    'approved_by' => AuthService::id(),
                    'approved_at' => now(),
                    'unique_id' => $uniqueId,
                    'password' => bcrypt($password)
                ];
                
                // Set user role if provided by Super Admin
                if ($request->has('user_role')) {
                    $updateData['user_role'] = $request->user_role;
                }
                
                $athlete->update($updateData);
                
                // Send credentials email
                try {
                    \App\Services\OtpService::sendCredentials($athlete->email, $uniqueId, $password);
                } catch (\Exception $e) {
                    Log::error('Failed to send credentials on bulk approval', [
                        'athlete_id' => $athlete->id,
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                $updateData = [
                    'is_approved' => true,
                    'approved_by' => AuthService::id(),
                    'approved_at' => now()
                ];
                
                // Set user role if provided by Super Admin
                if ($request->has('user_role')) {
                    $updateData['user_role'] = $request->user_role;
                }
                
                $athlete->update($updateData);
            }
            
            // Send approval email to each athlete
            try {
                Mail::to($athlete->email)->send(new \App\Mail\RegistrationApproved($athlete));
            } catch (\Exception $e) {
                Log::error('Failed to send bulk approval email', [
                    'athlete_id' => $athlete->id,
                    'error' => $e->getMessage()
                ]);
            }
            
            // Send notification to admins about approval completion
            try {
                $superAdmins = \App\Models\SuperAdmin::where('status', 'active')->get();
                foreach ($superAdmins as $admin) {
                    Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
                }
                
                if ($athlete->state_id) {
                    $state = \App\Models\State::find($athlete->state_id);
                    if ($state) {
                        $stateAdmins = \App\Models\StateAdmin::where('state_id', $state->code)->where('status', 'active')->get();
                        foreach ($stateAdmins as $admin) {
                            Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Failed to send admin bulk approval notification', [
                    'athlete_id' => $athlete->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return back()->with('success', count($athleteIds) . ' athletes approved successfully');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,suspend,activate,delete,reject',
            'athlete_ids' => 'required|array'
        ]);

        $athleteIds = $request->athlete_ids;
        $count = count($athleteIds);
        
        $query = Athlete::whereIn('id', $athleteIds)
            ->whereNotIn('role', ['super-admin', 'state-admin'])
            ->where('is_rejected', false);
            
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        switch ($request->action) {
            case 'approve':
                // Validate user role if provided
                if ($request->has('user_role')) {
                    $request->validate([
                        'user_role' => 'required|in:athlete,coach,scientist,manager'
                    ]);
                }
                
                $athletes = $query->get();
                foreach ($athletes as $athlete) {
                    // Generate unique ID and password if not already set
                    if (!$athlete->unique_id) {
                        $uniqueId = 'BSR' . date('Y') . str_pad($athlete->id, 6, '0', STR_PAD_LEFT);
                        $password = \Illuminate\Support\Str::random(8);
                        
                        $updateData = [
                            'is_approved' => true,
                            'approved_by' => AuthService::id(),
                            'approved_at' => now(),
                            'unique_id' => $uniqueId,
                            'password' => bcrypt($password)
                        ];
                        
                        // Set user role if provided by Super Admin
                        if ($request->has('user_role')) {
                            $updateData['user_role'] = $request->user_role;
                        }
                        
                        $athlete->update($updateData);
                        
                        // Send credentials email
                        try {
                            \App\Services\OtpService::sendCredentials($athlete->email, $uniqueId, $password);
                        } catch (\Exception $e) {
                            Log::error('Failed to send credentials on bulk action approval', [
                                'athlete_id' => $athlete->id,
                                'error' => $e->getMessage()
                            ]);
                        }
                    } else {
                        $updateData = [
                            'is_approved' => true,
                            'approved_by' => AuthService::id(),
                            'approved_at' => now()
                        ];
                        
                        // Set user role if provided by Super Admin
                        if ($request->has('user_role')) {
                            $updateData['user_role'] = $request->user_role;
                        }
                        
                        $athlete->update($updateData);
                    }
                    
                    // Send approval email to each athlete
                    try {
                        Mail::to($athlete->email)->send(new \App\Mail\RegistrationApproved($athlete));
                    } catch (\Exception $e) {
                        Log::error('Failed to send bulk action approval email', [
                            'athlete_id' => $athlete->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                    
                    // Send notification to admins about approval completion
                    try {
                        $superAdmins = \App\Models\SuperAdmin::where('status', 'active')->get();
                        foreach ($superAdmins as $admin) {
                            Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
                        }
                        
                        if ($athlete->state_id) {
                            $state = \App\Models\State::find($athlete->state_id);
                            if ($state) {
                                $stateAdmins = \App\Models\StateAdmin::where('state_id', $state->code)->where('status', 'active')->get();
                                foreach ($stateAdmins as $admin) {
                                    Mail::to($admin->email)->send(new \App\Mail\AdminNotificationApprovalComplete($athlete));
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send admin bulk action approval notification', [
                            'athlete_id' => $athlete->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                $message = "{$count} athletes approved successfully";
                break;
            case 'reject':
                $athletes = $query->get();
                $rejectedCount = 0;
                
                foreach ($athletes as $athlete) {
                    // Send rejection email before moving
                    try {
                        \Illuminate\Support\Facades\Mail::to($athlete->email)->send(new \App\Mail\RegistrationRejected($athlete));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send bulk rejection email', [
                            'athlete_id' => $athlete->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                    
                    // Move to rejected_athletes table
                    \App\Models\RejectedAthlete::create([
                        'name' => $athlete->name,
                        'email' => $athlete->email,
                        'phone' => $athlete->phone,
                        'aadhaar_number' => $athlete->aadhaar_number,
                        'aadhaar_data' => $athlete->aadhaar_data,
                        'state_id' => $athlete->state_id,
                        'source' => $athlete->source ?: 'manual',
                        'documents' => $athlete->documents,
                        'rejected_at' => now(),
                        'rejected_by' => AuthService::id(),
                        'original_created_at' => $athlete->created_at
                    ]);
                    
                    // Delete from main table
                    $athlete->delete();
                    $rejectedCount++;
                }
                
                $message = "{$rejectedCount} athletes rejected and moved to rejected list";
                break;
            case 'suspend':
                $query->update(['is_suspended' => true]);
                $message = "{$count} athletes suspended successfully";
                break;
            case 'activate':
                $query->update(['status' => 'active']);
                $message = "{$count} athletes activated successfully";
                break;
            case 'delete':
                if (!AuthService::isSuperAdmin()) {
                    return back()->with('error', 'Only Super Admin can delete athletes');
                }
                $query->delete();
                $message = "{$count} athletes deleted successfully";
                break;
        }

        return back()->with('success', $message);
    }

    public function analytics()
    {
        $baseQuery = Athlete::whereNotIn('role', ['super-admin', 'state-admin'])
            ->where('is_rejected', false);
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $baseQuery->where('state_id', $stateId);
        }
        
        $totalAthletes = (clone $baseQuery)->count();
        
        $data = [
            'athlete_growth' => (clone $baseQuery)->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )->groupBy('year', 'month')->orderBy('year')->orderBy('month')->get(),
            
            'kyc_completion' => (clone $baseQuery)->select('aadhaar_status', DB::raw('COUNT(*) as count'))
                ->groupBy('aadhaar_status')->get(),
                
            'athlete_status' => (clone $baseQuery)->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')->get(),
                
            'total_athletes' => $totalAthletes
        ];
        
        foreach ($data['kyc_completion'] as $item) {
            $item->percentage = $totalAthletes > 0 ? round(($item->count / $totalAthletes) * 100, 1) : 0;
        }
        
        foreach ($data['athlete_status'] as $item) {
            $item->percentage = $totalAthletes > 0 ? round(($item->count / $totalAthletes) * 100, 1) : 0;
        }

        return view('admin.analytics', compact('data'));
    }
    
    public function approvedApplications()
    {
        $query = Athlete::where('is_approved', true)
            ->where('aadhaar_status', 'verified')
            ->where('is_rejected', false)
            ->whereNotIn('role', ['super-admin', 'state-admin']);
            
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }
            
        $approvedAthletes = $query->paginate(15);
            
        return view('admin.applications.approved', compact('approvedAthletes'));
    }
    
    public function deleteApprovedAthlete($id)
    {
        $athlete = Athlete::findOrFail($id);
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            abort(403, 'Access denied to this athlete.');
        }
        
        $athlete->delete();
        
        return back()->with('success', 'Approved athlete deleted successfully.');
    }
    
    public function bulkDeleteApprovedAthletes(Request $request)
    {
        $request->validate(['athlete_ids' => 'required|array']);
        
        $query = Athlete::whereIn('id', $request->athlete_ids)
            ->where('is_approved', true)
            ->whereNotIn('role', ['super-admin', 'state-admin']);
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }
        
        $count = $query->delete();
        
        return back()->with('success', "{$count} approved athletes deleted successfully.");
    }
    
    public function rejectedApplications()
    {
        $query = \App\Models\RejectedAthlete::query();
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }
            
        $rejectedAthletes = $query->orderBy('rejected_at', 'desc')->paginate(15);
            
        return view('admin.applications.rejected', compact('rejectedAthletes'));
    }
    
    public function deleteRejectedAthlete($id)
    {
        $rejectedAthlete = \App\Models\RejectedAthlete::findOrFail($id);
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $rejectedAthlete->state_id !== $stateId) {
            abort(403, 'Access denied to this rejected athlete.');
        }
        
        $rejectedAthlete->delete();
        
        return back()->with('success', 'Rejected athlete record deleted successfully.');
    }
    
    public function bulkDeleteRejectedAthletes(Request $request)
    {
        $request->validate(['athlete_ids' => 'required|array']);
        
        $query = \App\Models\RejectedAthlete::whereIn('id', $request->athlete_ids);
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }
        
        $count = $query->delete();
        
        return back()->with('success', "{$count} rejected athlete records deleted successfully.");
    }
    
    public function showRejectedAthlete($id)
    {
        $rejectedAthlete = \App\Models\RejectedAthlete::findOrFail($id);
        
        // Check state access for state admins
        $stateId = $this->getStateId();
        if ($stateId && $rejectedAthlete->state_id !== $stateId) {
            abort(403, 'Access denied to this rejected athlete.');
        }
        
        return view('admin.applications.rejected-show', compact('rejectedAthlete'));
    }

    public function toggleStatus(Request $request, Athlete $athlete)
    {
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }
        
        $request->validate(['reason' => 'required|string|max:500']);

        $currentStatus = $athlete->status;
        $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';
        $action = $newStatus === 'active' ? 'enabled' : 'disabled';

        $athlete->update(['status' => $newStatus]);
        
        // Minimal logging for system tracking
        try {
            $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
            $userId = AuthService::id();
            $userName = AuthService::user()->name;
            
            if ($userType === 'super_admin') {
                \App\Services\ActivityLogService::logSuperAdmin(
                    $userId,
                    $userName,
                    $action,
                    'athlete',
                    $athlete->id,
                    "Athlete {$action}: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            } else {
                \App\Services\ActivityLogService::logStateAdmin(
                    $userId,
                    $userName,
                    $action,
                    'athlete',
                    $athlete->id,
                    "Athlete {$action}: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            }
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => "Athlete has been {$action} successfully.",
            'badge' => $athlete->status_badge
        ]);
    }
    
    public function superAdminLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = \App\Models\SuperAdminLog::with('superAdmin')->orderBy('created_at', 'desc');
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 20);
        $logs = $query->paginate($perPage)->withQueryString();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject'];
            
        return view('admin.logs.super-admin', compact('logs', 'actions'));
    }
    
    public function stateAdminLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = \App\Models\StateAdminLog::orderBy('created_at', 'desc');
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 20);
        $logs = $query->paginate($perPage)->withQueryString();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'suspend', 'unsuspend'];
            
        return view('admin.logs.state-admin', compact('logs', 'actions'));
    }
    
    public function athleteLogsView(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = \App\Models\AthleteLog::with('athlete')->orderBy('created_at', 'desc');
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 20);
        $logs = $query->paginate($perPage)->withQueryString();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'complete_profile', 'update_profile', 'verify_kyc'];
            
        return view('admin.logs.athlete', compact('logs', 'actions'));
    }
    
    public function systemActivityLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000'
        ]);
        
        $query = \App\Models\SystemActivityLog::orderBy('created_at', 'desc');
        
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 20);
        $logs = $query->paginate($perPage)->withQueryString();
        $userTypes = ['super_admin', 'state_admin', 'athlete'];
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'verify_kyc', 'reject_kyc'];
            
        return view('admin.logs.system-activity', compact('logs', 'userTypes', 'actions'));
    }
    
    public function suspendAthlete(Request $request, Athlete $athlete)
    {
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }
        
        $request->validate(['reason' => 'required|string|max:500']);

        if ($athlete->is_suspended) {
            return response()->json(['success' => false, 'message' => 'Already suspended.']);
        }

        $athlete->update(['is_suspended' => true]);

        // Minimal logging for system tracking
        try {
            $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
            $userId = AuthService::id();
            $userName = AuthService::user()->name;
            
            if ($userType === 'super_admin') {
                \App\Services\ActivityLogService::logSuperAdmin(
                    $userId,
                    $userName,
                    'suspend',
                    'athlete',
                    $athlete->id,
                    "Athlete suspended: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            } else {
                \App\Services\ActivityLogService::logStateAdmin(
                    $userId,
                    $userName,
                    'suspend',
                    'athlete',
                    $athlete->id,
                    "Athlete suspended: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            }
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'message' => "Athlete has been suspended.",
            'is_suspended' => true
        ]);
    }

    public function unsuspendAthlete(Request $request, Athlete $athlete)
    {
        $stateId = $this->getStateId();
        if ($stateId && $athlete->state_id !== $stateId) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }
        
        $request->validate(['reason' => 'required|string|max:500']);

        if (!$athlete->is_suspended) {
            return response()->json(['success' => false, 'message' => 'Not suspended.']);
        }

        $athlete->update(['is_suspended' => false]);

        // Minimal logging for system tracking
        try {
            $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
            $userId = AuthService::id();
            $userName = AuthService::user()->name;
            
            if ($userType === 'super_admin') {
                \App\Services\ActivityLogService::logSuperAdmin(
                    $userId,
                    $userName,
                    'unsuspend',
                    'athlete',
                    $athlete->id,
                    "Athlete unsuspended: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            } else {
                \App\Services\ActivityLogService::logStateAdmin(
                    $userId,
                    $userName,
                    'unsuspend',
                    'athlete',
                    $athlete->id,
                    "Athlete unsuspended: {$athlete->name}",
                    null,
                    null,
                    $request->input('reason')
                );
            }
        } catch (\Exception $e) {}

        return response()->json([
            'success' => true,
            'message' => "Athlete has been unsuspended.",
            'is_suspended' => false
        ]);
    }

    public function updateUserRole(Request $request, Athlete $athlete)
    {
        // Only Super Admin can change user roles
        if (!AuthService::isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Only Super Admin can change user roles.'], 403);
        }
        
        $request->validate([
            'user_role' => 'required|in:athlete,coach,scientist,manager'
        ]);
        
        $oldRole = $athlete->user_role;
        $athlete->update(['user_role' => $request->user_role]);
        
        // Log role change
        \App\Services\ActivityLogService::logSuperAdmin(
            AuthService::id(),
            AuthService::user()->name,
            'update_role',
            'athlete',
            $athlete->id,
            "Changed user role from {$oldRole} to {$request->user_role} for: {$athlete->name}"
        );
        
        return response()->json([
            'success' => true,
            'message' => "User role updated to {$request->user_role} successfully.",
            'user_role' => $request->user_role
        ]);
    }
}