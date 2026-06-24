<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AthleteLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'target_entity', 'target_id', 'description', 'reason',
        'old_values', 'new_values', 'ip_address', 'user_agent'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(Athlete::class, 'user_id');
    }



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
            'suspend' => 'warning',
            'unsuspend' => 'success',
            'complete_profile' => 'info',
            'update_profile' => 'primary',
            'verify_kyc' => 'success',
            'reject_kyc' => 'danger',
            'go_back_step' => 'info',
            'send_first_reminder' => 'warning',
            'auto_reject' => 'danger',

            'contact_change_request' => 'warning',
            'contact_changed' => 'success',
            'profile_update_request' => 'info',
            'save_state_documents' => 'primary',
            'submit_for_approval' => 'info',
            default => 'light'
        };
    }
}