<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\AthleteProfileUpdate;

class AthleteDashboardController extends Controller
{

    public function index()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Additional security check
        if ($athlete->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Get pending profile updates count
        $pendingUpdatesCount = \App\Models\AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->count();

        return view('athlete.dashboard-modern', compact('athlete', 'pendingUpdatesCount'));
    }

    public function profile()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Get pending profile updates
        $pendingUpdates = AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get academies for dropdown
        $academies = \App\Models\Academy::where('status', 'active')
            ->orderBy('name')
            ->get();
        
        // Get coaches (athletes with coach role) for dropdown
        $coaches = \App\Models\Athlete::where('user_role', 'coach')
            ->where('is_approved', true)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        
        // Get events from t_events table
        $events = \App\Models\TEvent::orderBy('sport')->orderBy('tournament_name')->get();
        
        // Populate empty fields from Aadhaar data if available
        if ($athlete->aadhaar_data && is_array($athlete->aadhaar_data)) {
            $aadhaarData = $athlete->aadhaar_data;
            
            // Auto-populate father_name from care_of if empty
            if (empty($athlete->father_name) && !empty($aadhaarData['care_of'])) {
                $athlete->father_name = $aadhaarData['care_of'];
            }
            
            // Auto-populate address from Aadhaar if empty
            if (empty($athlete->address) && !empty($aadhaarData['address'])) {
                $athlete->address = $aadhaarData['address'];
            }
        }
            
