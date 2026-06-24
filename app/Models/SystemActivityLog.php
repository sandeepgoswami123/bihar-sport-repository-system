<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemActivityLog extends Model
{
    protected $fillable = [
        'user_type', 'user_id', 'user_name', 'action', 'target_entity',
        'target_id', 'description', 'ip_address'
    ];

    public function getActionBadgeAttribute()
    {
        return match($this->action) {
            'create' => 'success',
            'update' => 'primary', 
            'delete' => 'danger',
            'login' => 'info',
            'logout' => 'secondary',
            'enabled' => 'success',
            'disabled' => 'warning',
            'approve' => 'success',
            'reject' => 'danger',
            'verify_kyc' => 'success',
            'reject_kyc' => 'danger',
            'reset_kyc' => 'warning',
            default => 'light'
        };
    }
    
    public function getUserTypeDisplayAttribute()
    {
        return match($this->user_type) {
            'state_admin' => 'Federation Admin',
            'super_admin' => 'Super Admin',
            'athlete' => 'Athlete',
            default => ucfirst(str_replace('_', ' ', $this->user_type))
        };
    }
}