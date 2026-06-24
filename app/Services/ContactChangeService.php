<?php

namespace App\Services;

use App\Models\ContactChangeRequest;
use App\Services\OtpService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ContactChangeService
{
    public static function initiateChange($user, $userType, $fieldType, $newValue, $request)
    {
        // Block Super Admins from changing contacts
        if ($userType === 'super_admin') {
            throw new \Exception('Super Admin contacts cannot be changed.');
        }
        
        // Validate uniqueness
        $tableName = self::getTableName($userType);
        if (!ContactUniquenessService::validateUniqueness($fieldType, $newValue, $tableName, $user->id)) {
            throw new \Exception("This {$fieldType} is already being used by another account. Please use a different {$fieldType}.");
        }

        // Cancel any existing pending requests
        ContactChangeRequest::where([
            ['user_type', '=', $userType],
            ['user_id', '=', $user->id],
            ['field_type', '=', $fieldType],
            ['status', '=', 'pending']
        ])->update(['status' => 'cancelled']);

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Create change request
        $changeRequest = ContactChangeRequest::create([
            'user_type' => $userType,
            'user_id' => $user->id,
            'field_type' => $fieldType,
            'old_value' => $user->{$fieldType},
            'new_value' => $newValue,
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Send OTP to new contact
        try {
            self::sendOtp($fieldType, $newValue, $otp, $user);
        } catch (\Exception $e) {
            // Clean up the change request if OTP sending fails
            $changeRequest->delete();
            throw new \Exception("Failed to send OTP to new {$fieldType}. Please try again.");
        }

        // Enhanced audit logging
        $logDetails = [
            'action' => 'contact_change_request',
            'field_type' => $fieldType,
            'old_value' => $user->{$fieldType},
            'new_value' => $newValue,
            'user_id' => $user->id,
            'user_type' => $userType,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toDateTimeString(),
            'initiated_by' => $user->name
        ];
        
        $logMessage = "Contact Change Request: {$fieldType} change from '{$user->{$fieldType}}' to '{$newValue}' | IP: {$request->ip()} | User: {$user->name} (ID: {$user->id})";
        
        if ($userType === 'athlete') {
            \App\Services\ActivityLogService::logAthlete(
                $user->id,
                $user->name,
                'contact_change_request',
                'athlete',
                $user->id,
                $logMessage
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $user->id,
                $user->name,
                'contact_change_request',
                'state_admin',
                $user->id,
                $logMessage
            );
        }
        
        // Log to system activity log
        Log::info('Contact Change Request', $logDetails);

        return $changeRequest;
    }

    public static function verifyAndApply($user, $userType, $fieldType, $otp, $request)
    {
        // Block Super Admins from changing contacts
        if ($userType === 'super_admin') {
            throw new \Exception('Super Admin contacts cannot be changed.');
        }
        
        $changeRequest = ContactChangeRequest::where([
            ['user_type', '=', $userType],
            ['user_id', '=', $user->id],
            ['field_type', '=', $fieldType],
            ['status', '=', 'pending']
        ])->orderBy('created_at', 'desc')->first();

        if (!$changeRequest || !$changeRequest->isOtpValid($otp)) {
            throw new \Exception('The OTP you entered is invalid or has expired. Please request a new OTP and try again.');
        }

        // Update user record
        $oldValue = $user->{$fieldType};
        $user->update([$fieldType => $changeRequest->new_value]);

        // Mark request as verified
        $changeRequest->markAsVerified();

        // Enhanced audit logging for successful change
        $changeLogDetails = [
            'action' => 'contact_changed',
            'field_type' => $fieldType,
            'old_value' => $oldValue,
            'new_value' => $changeRequest->new_value,
            'user_id' => $user->id,
            'user_type' => $userType,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toDateTimeString(),
            'verified_by' => $user->name,
            'otp_verified_at' => now()->toDateTimeString()
        ];
        
        $changeLogMessage = "Contact Changed Successfully: {$fieldType} updated from '{$oldValue}' to '{$changeRequest->new_value}' | IP: {$request->ip()} | User: {$user->name} (ID: {$user->id}) | Verified at: " . now()->toDateTimeString();
        
        if ($userType === 'athlete') {
            \App\Services\ActivityLogService::logAthlete(
                $user->id,
                $user->name,
                'contact_changed',
                'athlete',
                $user->id,
                $changeLogMessage
            );
        } else {
            \App\Services\ActivityLogService::logStateAdmin(
                $user->id,
                $user->name,
                'contact_changed',
                'state_admin',
                $user->id,
                $changeLogMessage
            );
        }
        
        // Log to system activity log
        Log::info('Contact Changed Successfully', $changeLogDetails);

        // Notify old contact if different
        if ($oldValue && $oldValue !== $changeRequest->new_value) {
            self::notifyOldContact($fieldType, $oldValue, $user, $changeRequest->new_value);
        }

        return $changeRequest;
    }

    protected static function sendOtp($fieldType, $contact, $otp, $user)
    {
        try {
            if ($fieldType === 'email') {
                Mail::send('emails.contact-change-otp', [
                    'otp' => $otp,
                    'type' => 'email'
                ], function($message) use ($contact) {
                    $message->to($contact)
                           ->subject('BSR - Email Change Verification OTP')
                           ->from(config('mail.from.address'), 'BSR Federation');
                });
            } else {
                // For phone OTP, we need to use the mobile OTP method directly
                self::sendMobileOtpDirect($contact, $otp);
            }
        } catch (\Exception $e) {
            Log::error("Failed to send {$fieldType} OTP", [
                'contact' => $contact,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected static function notifyOldContact($fieldType, $oldContact, $user, $newContact)
    {
        try {
            if ($fieldType === 'email') {
                Mail::send('emails.contact-change-notification', [
                    'type' => 'email',
                    'newValue' => $newContact
                ], function($message) use ($oldContact) {
                    $message->to($oldContact)
                           ->subject('BSR - Email Address Changed')
                           ->from(config('mail.from.address'), 'BSR Federation');
                });
            } elseif ($fieldType === 'phone') {
                // Send SMS notification to old phone number
                $smsMessage = "BSR Alert: Your phone number has been changed to {$newContact}. If you did not request this change, contact BSR support immediately.";
                OtpService::sendSms($oldContact, $smsMessage);
            }
        } catch (\Exception $e) {
            Log::error("Failed to notify old {$fieldType}", [
                'action' => 'old_contact_notification_failed',
                'field_type' => $fieldType,
                'old_contact' => $oldContact,
                'new_contact' => $newContact,
                'user_id' => $user->id,
                'user_type' => get_class($user),
                'timestamp' => now()->toDateTimeString(),
                'error' => $e->getMessage()
            ]);
        }
    }

    protected static function sendMobileOtpDirect($mobile, $otp)
    {
        $authKey = config('services.msg91.auth_key');
        $sender = config('services.msg91.sender');
        
        if (!$authKey || !$sender) {
            throw new \Exception('Unable to send SMS at the moment. Please try again in a few minutes.');
        }
        
        // Format mobile number
        $formattedMobile = $mobile;
        if (!str_starts_with($mobile, '+')) {
            $formattedMobile = '91' . $mobile;
        } else {
            $formattedMobile = ltrim($mobile, '+');
        }
        
        $response = \Illuminate\Support\Facades\Http::timeout(30)->post('https://control.msg91.com/api/v5/otp', [
            'mobile' => $formattedMobile,
            'authkey' => $authKey,
            'otp' => $otp,
            'sender' => $sender
        ]);
        
        if (!$response->successful()) {
            throw new \Exception('Unable to send OTP to your phone number. Please check your number and try again.');
        }
    }

    protected static function getTableName($userType)
    {
        switch ($userType) {
            case 'athlete':
                return 'athletes';
            case 'state_admin':
                return 'state_admins';
            case 'super_admin':
                return 'super_admins';
            default:
                throw new \Exception('Invalid user type');
        }
    }
}