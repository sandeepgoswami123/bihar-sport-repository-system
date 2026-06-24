<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\Http\Request;

class AthleteApiController extends Controller
{
    public function getRegisteredUsers(Request $request)
    {
        try {
            // Get query parameters
            $start = $request->get('start', 0);
            $end = $request->get('end', 10);
            $state = $request->get('state');
            $uniqueId = $request->get('unique_id');
            
            // Build query
            $query = Athlete::query();
            
            // Apply filters
            if ($state && $state !== 'null') {
                $query->where('state_id', $state);
            }
            
            if ($uniqueId && $uniqueId !== 'null') {
                $query->where('unique_id', $uniqueId);
            }
            
            // Get athletes with pagination
            $athletes = $query->with(['academy', 'coach'])
                           ->skip($start)
                           ->take($end - $start)
                           ->get();
            
            // Transform data to match the required format
            $data = $athletes->map(function ($athlete) {
                return [
                    'id' => $athlete->id,
                    'unique_id' => $athlete->unique_id ?? 'N/A',
                    'temp_unique_id' => null,
                    'name' => $athlete->name,
                    'email' => $athlete->email,
                    'email_verified_at' => $athlete->email_verified_at,
                    'mobile' => $this->formatPhone($athlete->phone),
                    'isVerified' => $athlete->is_approved ? 1 : 0,
                    'user_type' => 1, // Default user type for athletes
                    'is_active' => $athlete->status === 'active' ? '1' : '0',
                    'is_status' => $this->mapStatus($athlete->status),
                    'is_agree' => '1', // Default value
                    'is_approve' => $athlete->is_approved ? '1' : '0',
                    'created_at' => $athlete->created_at ? $athlete->created_at->toISOString() : null,
                    'updated_at' => $athlete->updated_at ? $athlete->updated_at->toISOString() : null,
                    'usersprofile' => [
                        'id' => $athlete->id,
                        'user_id' => $athlete->id,
                        'father_name' => $athlete->father_name ?? 'N/A',
                        'dob' => $athlete->dob ? $athlete->dob->format('Y-m-d') : null,
                        'age' => $athlete->dob ? $athlete->dob->age : null,
                        'gender' => $athlete->gender ?? 'N/A',
                        'aadhaar' => $athlete->aadhaar_number ?? 'N/A',
                        'address' => $this->formatAddress($athlete),
                        'photo' => $this->getAthletePhoto($athlete),
                        'gender_permission' => 'all',
                        'state_permission' => 'all',
                        'created_at' => $athlete->created_at ? $athlete->created_at->toISOString() : null,
                        'updated_at' => $athlete->updated_at ? $athlete->updated_at->toISOString() : null,
                    ],
                    'playerprofile' => [
                        'id' => $athlete->id,
                        'user_id' => $athlete->id,
                        'country' => 'India',
                        'state' => $athlete->getStateName(),
                        'district' => $this->getAthleteDistrict($athlete),
                        
                        // Kit & Equipment Details
                        'tshirt_size' => $athlete->tshirt_size ?? 'N/A',
                        'trouser_size' => $athlete->trouser_size ?? 'N/A',
                        'tracksuit_size' => $athlete->tracksuit_size ?? 'N/A',
                        'kit_details' => $athlete->kit_details ?? null,
                        
                        // Education Details
                        'metric_certificate' => $athlete->metric_certificate ?? null,
                        'inter_certificate' => $athlete->inter_certificate ?? null,
                        'graduate_certificate' => $athlete->graduate_certificate ?? null,
                        'post_graduate_certificate' => $athlete->post_graduate_certificate ?? null,
                        'phd_certificate' => $athlete->phd_certificate ?? null,
                        'education' => $athlete->education ?? null,
                        
                        // Physical Measurements
                        'height' => $athlete->height ?? null,
                        'weight' => $athlete->weight ?? null,
                        
                        // Academy & Coach Details
                        'academy_id' => $athlete->academy_id ?? null,
                        'academy_name' => $this->getAcademyName($athlete),
                        'coach_id' => $athlete->coach_id ?? null,
                        'coach_name' => $this->getCoachName($athlete),
                        
                        // Languages
                        'languages' => $athlete->languages ?? null,
                        
                        // Achievements
                        'achievements' => $athlete->achievements ?? null,
                        
                        // Medical Information
                        'medical_history' => $athlete->medical_history ?? null,
                        
                        // Success Story
                        'success_story' => $athlete->success_story ?? null,
                        
                        // Additional ID Proof
                        'id_proof' => $athlete->id_proof ?? null,
                        
                        // Bank Information
                        'bank_info' => $athlete->bank_info ?? null,
                        
                        'created_at' => $athlete->created_at ? $athlete->created_at->toISOString() : null,
                        'updated_at' => $athlete->updated_at ? $athlete->updated_at->toISOString() : null,
                    ]
                ];
            });
            
            return response()->json([
                'status' => true,
                'message' => 'The Athletes Info',
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching users: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }
    
    private function formatPhone($phone)
    {
        if (empty($phone)) {
            return null;
        }
        
        // If phone is array, get first element
        if (is_array($phone)) {
            $phone = $phone[0] ?? null;
        }
        
        if (empty($phone)) {
            return null;
        }
        
        // Remove non-numeric characters and convert to integer
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        return $cleanPhone ? (int)$cleanPhone : null;
    }
    
    private function mapStatus($status)
    {
        switch ($status) {
            case 'active':
                return '3';
            case 'pending':
                return '1';
            case 'rejected':
                return '2';
            default:
                return '1';
        }
    }
    
    private function formatAddress($athlete)
    {
        $addressParts = [];
        
        // Handle address field (could be array or string)
        if (!empty($athlete->address)) {
            if (is_array($athlete->address)) {
                $addressString = implode(', ', array_filter($athlete->address));
                if ($addressString) {
                    $addressParts[] = $addressString;
                }
            } else {
                $addressParts[] = $athlete->address;
            }
        }
        
        // Add district if different from address
        $district = $this->getAthleteDistrict($athlete);
        if ($district !== 'N/A') {
            $currentAddress = implode(', ', $addressParts);
            if (stripos($currentAddress, $district) === false) {
                $addressParts[] = $district;
            }
        }
        
        // Add state if different from address
        $state = $athlete->getStateName();
        if ($state !== 'Not Available') {
            $currentAddress = implode(', ', $addressParts);
            if (stripos($currentAddress, $state) === false) {
                $addressParts[] = $state;
            }
        }
        
        // Add country if not already present
        $currentAddress = implode(', ', $addressParts);
        if (stripos($currentAddress, 'India') === false) {
            $addressParts[] = 'India';
        }
        
        return implode(', ', array_filter($addressParts)) ?: 'N/A';
    }
    
    private function getAthletePhoto($athlete)
    {
        // Priority 1: Check for aadhaar_photo (base64 data) and convert to file
        if (!empty($athlete->aadhaar_photo)) {
            $photoPath = $this->convertBase64ToFile($athlete->aadhaar_photo, $athlete->id);
            return $photoPath ? url('storage/' . $photoPath) : null;
        }
        
        // Priority 2: Check for regular photo file
        if (!empty($athlete->photo)) {
            return url('storage/' . $athlete->photo);
        }
        
        return null;
    }
    
    private function convertBase64ToFile($base64Data, $athleteId)
    {
        try {
            // Check if it's a valid base64 image
            if (!preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
                return null;
            }
            
            $extension = $matches[1]; // jpeg, png, etc.
            $base64String = substr($base64Data, strpos($base64Data, ',') + 1);
            $imageData = base64_decode($base64String);
            
            if ($imageData === false) {
                return null;
            }
            
            // Create filename
            $filename = 'aadhaar_photos/athlete_' . $athleteId . '.' . $extension;
            $fullPath = storage_path('app/public/' . $filename);
            
            // Create directory if it doesn't exist
            $directory = dirname($fullPath);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Check if file already exists
            if (file_exists($fullPath)) {
                return $filename;
            }
            
            // Save the image
            if (file_put_contents($fullPath, $imageData)) {
                return $filename;
            }
            
            return null;
            
        } catch (\Exception $e) {
            return null;
        }
    }
    
    private function getAcademyName($athlete)
    {
        if ($athlete->academy_id && $athlete->academy) {
            return $athlete->academy->name;
        }
        return null;
    }
    
    private function getCoachName($athlete)
    {
        if ($athlete->coach_id && $athlete->coach) {
            return $athlete->coach->name;
        }
        return null;
    }
    
    private function getAthleteDistrict($athlete)
    {
        // Priority 1: Aadhaar district (original source)
        if ($athlete->aadhaar_data && isset($athlete->aadhaar_data['split_address']['district'])) {
            return $athlete->aadhaar_data['split_address']['district'];
        }
        
        // Priority 2: Address array district
        if (is_array($athlete->address) && isset($athlete->address['district'])) {
            return $athlete->address['district'];
        }
        
        return 'N/A';
    }
}