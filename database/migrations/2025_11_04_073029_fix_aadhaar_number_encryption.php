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
        // Fix double-encrypted or serialized Aadhaar numbers in athletes table
        $athletes = DB::table('athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($athletes as $athlete) {
            if (!empty($athlete->aadhaar_number)) {
                try {
                    $decrypted = Crypt::decrypt($athlete->aadhaar_number);
                    
                    // Check if it's a serialized string
                    if (is_string($decrypted) && strpos($decrypted, 's:12:') === 0) {
                        $unserialized = unserialize($decrypted);
                        if (is_string($unserialized) && strlen($unserialized) == 12 && is_numeric($unserialized)) {
                            // Re-encrypt the clean Aadhaar number
                            $cleanEncrypted = Crypt::encrypt($unserialized);
                            DB::table('athletes')
                                ->where('id', $athlete->id)
                                ->update(['aadhaar_number' => $cleanEncrypted]);
                        }
                    }
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }
        }
        
        // Fix rejected_athletes table
        $rejectedAthletes = DB::table('rejected_athletes')->whereNotNull('aadhaar_number')->get();
        
        foreach ($rejectedAthletes as $rejectedAthlete) {
            if (!empty($rejectedAthlete->aadhaar_number)) {
                try {
                    $decrypted = Crypt::decrypt($rejectedAthlete->aadhaar_number);
                    
                    // Check if it's a serialized string
                    if (is_string($decrypted) && strpos($decrypted, 's:12:') === 0) {
                        $unserialized = unserialize($decrypted);
                        if (is_string($unserialized) && strlen($unserialized) == 12 && is_numeric($unserialized)) {
                            // Re-encrypt the clean Aadhaar number
                            $cleanEncrypted = Crypt::encrypt($unserialized);
                            DB::table('rejected_athletes')
                                ->where('id', $rejectedAthlete->id)
                                ->update(['aadhaar_number' => $cleanEncrypted]);
                        }
                    }
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }
        }
        
        // Fix aadhaar_otps table if it exists
        if (Schema::hasTable('aadhaar_otps')) {
            $aadhaarOtps = DB::table('aadhaar_otps')->whereNotNull('aadhaar_number')->get();
            
            foreach ($aadhaarOtps as $aadhaarOtp) {
                if (!empty($aadhaarOtp->aadhaar_number)) {
                    try {
                        $decrypted = Crypt::decrypt($aadhaarOtp->aadhaar_number);
                        
                        // Check if it's a serialized string
                        if (is_string($decrypted) && strpos($decrypted, 's:12:') === 0) {
                            $unserialized = unserialize($decrypted);
                            if (is_string($unserialized) && strlen($unserialized) == 12 && is_numeric($unserialized)) {
                                // Re-encrypt the clean Aadhaar number
                                $cleanEncrypted = Crypt::encrypt($unserialized);
                                DB::table('aadhaar_otps')
                                    ->where('id', $aadhaarOtp->id)
                                    ->update(['aadhaar_number' => $cleanEncrypted]);
                            }
                        }
                    } catch (\Exception $e) {
                        // Skip if decryption fails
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
        // No rollback needed for this fix
    }
};
