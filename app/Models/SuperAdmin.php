<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'unique_id', 'status', 'permissions', 'role_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions' => 'array',
        'password' => 'hashed',
    ];

    public function stateAdmins()
    {
        return $this->hasMany(StateAdmin::class);
    }

    public function athletes()
    {
        return $this->hasManyThrough(Athlete::class, StateAdmin::class);
    }
    
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isSuperAdmin(): bool
    {
        return true;
    }
    
    public function isStateAdmin(): bool
    {
        return false;
    }
    
    public function isAdmin(): bool
    {
        return true;
    }
    
    public function isAthlete(): bool
    {
        return false;
    }

    public function hasPermission($permission): bool
    {
        return true; // Super Admin has all permissions
    }
    
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status ?? 'active') {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            'suspended' => '<span class="badge bg-danger">Suspended</span>',
            default => '<span class="badge bg-warning">Unknown</span>'
        };
    }
    
    // Format phone number for display (remove duplicate country codes)
    public function getFormattedPhoneAttribute()
    {
        if (!$this->attributes['phone']) {
            return null;
        }
        
        $phone = $this->attributes['phone'];
        
        // If phone already starts with +91, return as is
        if (preg_match('/^\+91\d{10}$/', $phone)) {
            return $phone;
        }
        
        // If phone has duplicate +91, remove the extra one
        if (preg_match('/^\+91\+91/', $phone)) {
            $phone = preg_replace('/^\+91\+91/', '+91', $phone);
        }
        
        // If phone starts with +91 but has more than 10 digits after, truncate
        if (preg_match('/^\+91(\d{10})\d+$/', $phone, $matches)) {
            $phone = '+91' . $matches[1];
        }
        
        // If phone is just 10 digits, add +91
        if (preg_match('/^\d{10}$/', $phone)) {
            $phone = '+91' . $phone;
        }
        
        // If phone starts with 91 (without +), add +
        if (preg_match('/^91\d{10}$/', $phone)) {
            $phone = '+' . $phone;
        }
        
        return $phone;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->unique_id) {
                $model->unique_id = 'SA' . str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}