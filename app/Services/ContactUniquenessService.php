<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactUniquenessService
{
    protected static $tables = ['super_admins', 'state_admins', 'athletes', 'academies', 'officers'];

    public static function isEmailUnique($email, $excludeTable = null, $excludeId = null)
    {
        foreach (self::$tables as $table) {
            $query = DB::table($table)->where('email', $email);
            
            if ($excludeTable === $table && $excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            
            if ($query->exists()) {
                return false;
            }
        }
        
        return true;
    }

    public static function isPhoneUnique($phone, $excludeTable = null, $excludeId = null)
    {
        if (empty($phone)) {
            return true;
        }

        // Check main tables with phone column
        foreach (self::$tables as $table) {
            $query = DB::table($table)->where('phone', $phone);
            
            if ($excludeTable === $table && $excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            
            if ($query->exists()) {
                return false;
            }
        }
        
        // Check academy tables with mobile column
        $academyTables = ['academy_athletes', 'academy_coaches', 'academy_scientists'];
        foreach ($academyTables as $table) {
            $query = DB::table($table)->where('mobile', $phone);
            
            if ($excludeTable === $table && $excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            
            if ($query->exists()) {
                return false;
            }
        }
        
        return true;
    }

    public static function isMobileUnique($mobile, $excludeTable = null, $excludeId = null)
    {
        return self::isPhoneUnique($mobile, $excludeTable, $excludeId);
    }

    public static function isAadhaarUnique($aadhaar, $excludeTable = null, $excludeId = null)
    {
        if (empty($aadhaar)) {
            return true;
        }

        // Normalize Aadhaar number (remove spaces, hyphens)
        $normalizedAadhaar = preg_replace('/[^0-9]/', '', $aadhaar);
        if (strlen($normalizedAadhaar) !== 12) {
            return false; // Invalid Aadhaar format
        }

        // Check athletes table (has encrypted aadhaar_number field)
        $athleteQuery = DB::table('athletes')->whereNotNull('aadhaar_number');
        if ($excludeTable === 'athletes' && $excludeId) {
            $athleteQuery->where('id', '!=', $excludeId);
        }
        $athletes = $athleteQuery->get();
        
        foreach ($athletes as $athlete) {
            try {
                $decryptedAadhaar = \Illuminate\Support\Facades\Crypt::decrypt($athlete->aadhaar_number);
                if ($decryptedAadhaar === $normalizedAadhaar) {
                    return false;
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Aadhaar decryption failed', ['athlete_id' => $athlete->id, 'error' => $e->getMessage()]);
                // If decryption fails, compare as plain text
                if ($athlete->aadhaar_number === $normalizedAadhaar) {
                    return false;
                }
            }
        }

        // Check state_admins table (if aadhaar_number field exists)
        if (\Illuminate\Support\Facades\Schema::hasColumn('state_admins', 'aadhaar_number')) {
            $stateAdminQuery = DB::table('state_admins')->whereNotNull('aadhaar_number');
            if ($excludeTable === 'state_admins' && $excludeId) {
                $stateAdminQuery->where('id', '!=', $excludeId);
            }
            $stateAdmins = $stateAdminQuery->get();
            
            foreach ($stateAdmins as $stateAdmin) {
                try {
                    $decryptedAadhaar = \Illuminate\Support\Facades\Crypt::decrypt($stateAdmin->aadhaar_number);
                    if ($decryptedAadhaar === $normalizedAadhaar) {
                        return false;
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Aadhaar decryption failed for state admin', ['admin_id' => $stateAdmin->id, 'error' => $e->getMessage()]);
                    // If decryption fails, compare as plain text
                    if ($stateAdmin->aadhaar_number === $normalizedAadhaar) {
                        return false;
                    }
                }
            }
        }

        // Check super_admins table (if aadhaar_number field exists)
        if (\Illuminate\Support\Facades\Schema::hasColumn('super_admins', 'aadhaar_number')) {
            $superAdminQuery = DB::table('super_admins')->whereNotNull('aadhaar_number');
            if ($excludeTable === 'super_admins' && $excludeId) {
                $superAdminQuery->where('id', '!=', $excludeId);
            }
            $superAdmins = $superAdminQuery->get();
            
            foreach ($superAdmins as $superAdmin) {
                try {
                    $decryptedAadhaar = \Illuminate\Support\Facades\Crypt::decrypt($superAdmin->aadhaar_number);
                    if ($decryptedAadhaar === $normalizedAadhaar) {
                        return false;
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Aadhaar decryption failed for super admin', ['admin_id' => $superAdmin->id, 'error' => $e->getMessage()]);
                    // If decryption fails, compare as plain text
                    if ($superAdmin->aadhaar_number === $normalizedAadhaar) {
                        return false;
                    }
                }
            }
        }
        
        return true;
    }

    public static function getFieldUsageInfo($field, $value)
    {
        $usage = [];
        
        if ($field === 'email') {
            foreach (self::$tables as $table) {
                $count = DB::table($table)->where('email', $value)->count();
                if ($count > 0) {
                    $usage[$table] = $count;
                }
            }
        } elseif ($field === 'phone') {
            foreach (self::$tables as $table) {
                $count = DB::table($table)->where('phone', $value)->count();
                if ($count > 0) {
                    $usage[$table] = $count;
                }
            }
        } elseif ($field === 'aadhaar' || $field === 'aadhaar_number') {
            $normalizedAadhaar = preg_replace('/[^0-9]/', '', $value);
            
            // Check athletes table
            $athletes = DB::table('athletes')->whereNotNull('aadhaar_number')->get();
            $athleteCount = 0;
            foreach ($athletes as $athlete) {
                try {
                    $decryptedAadhaar = \Illuminate\Support\Facades\Crypt::decrypt($athlete->aadhaar_number);
                    if ($decryptedAadhaar === $normalizedAadhaar) {
                        $athleteCount++;
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Aadhaar decryption failed in usage info', ['athlete_id' => $athlete->id, 'error' => $e->getMessage()]);
                    if ($athlete->aadhaar_number === $normalizedAadhaar) {
                        $athleteCount++;
                    }
                }
            }
            if ($athleteCount > 0) {
                $usage['athletes'] = $athleteCount;
            }
            
            // Check other tables if they have aadhaar_number column
            foreach (['state_admins', 'super_admins'] as $table) {
                if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'aadhaar_number')) {
                    $records = DB::table($table)->whereNotNull('aadhaar_number')->get();
                    $count = 0;
                    foreach ($records as $record) {
                        try {
                            $decryptedAadhaar = \Illuminate\Support\Facades\Crypt::decrypt($record->aadhaar_number);
                            if ($decryptedAadhaar === $normalizedAadhaar) {
                                $count++;
                            }
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::warning('Aadhaar decryption failed in usage info', ['table' => $table, 'record_id' => $record->id, 'error' => $e->getMessage()]);
                            if ($record->aadhaar_number === $normalizedAadhaar) {
                                $count++;
                            }
                        }
                    }
                    if ($count > 0) {
                        $usage[$table] = $count;
                    }
                }
            }
        }
        
        return $usage;
    }

    public static function validateUniqueness($field, $value, $excludeTable = null, $excludeId = null)
    {
        if ($field === 'email') {
            return self::isEmailUnique($value, $excludeTable, $excludeId);
        }
        
        if ($field === 'phone') {
            return self::isPhoneUnique($value, $excludeTable, $excludeId);
        }
        
        if ($field === 'aadhaar' || $field === 'aadhaar_number') {
            return self::isAadhaarUnique($value, $excludeTable, $excludeId);
        }
        
        return false;
    }
}