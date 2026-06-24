<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminLog;
use App\Models\StateAdminLog;
use App\Models\AthleteLog;
use App\Models\SystemActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function superAdminLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000',
            'action' => 'nullable|string|max:50|alpha_dash',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);
        
        $query = SuperAdminLog::orderBy('created_at', 'desc');
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 15);
        $logs = $query->paginate($perPage)->withQueryString();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'suspend', 'unsuspend', 'verify', 'reset', 'import', 'export', 'bulk_action', 'email_sent', 'document_upload', 'document_delete', 'profile_update', 'kyc_verify', 'kyc_reject', 'role_change', 'permission_update'];
        
        return view('admin.logs.super-admin', compact('logs', 'actions'));
    }
    
    public function stateAdminLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000',
            'action' => 'nullable|string|max:50|alpha_dash',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);
        
        $query = StateAdminLog::orderBy('created_at', 'desc');
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $perPage = $request->input('per_page', 15);
        $logs = $query->paginate($perPage)->withQueryString();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'suspend', 'unsuspend', 'verify', 'reset', 'import', 'export', 'bulk_action', 'email_sent', 'document_upload', 'document_delete', 'profile_update', 'kyc_verify', 'kyc_reject'];
        
        return view('admin.logs.state-admin', compact('logs', 'actions'));
    }
    
    public function athleteLogs(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000',
            'action' => 'nullable|string|max:50|alpha_dash',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);
        
        // Build base queries with filters applied from the start
        $athleteLogsQuery = AthleteLog::select(
            'id', 'user_id', 'action', 'target_entity', 'target_id', 'description', 'reason',
            'ip_address', 'user_agent', 'created_at', 'updated_at'
        )->selectRaw("'athlete' as log_source, 'athlete' as performed_by_type");
        
        $superAdminLogsQuery = SuperAdminLog::select(
            'id', 'user_id', 'action', 'target_entity', 'target_id', 'description', 'reason',
            'ip_address', 'user_agent', 'created_at', 'updated_at'
        )->selectRaw("'super_admin' as log_source, 'super_admin' as performed_by_type")
        ->where('target_entity', 'athlete');
        
        $stateAdminLogsQuery = StateAdminLog::select(
            'id', 'user_id', 'action', 'target_entity', 'target_id', 'description', 'reason',
            'ip_address', 'user_agent', 'created_at', 'updated_at'
        )->selectRaw("'state_admin' as log_source, 'state_admin' as performed_by_type")
        ->where('target_entity', 'athlete');
        
        // Apply filters to each query
        if ($request->filled('action')) {
            $action = $request->action;
            $athleteLogsQuery->where('action', $action);
            $superAdminLogsQuery->where('action', $action);
            $stateAdminLogsQuery->where('action', $action);
        }
        
        if ($request->filled('date_from')) {
            $dateFrom = $request->date_from;
            $athleteLogsQuery->whereDate('created_at', '>=', $dateFrom);
            $superAdminLogsQuery->whereDate('created_at', '>=', $dateFrom);
            $stateAdminLogsQuery->whereDate('created_at', '>=', $dateFrom);
        }
        
        if ($request->filled('date_to')) {
            $dateTo = $request->date_to;
            $athleteLogsQuery->whereDate('created_at', '<=', $dateTo);
            $superAdminLogsQuery->whereDate('created_at', '<=', $dateTo);
            $stateAdminLogsQuery->whereDate('created_at', '<=', $dateTo);
        }
        
        // Create union query with all filters already applied
        $unionQuery = $athleteLogsQuery->union($superAdminLogsQuery)->union($stateAdminLogsQuery);
        
        $perPage = $request->input('per_page', 15);
        
        // Use DB::table to handle union pagination
        $logs = DB::table(DB::raw("({$unionQuery->toSql()}) as combined_logs"))
            ->mergeBindings($unionQuery->getQuery())
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        
        $actions = ['verify_kyc', 'update_profile', 'complete_profile', 'contact_change_request', 'contact_changed', 'disabled', 'enabled', 'profile_update_request', 'save_state_documents', 'send_first_reminder', 'submit_for_approval', 'login', 'logout', 'create', 'update', 'delete', 'approve', 'reject', 'suspend', 'unsuspend', 'reject_kyc', 'go_back_step', 'auto_reject', 'document_upload', 'document_delete', 'email_sent', 'profile_change', 'password_change', 'otp_verify', 'registration_step'];
        
        return view('admin.logs.athlete', compact('logs', 'actions'));
    }
    
    public function systemActivity(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000',
            'user_type' => 'nullable|string|in:super_admin,state_admin,athlete',
            'action' => 'nullable|string|max:50|alpha_dash',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);
        
        $query = SystemActivityLog::orderBy('created_at', 'desc');
        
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
        
        $perPage = $request->input('per_page', 15);
        $logs = $query->paginate($perPage)->withQueryString();
        $userTypes = ['super_admin', 'state_admin', 'athlete'];
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'enabled', 'disabled', 'approve', 'reject', 'suspend', 'unsuspend', 'verify_kyc', 'reject_kyc', 'import', 'export', 'bulk_action', 'email_sent', 'document_upload', 'document_delete', 'profile_update', 'role_change', 'permission_update', 'otp_verify', 'registration_step'];
        
        return view('admin.logs.system-activity', compact('logs', 'userTypes', 'actions'));
    }
    
    // Delete methods for logs
    public function deleteSuperAdminLog($id)
    {
        $log = \App\Models\SuperAdminLog::findOrFail($id);
        $log->delete();
        
        return back()->with('success', 'Log entry deleted successfully.');
    }
    
    public function deleteStateAdminLog($id)
    {
        $log = \App\Models\StateAdminLog::findOrFail($id);
        $log->delete();
        
        return back()->with('success', 'Log entry deleted successfully.');
    }
    
    public function deleteAthleteLog($id)
    {
        $log = \App\Models\AthleteLog::findOrFail($id);
        $log->delete();
        
        return back()->with('success', 'Log entry deleted successfully.');
    }
    
    public function deleteSystemLog($id)
    {
        $log = \App\Models\SystemActivityLog::findOrFail($id);
        $log->delete();
        
        return back()->with('success', 'Log entry deleted successfully.');
    }
    
    // Bulk delete methods
    public function bulkDeleteSuperAdminLogs(Request $request)
    {
        $request->validate(['log_ids' => 'required|array']);
        
        $count = \App\Models\SuperAdminLog::whereIn('id', $request->log_ids)->delete();
        
        return back()->with('success', "{$count} log entries deleted successfully.");
    }
    
    public function bulkDeleteStateAdminLogs(Request $request)
    {
        $request->validate(['log_ids' => 'required|array']);
        
        $count = \App\Models\StateAdminLog::whereIn('id', $request->log_ids)->delete();
        
        return back()->with('success', "{$count} log entries deleted successfully.");
    }
    
    public function bulkDeleteAthleteLogs(Request $request)
    {
        $request->validate(['log_ids' => 'required|array']);
        
        $totalDeleted = 0;
        
        foreach ($request->log_ids as $logId) {
            if (strpos($logId, '_') !== false) {
                [$source, $id] = explode('_', $logId, 2);
                
                switch ($source) {
                    case 'athlete':
                        if (\App\Models\AthleteLog::where('id', $id)->delete()) {
                            $totalDeleted++;
                        }
                        break;
                    case 'super_admin':
                        if (\App\Models\SuperAdminLog::where('id', $id)->where('target_entity', 'athlete')->delete()) {
                            $totalDeleted++;
                        }
                        break;
                    case 'state_admin':
                        if (\App\Models\StateAdminLog::where('id', $id)->where('target_entity', 'athlete')->delete()) {
                            $totalDeleted++;
                        }
                        break;
                }
            } else {
                // Fallback for old format
                if (\App\Models\AthleteLog::where('id', $logId)->delete()) {
                    $totalDeleted++;
                }
            }
        }
        
        return back()->with('success', "{$totalDeleted} log entries deleted successfully.");
    }
    
    public function bulkDeleteSystemLogs(Request $request)
    {
        $request->validate(['log_ids' => 'required|array']);
        
        $count = \App\Models\SystemActivityLog::whereIn('id', $request->log_ids)->delete();
        
        return back()->with('success', "{$count} log entries deleted successfully.");
    }
}