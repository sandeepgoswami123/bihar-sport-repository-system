<?php

namespace App\Http\Controllers;

use App\Models\AthleteProfileUpdate;
use App\Models\Athlete;
use App\Services\AuthService;
use Illuminate\Http\Request;

class ProfileUpdateController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:100000',
            'status' => 'nullable|string|in:pending,approved,rejected',
            'state_id' => 'nullable|string|max:50'
        ]);
        
        $query = AthleteProfileUpdate::with('athlete')->orderBy('created_at', 'desc');
        
        // Only show profile updates for approved athletes
        $query->whereHas('athlete', function($q) {
            $q->where('is_approved', true);
        });
        
        // State admin can only see updates from their state
        $stateId = AuthService::getStateId();
        if ($stateId) {
            $query->whereHas('athlete', function($q) use ($stateId) {
                $q->where('state_id', $stateId);
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Super admin can filter by state
        if (AuthService::isSuperAdmin() && $request->filled('state_id')) {
            $stateIdFilter = $request->state_id;
            $query->whereHas('athlete', function($q) use ($stateIdFilter) {
                $q->where('state_id', $stateIdFilter);
            });
        }
        
        // Get all updates and group by athlete
        $allUpdates = $query->get();
        $groupedUpdates = $allUpdates->groupBy('athlete_id');
        
        // Convert to collection with athlete info
        $athleteUpdates = $groupedUpdates->map(function($updates, $athleteId) {
            return [
                'athlete' => $updates->first()->athlete,
                'updates' => $updates,
                'latest_update' => $updates->first()->created_at,
                'has_pending' => $updates->where('status', 'pending')->count() > 0
            ];
        })->sortByDesc('latest_update');
        
        // Paginate manually
        $perPage = $request->input('per_page', 15);
        $currentPage = $request->input('page', 1);
        $athleteUpdatesCollection = collect($athleteUpdates->values());
        $updates = new \Illuminate\Pagination\LengthAwarePaginator(
            $athleteUpdatesCollection->forPage($currentPage, $perPage),
            $athleteUpdatesCollection->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        return view('admin.profile-updates.index', compact('updates'));
    }
    
    public function approveFields(Request $request, AthleteProfileUpdate $update)
    {
        $request->validate([
            'fields' => 'required|array|min:1',
            'fields.*' => 'string'
        ]);
        
        $athlete = $update->athlete;
        
        // Check if athlete is approved - only approved athletes can have profile updates
        if (!$athlete->is_approved) {
            return back()->with('error', 'Cannot update profile for unapproved athlete. Athlete must complete registration first.');
        }
        
        $fieldsToApprove = $request->input('fields', []);
        $approvedFields = $update->approved_fields ?? [];
        $rejectedFields = $update->rejected_fields ?? [];
        
        // Apply approved changes to athlete profile and track approved fields
        foreach ($fieldsToApprove as $field) {
            if (isset($update->pending_changes[$field])) {
                // Update athlete's actual field value
                $athlete->$field = $update->pending_changes[$field]['new'];
                
                // Store the approved value (not the change structure)
                $approvedFields[$field] = $update->pending_changes[$field]['new'];
                
                // Remove from rejected fields if it was previously rejected
                unset($rejectedFields[$field]);
            }
        }
        
        $athlete->save();
        
        // Update the profile update record
        $update->update([
            'approved_fields' => $approvedFields,
            'rejected_fields' => $rejectedFields,
            'status' => $this->calculateStatus($update, $approvedFields, $rejectedFields),
            'approved_by' => AuthService::id(),
            'approved_by_type' => AuthService::isSuperAdmin() ? 'App\\Models\\SuperAdmin' : 'App\\Models\\StateAdmin',
            'approved_at' => now()
        ]);
        
        // Log the approval
        $this->logApproval($athlete, $fieldsToApprove);
        
        $fieldCount = count($fieldsToApprove);
        $fieldText = $fieldCount === 1 ? 'field' : 'fields';
        
        return back()->with('success', "{$fieldCount} {$fieldText} approved successfully.");
    }
    
    public function rejectFields(Request $request, AthleteProfileUpdate $update)
    {
        $request->validate([
            'fields' => 'required|array|min:1',
            'fields.*' => 'string',
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        $athlete = $update->athlete;
        
        // Check if athlete is approved - only approved athletes can have profile updates
        if (!$athlete->is_approved) {
            return back()->with('error', 'Cannot process profile update for unapproved athlete. Athlete must complete registration first.');
        }
        
        $fieldsToReject = $request->input('fields', []);
        $approvedFields = $update->approved_fields ?? [];
        $rejectedFields = $update->rejected_fields ?? [];
        $rejectionReason = $request->input('rejection_reason');
        
        // Track rejected fields with reason
        foreach ($fieldsToReject as $field) {
            if (isset($update->pending_changes[$field])) {
                $rejectedFields[$field] = [
                    'reason' => $rejectionReason,
                    'rejected_at' => now()->toISOString()
                ];
                
                // Remove from approved fields if it was previously approved
                unset($approvedFields[$field]);
            }
        }
        
        // Update rejection record
        $update->update([
            'approved_fields' => $approvedFields,
            'rejected_fields' => $rejectedFields,
            'status' => $this->calculateStatus($update, $approvedFields, $rejectedFields),
            'approved_by' => AuthService::id(),
            'approved_by_type' => AuthService::isSuperAdmin() ? 'App\\Models\\SuperAdmin' : 'App\\Models\\StateAdmin',
            'approved_at' => now()
        ]);
        
        $fieldCount = count($fieldsToReject);
        $fieldText = $fieldCount === 1 ? 'field' : 'fields';
        
        return back()->with('success', "{$fieldCount} {$fieldText} rejected successfully.");
    }
    
    private function calculateStatus($update, $approvedFields, $rejectedFields)
    {
        $totalFields = count($update->pending_changes);
        $processedFields = count($approvedFields) + count($rejectedFields);
        
        if ($processedFields === 0) {
            return 'pending';
        } elseif ($processedFields === $totalFields) {
            return count($approvedFields) > 0 ? 'approved' : 'rejected';
        } else {
            return 'partial';
        }
    }
    
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'update_ids' => 'required|array|max:100',
            'update_ids.*' => 'integer|exists:athlete_profile_updates,id'
        ]);
        
        $updateIds = $request->input('update_ids', []);
        $updates = AthleteProfileUpdate::whereIn('id', $updateIds)->where('status', 'pending')->get();
        
        $processedCount = 0;
        
        foreach ($updates as $update) {
            // Apply all pending changes
            $athlete = $update->athlete;
            $approvedFields = [];
            
            foreach ($update->pending_changes as $field => $change) {
                $athlete->$field = $change['new'];
                $approvedFields[$field] = $change['new'];
            }
            $athlete->save();
            
            // Update status
            $update->update([
                'approved_fields' => $approvedFields,
                'rejected_fields' => [],
                'status' => 'approved',
                'approved_by' => AuthService::id(),
                'approved_by_type' => AuthService::isSuperAdmin() ? 'App\\Models\\SuperAdmin' : 'App\\Models\\StateAdmin',
                'approved_at' => now()
            ]);
            
            $processedCount++;
        }
        
        return back()->with('success', "{$processedCount} profile updates approved successfully.");
    }
    

    
    // Delete methods for profile updates
    public function delete(AthleteProfileUpdate $update)
    {
        $athleteName = $update->athlete->name;
        $update->delete();
        
        // Log the deletion
        \App\Services\ActivityLogService::logAction(
            'delete_profile_update',
            'profile_update',
            $update->id,
            "Deleted profile update for {$athleteName}"
        );
        
        return back()->with('success', 'Profile update deleted successfully.');
    }
    
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'update_ids' => 'required|array|max:100',
            'update_ids.*' => 'integer|exists:athlete_profile_updates,id'
        ]);
        
        $updates = AthleteProfileUpdate::whereIn('id', $request->update_ids)->get();
        $count = $updates->count();
        
        // Log before deletion
        foreach ($updates as $update) {
            \App\Services\ActivityLogService::logAction(
                'bulk_delete_profile_update',
                'profile_update',
                $update->id,
                "Bulk deleted profile update for {$update->athlete->name}"
            );
        }
        
        AthleteProfileUpdate::whereIn('id', $request->update_ids)->delete();
        
        return back()->with('success', "{$count} profile updates deleted successfully.");
    }
    
    public function updateRequestStatus(Request $request, AthleteProfileUpdate $update)
    {
        $request->validate([
            'action' => 'required|in:approve_all,reject_all,approve_pending,reject_pending',
            'rejection_reason' => 'required_if:action,reject_all,reject_pending|string|max:500'
        ]);
        
        $athlete = $update->athlete;
        
        if (!$athlete->is_approved) {
            return back()->with('error', 'Cannot process profile update for unapproved athlete.');
        }
        
        $approvedFields = $update->approved_fields ?? [];
        $rejectedFields = $update->rejected_fields ?? [];
        
        if ($request->action === 'approve_all') {
            // Approve all fields
            foreach ($update->pending_changes as $field => $change) {
                $athlete->$field = $change['new'];
                $approvedFields[$field] = $change['new'];
            }
            $rejectedFields = [];
            $athlete->save();
            
        } elseif ($request->action === 'reject_all') {
            // Reject all fields
            foreach ($update->pending_changes as $field => $change) {
                $rejectedFields[$field] = [
                    'reason' => $request->rejection_reason,
                    'rejected_at' => now()->toISOString()
                ];
            }
            $approvedFields = [];
            
        } elseif ($request->action === 'approve_pending') {
            // Approve only pending (not already approved/rejected) fields
            foreach ($update->pending_changes as $field => $change) {
                if (!isset($approvedFields[$field]) && !isset($rejectedFields[$field])) {
                    $athlete->$field = $change['new'];
                    $approvedFields[$field] = $change['new'];
                }
            }
            $athlete->save();
            
        } elseif ($request->action === 'reject_pending') {
            // Reject only pending (not already approved/rejected) fields
            foreach ($update->pending_changes as $field => $change) {
                if (!isset($approvedFields[$field]) && !isset($rejectedFields[$field])) {
                    $rejectedFields[$field] = [
                        'reason' => $request->rejection_reason,
                        'rejected_at' => now()->toISOString()
                    ];
                }
            }
        }
        
        $update->update([
            'approved_fields' => $approvedFields,
            'rejected_fields' => $rejectedFields,
            'status' => $this->calculateStatus($update, $approvedFields, $rejectedFields),
            'approved_by' => AuthService::id(),
            'approved_by_type' => AuthService::isSuperAdmin() ? 'App\\Models\\SuperAdmin' : 'App\\Models\\StateAdmin',
            'approved_at' => now(),
            'rejection_reason' => in_array($request->action, ['reject_all', 'reject_pending']) ? $request->rejection_reason : $update->rejection_reason
        ]);
        
        $actionText = match($request->action) {
            'approve_all' => 'All fields approved',
            'reject_all' => 'All fields rejected',
            'approve_pending' => 'All pending fields approved',
            'reject_pending' => 'All pending fields rejected'
        };
        
        return back()->with('success', $actionText . ' successfully.');
    }
    
    private function logApproval($athlete, $fields)
    {
        $fieldNames = implode(', ', $fields);
        $description = "Approved fields ({$fieldNames}) for {$athlete->name}";
        
        if (AuthService::isSuperAdmin()) {
            \App\Services\ActivityLogService::logSuperAdmin(
                AuthService::id(),
                AuthService::user()->name,
                'approve_profile_fields',
                'athlete',
                $athlete->id,
                $description
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                AuthService::id(),
                AuthService::user()->name,
                'approve_profile_fields',
                'athlete',
                $athlete->id,
                $description
            );
        }
    }
}