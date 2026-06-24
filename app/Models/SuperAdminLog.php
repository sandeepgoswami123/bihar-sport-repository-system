<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuperAdminLog extends Model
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
        return $this->belongsTo(SuperAdmin::class, 'user_id');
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
            default => 'light'
        };
    }
}