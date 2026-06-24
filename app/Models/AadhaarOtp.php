<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AadhaarOtp extends Model
{
    protected $fillable = [
        'ref_id', 'aadhaar_number', 'mobile_number', 'otp', 'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
    
    // Custom accessor for encrypted Aadhaar number
    public function getAadhaarNumberAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        
        try {
            return \Illuminate\Support\Facades\Crypt::decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return the value as-is (might be plain text)
            return $value;
        }
    }
    
    // Custom mutator for encrypted Aadhaar number
    public function setAadhaarNumberAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['aadhaar_number'] = null;
            return;
        }
        
        // Only encrypt if it's not already encrypted
        if (strlen($value) <= 12 && is_numeric($value)) {
            $this->attributes['aadhaar_number'] = \Illuminate\Support\Facades\Crypt::encrypt($value);
        } else {
            $this->attributes['aadhaar_number'] = $value;
        }
    }
}