<?php

namespace App\Exports;

use App\Models\Athlete;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AthletesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $athleteIds;

    public function __construct($athleteIds = [])
    {
        $this->athleteIds = $athleteIds;
    }

    public function collection()
    {
        if (empty($this->athleteIds)) {
            return Athlete::with(['academy', 'coach'])->get();
        }
        return Athlete::with(['academy', 'coach'])->whereIn('id', $this->athleteIds)->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Date of Birth',
            'Gender',
            'Blood Group',
            'Father Name',
            'Bio',
            'Height (cm)',
            'Weight (kg)',
            'Academy',
            'Coach',
            'Success Story',
            'Achievements',
            'Education',
            'Languages',
            'Medical History',
            'Kit Details',
            'Bank Info',
            'State (KYC)',
            'Additional State',
            'Documents Count',
            'Sports',
            'Unique ID',
            'Role',
            'Status',
            'Source',
            'KYC Status',
            'Aadhaar Number',
            'Approved',
            'Approved By',
            'Approved At',
            'Google ID',
            'Imported At',
            'Created At',
            'Updated At'
        ];
    }

    public function map($athlete): array
    {
        // Handle documents - check if it's already an array
        $docs = $athlete->documents;
        if (is_string($docs)) {
            $docs = json_decode($docs, true) ?: [];
        } elseif (!is_array($docs)) {
            $docs = [];
        }
        $docCount = count($docs);
        
        // Handle sports - check if it's already an array
        $sports = $athlete->sports;
        if (is_string($sports)) {
            $sports = json_decode($sports, true) ?: [];
        } elseif (!is_array($sports)) {
            $sports = [];
        }
        $sportsText = count($sports) > 0 ? implode(', ', $sports) : 'None';
        
        // Handle achievements - check if it's already an array
        $achievements = $athlete->achievements;
        if (is_string($achievements)) {
            $achievements = json_decode($achievements, true) ?: [];
        } elseif (!is_array($achievements)) {
            $achievements = [];
        }
        $achievementsText = 'None';
        if (count($achievements) > 0) {
            $achievementsList = [];
            foreach ($achievements as $achievement) {
                if (!empty($achievement['title'])) {
                    $parts = [$achievement['title']];
                    if (!empty($achievement['event'])) $parts[] = $achievement['event'];
                    if (!empty($achievement['position'])) $parts[] = $achievement['position'];
                    if (!empty($achievement['year'])) $parts[] = $achievement['year'];
                    $achievementsList[] = implode(' - ', $parts);
                }
            }
            $achievementsText = !empty($achievementsList) ? implode(' | ', $achievementsList) : 'None';
        }
        
        // Handle education
        $education = $athlete->education ?: [];
        $educationText = 'None';
        if (is_array($education) && count($education) > 0) {
            $educationList = [];
            foreach ($education as $edu) {
                if (!empty($edu['degree'])) {
                    $parts = [$edu['degree']];
                    if (!empty($edu['institution'])) $parts[] = $edu['institution'];
                    if (!empty($edu['year'])) $parts[] = $edu['year'];
                    $educationList[] = implode(' - ', $parts);
                }
            }
            $educationText = !empty($educationList) ? implode(' | ', $educationList) : 'None';
        }
        
        // Handle languages
        $languages = $athlete->languages ?: [];
        $languagesText = 'None';
        if (is_array($languages) && count($languages) > 0) {
            $languageList = [];
            foreach ($languages as $lang) {
                if (!empty($lang['name'])) {
                    $parts = [$lang['name']];
                    if (!empty($lang['proficiency'])) $parts[] = ucfirst($lang['proficiency']);
                    $languageList[] = implode(' - ', $parts);
                }
            }
            $languagesText = !empty($languageList) ? implode(' | ', $languageList) : 'None';
        }
        
        // Handle medical history
        $medicalHistory = $athlete->medical_history ?: [];
        $medicalText = 'None';
        if (is_array($medicalHistory) && count($medicalHistory) > 0) {
            $medicalList = [];
            foreach ($medicalHistory as $medical) {
                if (!empty($medical['condition'])) {
                    $parts = [$medical['condition']];
                    if (!empty($medical['year'])) $parts[] = $medical['year'];
                    $medicalList[] = implode(' - ', $parts);
                }
            }
            $medicalText = !empty($medicalList) ? implode(' | ', $medicalList) : 'None';
        }
        
        // Handle kit details
        $kitDetails = $athlete->kit_details ?: [];
        $kitText = 'None';
        if (is_array($kitDetails) && count($kitDetails) > 0) {
            $kitList = [];
            foreach ($kitDetails as $kit) {
                if (!empty($kit['item'])) {
                    $parts = [$kit['item']];
                    if (!empty($kit['size'])) $parts[] = $kit['size'];
                    if (!empty($kit['brand'])) $parts[] = $kit['brand'];
                    $kitList[] = implode(' - ', $parts);
                }
            }
            $kitText = !empty($kitList) ? implode(' | ', $kitList) : 'None';
        }
        
        // Handle bank info
        $bankInfo = $athlete->bank_info ?: [];
        $bankText = 'None';
        if (is_array($bankInfo) && !empty($bankInfo['account_holder'])) {
            $parts = [];
            if (!empty($bankInfo['account_holder'])) $parts[] = $bankInfo['account_holder'];
            if (!empty($bankInfo['bank_name'])) $parts[] = $bankInfo['bank_name'];
            if (!empty($bankInfo['account_number'])) $parts[] = '****' . substr($bankInfo['account_number'], -4);
            $bankText = !empty($parts) ? implode(' - ', $parts) : 'None';
        }
        
        return [
            $athlete->id,
            $athlete->name,
            $athlete->email,
            $athlete->formatted_phone ?? 'N/A',
            $athlete->dob ? $athlete->dob->format('Y-m-d') : 'N/A',
            $athlete->gender ? ucfirst($athlete->gender) : 'N/A',
            $athlete->blood_group ?? 'N/A',
            $athlete->father_name ?? 'N/A',
            $athlete->bio ?? 'N/A',
            $athlete->height ?? 'N/A',
            $athlete->weight ?? 'N/A',
            $athlete->academy ? $athlete->academy->name : 'N/A',
            $athlete->coach ? $athlete->coach->name : 'N/A',
            $athlete->success_story ?? 'N/A',
            $achievementsText,
            $educationText,
            $languagesText,
            $medicalText,
            $kitText,
            $bankText,
            $athlete->getStateName() ?? 'N/A',
            $athlete->getSelectedStateName() ?? 'N/A',
            $docCount,
            $sportsText,
            $athlete->unique_id ?? 'Not assigned',
            ucfirst(str_replace('_', ' ', $athlete->role)),
            ucfirst($athlete->status ?? 'active'),
            ucfirst($athlete->source ?? 'manual'),
            ucfirst($athlete->aadhaar_status),
            $athlete->aadhaar_number ? substr($athlete->aadhaar_number, 0, 4) . '****' . substr($athlete->aadhaar_number, -4) : 'N/A',
            $athlete->is_approved ? 'Yes' : 'No',
            $athlete->getApproverName(),
            $athlete->approved_at ? $athlete->approved_at->format('Y-m-d H:i:s') : 'N/A',
            $athlete->google_id ? 'Connected' : 'Not Connected',
            $athlete->imported_at ? $athlete->imported_at->format('Y-m-d H:i:s') : 'N/A',
            $athlete->created_at->format('Y-m-d H:i:s'),
            $athlete->updated_at->format('Y-m-d H:i:s')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
