<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\StateAdmin;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class KYCController extends Controller
{
    private function getStateId()
    {
        return AuthService::getStateId();
    }

    public function pending(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255|regex:/^[\w\s@._-]+$/u'
        ]);
        
        $query = Athlete::where(function($q) {
                        $q->where('aadhaar_status', 'pending')
                          ->orWhere('aadhaar_status', 'otp_generated');
                    });

        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->input('search'));
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        $athletes = $query->paginate(10)->withQueryString();
        return view('admin.kyc.pending', compact('athletes'));
    }

    public function verified(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255|regex:/^[\w\s@._-]+$/u'
        ]);
        
        $query = Athlete::where('aadhaar_status', 'verified');

        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->input('search'));
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        $athletes = $query->paginate(10)->withQueryString();
        return view('admin.kyc.verified', compact('athletes'));
    }

    public function failed(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255|regex:/^[\w\s@._-]+$/u'
        ]);
        
        $query = Athlete::where('aadhaar_status', 'failed');

        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->input('search'));
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        $athletes = $query->paginate(10)->withQueryString();
        return view('admin.kyc.failed', compact('athletes'));
    }

    public function show(Athlete $athlete)
    {
        if (AuthService::isStateAdmin()) {
            $stateId = AuthService::getStateId();
            if (!$stateId || $athlete->state_id !== $stateId) {
                abort(403, 'Access denied. You can only view athletes from your assigned state.');
            }
        }
        
        return view('admin.kyc.show', compact('athlete'));
    }

    public function verify(Athlete $athlete)
    {
        if (AuthService::isStateAdmin()) {
            $stateId = AuthService::getStateId();
            if (!$stateId || $athlete->state_id !== $stateId) {
                abort(403, 'Access denied. You can only verify athletes from your assigned state.');
            }
        }
        
        $athlete->update([
            'aadhaar_status' => 'verified',
            'is_approved' => true
        ]);

        // Log KYC verification
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'verify_kyc',
                'athlete',
                $athlete->id,
                "Verified KYC for Athlete: {$athlete->name}"
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'verify_kyc',
                'athlete',
                $athlete->id,
                "Verified KYC for Athlete: {$athlete->name}"
            );
        }

        Log::info('KYC manually verified by admin', [
            'athlete_id' => $athlete->id,
            'admin_id' => AuthService::id(),
            'athlete_email' => $athlete->email
        ]);

        return back()->with('success', "KYC verified and athlete approved: {$athlete->name}");
    }

    public function reject(Athlete $athlete)
    {
        if (AuthService::isStateAdmin()) {
            $stateId = AuthService::getStateId();
            if (!$stateId || $athlete->state_id !== $stateId) {
                abort(403, 'Access denied. You can only reject athletes from your assigned state.');
            }
        }
        
        $athlete->update([
            'aadhaar_status' => 'failed',
            'is_approved' => false
        ]);

        // Log KYC rejection
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'reject_kyc',
                'athlete',
                $athlete->id,
                "Rejected KYC for Athlete: {$athlete->name}"
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'reject_kyc',
                'athlete',
                $athlete->id,
                "Rejected KYC for Athlete: {$athlete->name}"
            );
        }

        Log::info('KYC rejected by admin', [
            'athlete_id' => $athlete->id,
            'admin_id' => AuthService::id(),
            'athlete_email' => $athlete->email
        ]);

        return back()->with('success', "KYC rejected for {$athlete->name}");
    }

    public function reset(Athlete $athlete)
    {
        if (AuthService::isStateAdmin()) {
            $stateId = AuthService::getStateId();
            if (!$stateId || $athlete->state_id !== $stateId) {
                abort(403, 'Access denied. You can only reset athletes from your assigned state.');
            }
        }
        
        $athlete->update([
            'aadhaar_status' => 'pending',
            'aadhaar_ref' => null,
            'is_approved' => false
        ]);

        // Log KYC reset
        $userType = AuthService::isSuperAdmin() ? 'super_admin' : 'state_admin';
        $userId = AuthService::id();
        $userName = AuthService::user()->name;
        
        if ($userType === 'super_admin') {
            \App\Services\ActivityLogService::logSuperAdmin(
                $userId,
                $userName,
                'reset_kyc',
                'athlete',
                $athlete->id,
                "Reset KYC for Athlete: {$athlete->name}"
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $userId,
                $userName,
                'reset_kyc',
                'athlete',
                $athlete->id,
                "Reset KYC for Athlete: {$athlete->name}"
            );
        }

        return back()->with('success', "KYC reset for {$athlete->name}. Athlete can now re-submit KYC.");
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:verify,reject,reset',
            'athlete_ids' => 'required|array|max:100',
            'athlete_ids.*' => 'integer|exists:athletes,id'
        ]);

        $athleteIds = $request->athlete_ids;
        $count = count($athleteIds);

        $query = Athlete::whereIn('id', $athleteIds);

        $stateId = $this->getStateId();
        if ($stateId) {
            $query->where('state_id', $stateId);
        }

        switch ($request->action) {
            case 'verify':
                $query->update([
                    'aadhaar_status' => 'verified',
                    'is_approved' => true
                ]);
                $message = "{$count} athletes KYC verified successfully";
                \App\Services\ActivityLogService::logBulkAction('bulk_verify_kyc', 'athletes', $count, 'KYC verification');
                break;
            case 'reject':
                $query->update([
                    'aadhaar_status' => 'failed',
                    'is_approved' => false
                ]);
                $message = "{$count} athletes KYC rejected successfully";
                \App\Services\ActivityLogService::logBulkAction('bulk_reject_kyc', 'athletes', $count, 'KYC rejection');
                break;
            case 'reset':
                $query->update([
                    'aadhaar_status' => 'pending',
                    'aadhaar_ref' => null,
                    'is_approved' => false
                ]);
                $message = "{$count} athletes KYC reset successfully";
                \App\Services\ActivityLogService::logBulkAction('bulk_reset_kyc', 'athletes', $count, 'KYC reset');
                break;
        }

        return back()->with('success', $message);
    }

    public function dashboard()
    {
        $baseQuery = Athlete::query();
        
        $stateId = $this->getStateId();
        if ($stateId) {
            $baseQuery->where('state_id', $stateId);
        }
        
        $stats = [
            'total_athletes' => (clone $baseQuery)->count(),
            'total_kyc' => (clone $baseQuery)->whereNotNull('aadhaar_number')->count(),
            'pending_kyc' => (clone $baseQuery)->whereIn('aadhaar_status', ['pending', 'otp_generated'])->count(),
            'verified_kyc' => (clone $baseQuery)->where('aadhaar_status', 'verified')->count(),
            'failed_kyc' => (clone $baseQuery)->where('aadhaar_status', 'failed')->count(),
            'approved_athletes' => (clone $baseQuery)->where('is_approved', true)->count(),
            'google_registrations' => (clone $baseQuery)->where('source', 'google')->count(),
        ];

        $recentKycQuery = Athlete::whereNotNull('aadhaar_number');
        
        $recentRegistrationsQuery = Athlete::where('source', 'google');
        
        if ($stateId) {
            $recentKycQuery->where('state_id', $stateId);
            $recentRegistrationsQuery->where('state_id', $stateId);
        }
        
        $recentKyc = $recentKycQuery->orderBy('updated_at', 'desc')
                        ->paginate(10, ['*'], 'kyc_page');

        $recentRegistrations = $recentRegistrationsQuery->orderBy('created_at', 'desc')
                                  ->paginate(10, ['*'], 'reg_page');

        return view('admin.kyc.dashboard', compact('stats', 'recentKyc', 'recentRegistrations'));
    }
}