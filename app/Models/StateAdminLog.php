<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateAdminLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'target_entity', 'target_id', 'description', 'reason',
        'old_values', 'new_values', 'entity_type', 'entity_id', 'entity_name',
        'admin_type', 'admin_id', 'admin_name', 'status', 'details',
        'ip_address', 'user_agent'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(StateAdmin::class, 'user_id');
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
            'suspend' => 'danger',
            'unsuspend' => 'success',
            default => 'light'
        };
    }
}