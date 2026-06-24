<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ContactChangeRequest extends Model
{
    protected $fillable = [
        'user_type', 'user_id', 'field_type', 'old_value', 'new_value',
        'otp', 'otp_expires_at', 'otp_verified', 'status',
        'ip_address', 'user_agent', 'verified_at'
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'otp_verified' => 'boolean'
    ];

    public function isOtpExpired()
    {
        return $this->otp_expires_at->isPast();
    }

    public function isOtpValid($otp)
    {
        return !$this->isOtpExpired() && 
               !$this->otp_verified && 
               $this->otp === $otp &&
               $this->status === 'pending';
    }

    public function markAsVerified()
    {
        $this->update([
            'otp_verified' => true,
            'status' => 'verified',
            'verified_at' => now()
        ]);
    }

    public function markAsExpired()
    {
        $this->update(['status' => 'expired']);
    }
}