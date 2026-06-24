<?php

namespace App\Imports;

use App\Models\Athlete;
use App\Models\Academy;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AthletesImport implements ToModel, WithHeadingRow
{
    private $skippedCount = 0;

    public function model(array $row)
    {
        // Skip empty rows
        if (empty($row['name']) || empty($row['email'])) {
            $this->skippedCount++;
            return null;
        }

        // Check if athlete already exists
        if (Athlete::where('email', $row['email'])->exists()) {
            $this->skippedCount++;
            return null;
        }

        // Find academy by name if provided
        $academyId = null;
        if (!empty($row['academy'])) {
            $academy = Academy::where('name', $row['academy'])->first();
            if ($academy) {
                $academyId = $academy->id;
            }
        }

        // Find coach by name if provided
        $coachId = null;
        if (!empty($row['coach'])) {
            $coach = Athlete::where('name', $row['coach'])->where('user_role', 'coach')->first();
            if ($coach) {
                $coachId = $coach->id;
            }
        }

        // Parse achievements if provided (format: "Title - Event - Position - Year | Title2 - Event2 - Position2 - Year2")
        $achievements = null;
        if (!empty($row['achievements']) && $row['achievements'] !== 'None') {
            $achievementsList = explode('|', $row['achievements']);
            $parsedAchievements = [];
            foreach ($achievementsList as $achievement) {
                $parts = array_map('trim', explode('-', $achievement));
                if (count($parts) >= 1) {
                    $parsedAchievements[] = [
                        'title' => $parts[0] ?? '',
                        'event' => $parts[1] ?? '',
                        'position' => $parts[2] ?? '',
                        'year' => $parts[3] ?? ''
                    ];
                }
            }
            if (!empty($parsedAchievements)) {
                $achievements = $parsedAchievements;
            }
        }
        
        // Parse education if provided (format: "Degree - Institution - Year | Degree2 - Institution2 - Year2")
        $education = null;
        if (!empty($row['education']) && $row['education'] !== 'None') {
            $educationList = explode('|', $row['education']);
            $parsedEducation = [];
            foreach ($educationList as $edu) {
                $parts = array_map('trim', explode('-', $edu));
                if (count($parts) >= 1 && !empty($parts[0])) {
                    $parsedEducation[] = [
                        'degree' => $parts[0] ?? '',
                        'institution' => $parts[1] ?? '',
                        'year' => $parts[2] ?? ''
                    ];
                }
            }
            if (!empty($parsedEducation)) {
                $education = $parsedEducation;
            }
        }
        
        // Parse languages if provided (format: "Language - Proficiency | Language2 - Proficiency2")
        $languages = null;
        if (!empty($row['languages']) && $row['languages'] !== 'None') {
            $languageList = explode('|', $row['languages']);
            $parsedLanguages = [];
            foreach ($languageList as $lang) {
                $parts = array_map('trim', explode('-', $lang));
                if (count($parts) >= 1 && !empty($parts[0])) {
                    $parsedLanguages[] = [
                        'name' => $parts[0] ?? '',
                        'proficiency' => strtolower($parts[1] ?? 'basic'),
                        'can_read' => true,
                        'can_write' => true,
                        'can_speak' => true
                    ];
                }
            }
            if (!empty($parsedLanguages)) {
                $languages = $parsedLanguages;
            }
        }
        
        // Parse medical history if provided (format: "Condition - Year - Notes | Condition2 - Year2 - Notes2")
        $medicalHistory = null;
        if (!empty($row['medical_history']) && $row['medical_history'] !== 'None') {
            $medicalList = explode('|', $row['medical_history']);
            $parsedMedical = [];
            foreach ($medicalList as $medical) {
                $parts = array_map('trim', explode('-', $medical));
                if (count($parts) >= 1 && !empty($parts[0])) {
                    $parsedMedical[] = [
                        'condition' => $parts[0] ?? '',
                        'year' => $parts[1] ?? '',
                        'notes' => $parts[2] ?? ''
                    ];
                }
            }
            if (!empty($parsedMedical)) {
                $medicalHistory = $parsedMedical;
            }
        }
        
        // Parse kit details if provided (format: "Item - Size - Brand - Notes | Item2 - Size2 - Brand2 - Notes2")
        $kitDetails = null;
        if (!empty($row['kit_details']) && $row['kit_details'] !== 'None') {
            $kitList = explode('|', $row['kit_details']);
            $parsedKit = [];
            foreach ($kitList as $kit) {
                $parts = array_map('trim', explode('-', $kit));
                if (count($parts) >= 1 && !empty($parts[0])) {
                    $parsedKit[] = [
                        'item' => $parts[0] ?? '',
                        'size' => $parts[1] ?? '',
                        'brand' => $parts[2] ?? '',
                        'notes' => $parts[3] ?? ''
                    ];
                }
            }
            if (!empty($parsedKit)) {
                $kitDetails = $parsedKit;
            }
        }
        
        // Parse bank info if provided (format: "Account Holder - Bank Name - Account Number")
        $bankInfo = null;
        if (!empty($row['bank_info']) && $row['bank_info'] !== 'None') {
            $parts = array_map('trim', explode('-', $row['bank_info']));
            if (count($parts) >= 1 && !empty($parts[0])) {
                $bankInfo = [
                    'account_holder' => $parts[0] ?? '',
                    'bank_name' => $parts[1] ?? '',
                    'account_number' => $parts[2] ?? '',
                    'ifsc_code' => ''
                ];
            }
        }

        return Athlete::create([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password'] ?? 'password123'),
            'phone' => $row['phone'] ?? null,
            'dob' => !empty($row['date_of_birth']) ? $row['date_of_birth'] : null,
            'gender' => !empty($row['gender']) ? strtolower($row['gender']) : null,
            'blood_group' => $row['blood_group'] ?? null,
            'father_name' => $row['father_name'] ?? null,
            'bio' => $row['bio'] ?? null,
            'height' => !empty($row['height_cm']) && is_numeric($row['height_cm']) ? $row['height_cm'] : null,
            'weight' => !empty($row['weight_kg']) && is_numeric($row['weight_kg']) ? $row['weight_kg'] : null,
            'academy_id' => $academyId,
            'coach_id' => $coachId,
            'success_story' => $row['success_story'] ?? null,
            'achievements' => $achievements,
            'education' => $education,
            'languages' => $languages,
            'medical_history' => $medicalHistory,
            'kit_details' => $kitDetails,
            'bank_info' => $bankInfo,
            'role' => $row['role'] ?? 'user',
            'status' => $row['status'] ?? 'active',
            'aadhaar_status' => $row['kyc_status'] ?? 'pending',
            'is_approved' => filter_var($row['approved'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'source' => 'excel',
            'imported_at' => now(),
            'email_verified_at' => now(),
        ]);
    }

    public function getSkippedCount()
    {
        return $this->skippedCount;
    }
}