        return view('athlete.profile', compact('athlete', 'pendingUpdates', 'academies', 'coaches', 'events'));
    }

    public function updateProfile(Request $request)
    {
        // Validate all fields including new extended profile fields
        $request->validate([
            'phone' => 'nullable|string|max:15|regex:/^\+?[1-9]\d{1,14}$/',
            'father_name' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'bio' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Physical measurements
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            // Academy and coach
            'academy_id' => 'nullable|exists:academies,id',
            'coach_id' => 'nullable|exists:athletes,id',
            // Education (array validation)
            'education' => 'nullable|array',
            'education.*.degree' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.year' => 'nullable|string|max:10',
            // Languages
            'languages' => 'nullable|array',
            'languages.*.name' => 'nullable|string|max:100',
            'languages.*.proficiency' => 'nullable|in:basic,intermediate,advanced,native',
            'languages.*.can_read' => 'nullable|boolean',
            'languages.*.can_write' => 'nullable|boolean',
            'languages.*.can_speak' => 'nullable|boolean',
            // Achievements
            'achievements' => 'nullable|array',
            'achievements.*.title' => 'nullable|string|max:255',
            'achievements.*.event' => 'nullable|string|max:255',
            'achievements.*.position' => 'nullable|string|max:50',
            'achievements.*.year' => 'nullable|string|max:10',
            // Success story
            'success_story' => 'nullable|string|max:1000',
            // Medical history
            'medical_history' => 'nullable|array',
            'medical_history.*.condition' => 'nullable|string|max:255',
            'medical_history.*.year' => 'nullable|string|max:10',
            'medical_history.*.notes' => 'nullable|string|max:500',
            // Kit details
            'kit_details' => 'nullable|array',
            'kit_details.*.item' => 'nullable|string|max:255',
            'kit_details.*.size' => 'nullable|string|max:50',
            'kit_details.*.brand' => 'nullable|string|max:100',
            'kit_details.*.notes' => 'nullable|string|max:500',
            // Bank info
            'bank_info.account_holder' => 'nullable|string|max:255',
            'bank_info.account_number' => 'nullable|string|max:50',
            'bank_info.ifsc_code' => 'nullable|string|max:20',
            'bank_info.bank_name' => 'nullable|string|max:255'
        ]);

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // Check if there's an existing pending update to merge with
        $existingUpdate = AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->first();
        
        // Define all allowed fields including new extended profile fields
        $allowedFields = [
            'phone', 'blood_group', 'bio', 'height', 'weight', 'academy_id', 'coach_id',
            'education', 'languages', 'achievements', 'success_story', 'medical_history',
            'kit_details', 'bank_info'
        ];
        
        // Only allow father_name if it's not from Aadhaar verification
        if (!($athlete->aadhaar_data && isset($athlete->aadhaar_data['care_of']))) {
            $allowedFields[] = 'father_name';
        }
        
        $data = $request->only($allowedFields);
        
        // Clean up array fields - remove empty entries
        $arrayFields = ['education', 'languages', 'achievements', 'medical_history', 'kit_details'];
        foreach ($arrayFields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = array_filter($data[$field], function($item) {
                    if (!is_array($item)) {
                        return !empty($item);
                    }
                    // For arrays, check if any non-empty values exist
                    $hasContent = false;
                    foreach ($item as $key => $value) {
                        if ($key !== 'file_path' && !empty($value)) {
                            $hasContent = true;
                            break;
                        }
                    }
                    return $hasContent;
                });
                $data[$field] = array_values($data[$field]); // Re-index array
                
                // If array is empty after filtering, remove it from data
                if (empty($data[$field])) {
                    unset($data[$field]);
                }
            }
        }
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($athlete->photo && Storage::disk('public')->exists($athlete->photo)) {
                Storage::disk('public')->delete($athlete->photo);
            }
            
            $photoPath = $request->file('photo')->store('uploads/athletes/photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        // Handle bank_info field - remove if all fields are empty
        if (isset($data['bank_info']) && is_array($data['bank_info'])) {
            $hasContent = false;
            foreach ($data['bank_info'] as $value) {
                if (!empty($value)) {
                    $hasContent = true;
                    break;
                }
            }
            if (!$hasContent) {
                unset($data['bank_info']);
            }
        }
        
        // Check if there are any changes
        $changes = [];
        foreach ($data as $field => $value) {
            $currentValue = $athlete->$field;
            
            // Handle array/JSON fields comparison
            if (in_array($field, $arrayFields) || $field === 'bank_info') {
                $currentValue = is_array($currentValue) ? $currentValue : [];
                $value = is_array($value) ? $value : [];
                
                // Skip if both are empty arrays
                if (empty($currentValue) && empty($value)) {
                    continue;
                }
                
                // Use proper array comparison
                if (serialize($currentValue) !== serialize($value)) {
                    $changes[$field] = [
                        'old' => $currentValue,
                        'new' => $value
                    ];
                }
            } else {
                // For simple fields, handle null/empty comparison properly
                $currentValueNormalized = $currentValue === null ? '' : (string)$currentValue;
                $valueNormalized = $value === null ? '' : (string)$value;
                
                // Skip if both values are empty/null
                if ($currentValueNormalized === '' && $valueNormalized === '') {
                    continue;
                }
                
                if ($currentValueNormalized !== $valueNormalized) {
                    $changes[$field] = [
                        'old' => $currentValue,
                        'new' => $value
                    ];
                }
            }
        }
        
        if (empty($changes)) {
            return redirect()->route('athlete.profile')->with('info', 'No changes detected.');
        }
        
        if ($existingUpdate) {
            // Get current state
            $mergedChanges = $existingUpdate->pending_changes;
            $approvedFields = $existingUpdate->approved_fields ?? [];
            $rejectedFields = $existingUpdate->rejected_fields ?? [];
            
            // Add or update fields with new changes
            foreach ($changes as $field => $change) {
                $mergedChanges[$field] = $change;
                
                // IMPORTANT: If user resubmits a rejected field with new value, 
                // remove it from rejected_fields so it can be reviewed again
                if (isset($rejectedFields[$field])) {
                    unset($rejectedFields[$field]);
                }
                
                // If user resubmits an approved field with different value,
                // remove it from approved_fields so it needs approval again
                if (isset($approvedFields[$field])) {
                    // Check if the new value is different from approved value
                    if (serialize($approvedFields[$field]) !== serialize($change['new'])) {
                        unset($approvedFields[$field]);
                    }
                }
            }
            
            // Calculate new status
            $totalFields = count($mergedChanges);
            $processedFields = count($approvedFields) + count($rejectedFields);
            
            if ($processedFields === 0) {
                $newStatus = 'pending';
            } elseif ($processedFields === $totalFields) {
                $newStatus = count($approvedFields) > 0 ? 'approved' : 'rejected';
            } else {
                $newStatus = 'partial';
            }
            
            $existingUpdate->update([
                'pending_changes' => $mergedChanges,
                'approved_fields' => $approvedFields,
                'rejected_fields' => $rejectedFields,
                'status' => $newStatus,
                'updated_at' => now()
            ]);
            $updateId = $existingUpdate->id;
        } else {
            // Create new profile update request
            $newUpdate = AthleteProfileUpdate::create([
                'athlete_id' => $athlete->id,
                'pending_changes' => $changes,
                'status' => 'pending'
            ]);
            $updateId = $newUpdate->id;
        }
        
        // Log profile update request
        $action = $existingUpdate ? 'Updated existing' : 'Submitted new';
        \App\Services\ActivityLogService::logAthlete(
            $athlete->id,
            $athlete->name,
            'profile_update_request',
            'athlete',
            $athlete->id,
            "$action profile update request with " . count($changes) . " field(s)"
        );

        $message = $existingUpdate ? 'Profile changes updated in existing request.' : 'Profile update request submitted for approval.';
        return redirect()->route('athlete.profile')->with('success', $message);
    }

    public function achievements()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        $pendingUpdatesCount = \App\Models\AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->count();
        
        return view('athlete.achievements', compact('athlete', 'pendingUpdatesCount'));
    }

    public function academy()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        $academies = \App\Models\Academy::where('status', 'active')
            ->orderBy('name')
            ->get();
        
        $pendingUpdatesCount = \App\Models\AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->count();
        
        return view('athlete.academy', compact('athlete', 'academies', 'pendingUpdatesCount'));
    }

    public function coach()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        $pendingUpdatesCount = \App\Models\AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->count();
        
        return view('athlete.coach', compact('athlete', 'pendingUpdatesCount'));
    }

    public function getCoachesByAcademy(Request $request)
    {
        $academyId = $request->input('academy_id');
        
        if (!$academyId) {
            return response()->json([]);
        }
        
        // Get coaches (athletes with coach role) for the selected academy
        $coaches = \App\Models\Athlete::where('user_role', 'coach')
            ->where('academy_id', $academyId)
            ->where('is_approved', true)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($coaches);
    }

    public function events()
    {
        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        $pendingUpdatesCount = \App\Models\AthleteProfileUpdate::where('athlete_id', $athlete->id)
            ->whereIn('status', ['pending', 'partial'])
            ->count();
        
        // Get events from t_events table
        $events = \App\Models\TEvent::orderBy('sport')->orderBy('tournament_name')->get();
        
        return view('athlete.events', compact('athlete', 'events', 'pendingUpdatesCount'));
    }
}