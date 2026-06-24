<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Encrypt existing Aadhaar numbers in athletes table
        $athletes = DB::table('athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($athletes as $athlete) {
            if (!empty($athlete->aadhaar_number)) {
                // Check if already encrypted (encrypted strings are typically longer)
                if (strlen($athlete->aadhaar_number) <= 12) {
                    $encryptedAadhaar = Crypt::encrypt($athlete->aadhaar_number);
                    DB::table('athletes')
                        ->where('id', $athlete->id)
                        ->update(['aadhaar_number' => $encryptedAadhaar]);
                }
            }
        }
        
        // Encrypt existing Aadhaar numbers in rejected_athletes table
        $rejectedAthletes = DB::table('rejected_athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($rejectedAthletes as $rejectedAthlete) {
            if (!empty($rejectedAthlete->aadhaar_number)) {
                // Check if already encrypted (encrypted strings are typically longer)
                if (strlen($rejectedAthlete->aadhaar_number) <= 12) {
                    $encryptedAadhaar = Crypt::encrypt($rejectedAthlete->aadhaar_number);
                    DB::table('rejected_athletes')
                        ->where('id', $rejectedAthlete->id)
                        ->update(['aadhaar_number' => $encryptedAadhaar]);
                }
            }
        }
        
        // Encrypt existing Aadhaar numbers in aadhaar_otps table if it exists
        if (Schema::hasTable('aadhaar_otps')) {
            $aadhaarOtps = DB::table('aadhaar_otps')->whereNotNull('aadhaar_number')->get();
            
            foreach ($aadhaarOtps as $aadhaarOtp) {
                if (!empty($aadhaarOtp->aadhaar_number)) {
                    // Check if already encrypted (encrypted strings are typically longer)
                    if (strlen($aadhaarOtp->aadhaar_number) <= 12) {
                        $encryptedAadhaar = Crypt::encrypt($aadhaarOtp->aadhaar_number);
                        DB::table('aadhaar_otps')
                            ->where('id', $aadhaarOtp->id)
                            ->update(['aadhaar_number' => $encryptedAadhaar]);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Decrypt Aadhaar numbers back to plain text (for rollback)
        $athletes = DB::table('athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($athletes as $athlete) {
            if (!empty($athlete->aadhaar_number)) {
                try {
                    // Try to decrypt - if it fails, it's already plain text
                    $decryptedAadhaar = Crypt::decrypt($athlete->aadhaar_number);
                    if (strlen($decryptedAadhaar) == 12 && is_numeric($decryptedAadhaar)) {
                        DB::table('athletes')
                            ->where('id', $athlete->id)
                            ->update(['aadhaar_number' => $decryptedAadhaar]);
                    }
                } catch (\Exception $e) {
                    // Already plain text, skip
                }
            }
        }
        
        $rejectedAthletes = DB::table('rejected_athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($rejectedAthletes as $rejectedAthlete) {
            if (!empty($rejectedAthlete->aadhaar_number)) {
                try {
                    $decryptedAadhaar = Crypt::decrypt($rejectedAthlete->aadhaar_number);
                    if (strlen($decryptedAadhaar) == 12 && is_numeric($decryptedAadhaar)) {
                        DB::table('rejected_athletes')
                            ->where('id', $rejectedAthlete->id)
                            ->update(['aadhaar_number' => $decryptedAadhaar]);
                    }
                } catch (\Exception $e) {
                    // Already plain text, skip
                }
            }
        }
        
        if (Schema::hasTable('aadhaar_otps')) {
            $aadhaarOtps = DB::table('aadhaar_otps')->whereNotNull('aadhaar_number')->get();
            
            foreach ($aadhaarOtps as $aadhaarOtp) {
                if (!empty($aadhaarOtp->aadhaar_number)) {
                    try {
                        $decryptedAadhaar = Crypt::decrypt($aadhaarOtp->aadhaar_number);
                        if (strlen($decryptedAadhaar) == 12 && is_numeric($decryptedAadhaar)) {
                            DB::table('aadhaar_otps')
                                ->where('id', $aadhaarOtp->id)
                                ->update(['aadhaar_number' => $decryptedAadhaar]);
                        }
                    } catch (\Exception $e) {
                        // Already plain text, skip
                    }
                }
            }
        }
    }
};
