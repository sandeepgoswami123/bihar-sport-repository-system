<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class ActivityLogService
{
    public static function logSuperAdmin($userId, $userName, $action, $targetType, $targetId, $description, $oldValues = null, $newValues = null, $reason = null)
    {
        // Use existing super admin logging pattern
        try {
            \App\Models\SuperAdminLog::create([
                'user_id' => $userId,
                'action' => $action,
                'target_entity' => $targetType,
                'target_id' => $targetId,
                'description' => $description,
                'reason' => $reason,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            
            // Also log to system activity
            self::logSystem('super_admin', $userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues);
        } catch (\Exception $e) {
            Log::error('Failed to log super admin activity', ['error' => $e->getMessage()]);
        }
    }

    public static function logStateAdmin($userId, $userName, $action, $targetType, $targetId, $description, $oldValues = null, $newValues = null, $reason = null)
    {
        try {
            \App\Models\StateAdminLog::create([
                'user_id' => $userId,
                'action' => $action,
                'target_entity' => $targetType,
                'target_id' => $targetId,
                'description' => $description,
                'reason' => $reason,
                'admin_type' => 'state_admin',
                'admin_id' => $userId,
                'admin_name' => $userName,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            
            // Also log to system activity
            self::logSystem('state_admin', $userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues);
        } catch (\Exception $e) {
            Log::error('Failed to log state admin activity', ['error' => $e->getMessage()]);
        }
    }

    public static function logAthlete($userId, $userName, $action, $targetType, $targetId, $description, $oldValues = null, $newValues = null, $reason = null)
    {
        try {
            \App\Models\AthleteLog::create([
                'user_id' => $userId,
                'action' => $action,
                'target_entity' => $targetType,
                'target_id' => $targetId,
                'description' => $description,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            
            // Also log to system activity
            self::logSystem('athlete', $userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues);
        } catch (\Exception $e) {
            Log::error('Failed to log athlete activity', ['error' => $e->getMessage()]);
        }
    }

    public static function logSystem($userType, $userId, $userName, $action, $targetType, $targetId, $description, $oldValues = null, $newValues = null)
    {
        // Log to SystemActivityLog
        try {
            \App\Models\SystemActivityLog::create([
                'user_type' => $userType,
                'user_id' => $userId,
                'user_name' => $userName,
                'action' => $action,
                'target_entity' => $targetType,
                'target_id' => $targetId,
                'description' => $description,
                'ip_address' => request()->ip()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log system activity', ['error' => $e->getMessage()]);
        }
    }

    public static function logUser($userType, $userId, $userName, $action, $targetType, $targetId, $description, $oldValues = null, $newValues = null, $reason = null)
    {
        if ($userType === 'athlete') {
            self::logAthlete($userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues, $reason);
        } elseif ($userType === 'state_admin') {
            self::logStateAdmin($userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues, $reason);
        } elseif ($userType === 'super_admin') {
            self::logSuperAdmin($userId, $userName, $action, $targetType, $targetId, $description, $oldValues, $newValues, $reason);
        }
    }
    
    // Comprehensive action logging
    public static function logAction($action, $targetType, $targetId, $description, $oldValues = null, $newValues = null, $reason = null)
    {
        $user = \App\Services\AuthService::user();
        if (!$user) return;
        
        $userType = \App\Services\AuthService::isSuperAdmin() ? 'super_admin' : 
                   (\App\Services\AuthService::isStateAdmin() ? 'state_admin' : 'athlete');
        
        self::logUser($userType, $user->id, $user->name, $action, $targetType, $targetId, $description, $oldValues, $newValues, $reason);
    }
    
    // Login/Logout specific logging
    public static function logAuth($userType, $userId, $userName, $action, $details = null)
    {
        $description = ucfirst($action) . ': ' . $userName;
        if ($details) {
            $description .= ' - ' . $details;
        }
        
        self::logUser($userType, $userId, $userName, $action, 'auth', $userId, $description);
    }
    
    // KYC specific logging
    public static function logKYC($action, $athleteId, $athleteName, $details = null)
    {
        $description = "KYC {$action}: {$athleteName}";
        if ($details) {
            $description .= ' - ' . $details;
        }
        
        self::logAction($action, 'kyc', $athleteId, $description);
    }
    
    // Profile update logging
    public static function logProfileUpdate($athleteId, $athleteName, $fields, $action = 'update')
    {
        $fieldsList = is_array($fields) ? implode(', ', $fields) : $fields;
        $description = "Profile {$action}: {$athleteName} - Fields: {$fieldsList}";
        
        self::logAction($action, 'profile', $athleteId, $description);
    }
    
    // Document upload logging
    public static function logDocumentAction($action, $targetType, $targetId, $targetName, $documentType = null)
    {
        $description = "Document {$action}: {$targetName}";
        if ($documentType) {
            $description .= " - Type: {$documentType}";
        }
        
        self::logAction($action, $targetType, $targetId, $description);
    }
    
    // Email action logging
    public static function logEmail($action, $targetType, $targetId, $targetName, $emailType = null)
    {
        $description = "Email {$action}: {$targetName}";
        if ($emailType) {
            $description .= " - Type: {$emailType}";
        }
        
        self::logAction($action, $targetType, $targetId, $description);
    }
    
    // Bulk action logging
    public static function logBulkAction($action, $targetType, $count, $details = null)
    {
        $description = "Bulk {$action}: {$count} {$targetType}(s)";
        if ($details) {
            $description .= ' - ' . $details;
        }
        
        self::logAction($action, $targetType, null, $description);
    }
    
    // Import/Export logging
    public static function logImportExport($action, $type, $count = null, $filename = null)
    {
        $description = ucfirst($action) . " {$type}";
        if ($count) {
            $description .= " - {$count} records";
        }
        if ($filename) {
            $description .= " - File: {$filename}";
        }
        
        self::logAction($action, $type, null, $description);
    }
}