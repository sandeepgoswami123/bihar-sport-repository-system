<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Exports\AthletesExport;
use App\Imports\AthletesImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;

class ExcelController extends Controller
{
    public function export(Request $request)
    {
        try {
            $athleteIds = $request->input('athlete_ids', []);
            $export = new AthletesExport($athleteIds);
            $filename = empty($athleteIds) ? 'all-athletes-' . date('Y-m-d') . '.xlsx' : 'selected-athletes-' . date('Y-m-d') . '.xlsx';
            
            $count = empty($athleteIds) ? Athlete::count() : count($athleteIds);
            \App\Services\ActivityLogService::logImportExport('export', 'athletes', $count, $filename);
            
            return Excel::download($export, $filename);
        } catch (\Exception $e) {
            \App\Services\ActivityLogService::logAction('export_failed', 'athletes', null, 'Athletes export failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $beforeCount = Athlete::count();
            $import = new AthletesImport;
            $filename = $request->file('file')->getClientOriginalName();
            
            Excel::import($import, $request->file('file'));
            $afterCount = Athlete::count();
            $imported = $afterCount - $beforeCount;
            $skipped = $import->getSkippedCount();
            
            \App\Services\ActivityLogService::logImportExport('import', 'athletes', $imported, $filename);
            
            $message = "Import completed! {$imported} athletes imported successfully.";
            if ($skipped > 0) {
                $message .= " {$skipped} athletes skipped (duplicate emails or empty rows).";
            }
            
            return redirect()->back()->with('success', $message);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors = [];
            foreach ($failures as $failure) {
                $errors[] = 'Row ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            $errorMsg = 'Import failed with validation errors: ' . implode(' | ', array_slice($errors, 0, 5));
            \App\Services\ActivityLogService::logAction('import_failed', 'athletes', null, $errorMsg);
            return redirect()->back()->with('error', $errorMsg);
        } catch (\Exception $e) {
            \App\Services\ActivityLogService::logAction('import_failed', 'athletes', null, 'Athletes import failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function template()
    {
        try {
            $data = [
                ['Name', 'Email', 'Password', 'Phone', 'Date of Birth', 'Gender', 'Blood Group', 'Father Name', 'Bio', 'Height (cm)', 'Weight (kg)', 'Academy', 'Coach', 'Success Story', 'Achievements', 'Education', 'Languages', 'Medical History', 'Kit Details', 'Bank Info', 'Role', 'Status', 'KYC Status', 'Approved'],
                ['John Doe', 'john@example.com', 'password123', '+91-9876543210', '1995-01-15', 'male', 'O+', 'Father Name', 'Bio text', '175', '70', 'Academy Name', 'Coach Name', 'Success story text', 'Gold Medal - State Championship - 1st - 2023 | Silver Medal - National Games - 2nd - 2022', '10th - ABC School - 2010 | 12th - XYZ College - 2012', 'Hindi - Native | English - Advanced', 'Asthma - 2015 - Under control', 'Jersey - L - Nike - Blue color', 'John Doe - SBI - ****1234', 'user', 'active', 'pending', 'false']
            ];

            \App\Services\ActivityLogService::logAction('download_template', 'athletes', null, 'Downloaded athletes import template');

            return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
                private $data;
                
                public function __construct($data) {
                    $this->data = $data;
                }
                
                public function array(): array {
                    return $this->data;
                }
            }, 'athletes-import-template.xlsx');
            
        } catch (\Exception $e) {
            \App\Services\ActivityLogService::logAction('template_failed', 'athletes', null, 'Template download failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Template download failed: ' . $e->getMessage());
        }
    }

    public function exportSelected(Request $request)
    {
        $request->validate([
            'athlete_ids' => 'required|array',
            'athlete_ids.*' => 'exists:athletes,id'
        ]);

        try {
            $export = new AthletesExport($request->athlete_ids);
            $filename = 'selected-athletes-' . date('Y-m-d') . '.xlsx';
            
            \App\Services\ActivityLogService::logImportExport('export_selected', 'athletes', count($request->athlete_ids), $filename);
            
            return Excel::download($export, $filename);
        } catch (\Exception $e) {
            \App\Services\ActivityLogService::logAction('export_selected_failed', 'athletes', null, 'Selected athletes export failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
}
