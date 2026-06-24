<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class GlobalValidationService
{
    /**
     * Validate all contact fields globally
     */
    public static function validateContacts($data, $excludeTable = null, $excludeId = null)
    {
        $errors = [];

        // Validate email
        if (isset($data['email']) && !empty($data['email'])) {
            if (!ContactUniquenessService::isEmailUnique($data['email'], $excludeTable, $excludeId)) {
                $errors['email'] = 'This email is already registered.';
                Log::warning('Email uniqueness violation', [
                    'email' => $data['email'],
                    'exclude_table' => $excludeTable,
                    'exclude_id' => $excludeId
                ]);
            }
        }

        // Validate mobile/phone
        $mobile = $data['mobile'] ?? $data['phone'] ?? null;
        if (!empty($mobile)) {
            if (!ContactUniquenessService::isPhoneUnique($mobile, $excludeTable, $excludeId)) {
                $field = isset($data['mobile']) ? 'mobile' : 'phone';
                $errors[$field] = 'This mobile number is already registered.';
                Log::warning('Mobile uniqueness violation', [
                    'mobile' => $mobile,
                    'exclude_table' => $excludeTable,
                    'exclude_id' => $excludeId
                ]);
            }
        }

        // Validate Aadhaar
        if (isset($data['aadhaar_number']) && !empty($data['aadhaar_number'])) {
            if (!ContactUniquenessService::isAadhaarUnique($data['aadhaar_number'], $excludeTable, $excludeId)) {
                $errors['aadhaar_number'] = 'This Aadhaar number is already registered with another account.';
                Log::warning('Aadhaar uniqueness violation', [
                    'aadhaar' => 'XXXX-XXXX-' . substr($data['aadhaar_number'], -4),
                    'exclude_table' => $excludeTable,
                    'exclude_id' => $excludeId
                ]);
            }
        }

        return $errors;
    }

    /**
     * Get validation rules for forms
     */
    public static function getValidationRules($userType = 'athletes', $excludeId = null)
    {
        return [
            'email' => [
                'required',
                'email',
                new \App\Rules\UniqueEmail($excludeId, $userType)
            ],
            'phone' => [
                'nullable',
                'string',
                'min:10',
                'max:15',
                new \App\Rules\UniqueMobile($excludeId, $userType)
            ],
            'mobile' => [
                'nullable',
                'string',
                'min:10',
                'max:15',
                new \App\Rules\UniqueMobile($excludeId, $userType)
            ],
            'aadhaar_number' => [
                'nullable',
                'digits:12',
                new \App\Rules\UniqueEncryptedAadhaar($excludeId, $userType)
            ]
        ];
    }

    /**
     * Validate before save operation
     */
    public static function validateBeforeSave($data, $excludeTable = null, $excludeId = null)
    {
        $errors = self::validateContacts($data, $excludeTable, $excludeId);
        
        if (!empty($errors)) {
            throw new \Illuminate\Validation\ValidationException(
                validator($data, []),
                response()->json(['errors' => $errors], 422)
            );
        }

        return true;
    }
}