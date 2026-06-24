<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Officer extends Authenticatable
{
    protected $fillable = [
        'federation_admin_id',
        'name',
        'phone',
        'sports',
        'photo',
        'email',
        'designation',
        'password',
        'status'
    ];

    protected $hidden = [
        'password',
    ];

    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function federationAdmin()
    {
        return $this->belongsTo(StateAdmin::class, 'federation_admin_id');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            'suspended' => '<span class="badge bg-danger">Suspended</span>',
            default => '<span class="badge bg-light text-dark">Unknown</span>'
        };
    }
}
