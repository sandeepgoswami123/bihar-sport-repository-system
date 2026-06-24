<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class StateAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'super_admin_id', 'name', 'email', 'password', 'phone', 'state_id', 'federation_id', 'role_id',
        'unique_id', 'state_logo', 'documents', 'sports', 'status', 'is_suspended', 'permissions', 'email_verified_at', 'sports_mapping'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'documents' => 'array',
        'sports' => 'array',
        'permissions' => 'array',
        'password' => 'hashed',
        'is_suspended' => 'boolean',
        'sports_mapping' => 'array',
    ];

    public function superAdmin()
    {
        return $this->belongsTo(SuperAdmin::class);
    }

    public function athletes()
    {
        return $this->hasMany(Athlete::class);
    }

    public function officers()
    {
        return $this->hasMany(Officer::class, 'federation_admin_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function federation()
    {
        return $this->belongsTo(Federation::class);
    }

    public function getFederationName()
    {
        return $this->federation ? $this->federation->name : 'N/A';
    }

    public function stateAdminDocuments()
    {
        return $this->hasMany(StateAdminDocument::class);
    }

    public function getStateName()
    {
        $states = [
            'andhra-pradesh' => 'Andhra Pradesh',
            'arunachal-pradesh' => 'Arunachal Pradesh',
            'assam' => 'Assam',
            'bihar' => 'Bihar',
            'chhattisgarh' => 'Chhattisgarh',
            'goa' => 'Goa',
            'gujarat' => 'Gujarat',
            'haryana' => 'Haryana',
            'himachal-pradesh' => 'Himachal Pradesh',
            'jharkhand' => 'Jharkhand',
            'karnataka' => 'Karnataka',
            'kerala' => 'Kerala',
            'madhya-pradesh' => 'Madhya Pradesh',
            'maharashtra' => 'Maharashtra',
            'manipur' => 'Manipur',
            'meghalaya' => 'Meghalaya',
            'mizoram' => 'Mizoram',
            'nagaland' => 'Nagaland',
            'odisha' => 'Odisha',
            'punjab' => 'Punjab',
            'rajasthan' => 'Rajasthan',
            'sikkim' => 'Sikkim',
            'tamil-nadu' => 'Tamil Nadu',
            'telangana' => 'Telangana',
            'tripura' => 'Tripura',
            'uttar-pradesh' => 'Uttar Pradesh',
            'uttarakhand' => 'Uttarakhand',
            'west-bengal' => 'West Bengal',
            'delhi' => 'Delhi',
            'jammu-kashmir' => 'Jammu & Kashmir',
            'ladakh' => 'Ladakh',
            'chandigarh' => 'Chandigarh',
            'dadra-nagar-haveli' => 'Dadra & Nagar Haveli',
            'daman-diu' => 'Daman & Diu',
            'lakshadweep' => 'Lakshadweep',
            'puducherry' => 'Puducherry',
            'andaman-nicobar' => 'Andaman & Nicobar Islands'
        ];
        return $states[$this->state_id] ?? $this->state_id;
    }

    public function getStatusBadgeAttribute()
    {
        static $cache = [];
        $key = $this->status ?? 'active';
        
        if (!isset($cache[$key])) {
            $cache[$key] = match($key) {
                'active' => '<span class="badge bg-success">Active</span>',
                'inactive' => '<span class="badge bg-secondary">Inactive</span>',
                default => '<span class="badge bg-warning">Unknown</span>'
            };
        }
        
        return $cache[$key];
    }
    
    public function getSuspensionBadgeAttribute()
    {
        static $suspended = '<span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Suspended</span>';
        static $active = '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Not Suspended</span>';
        
        return $this->is_suspended ? $suspended : $active;
    }
    
    public function getAccountStatusAttribute()
    {
        if ($this->is_suspended) {
            return 'suspended';
        }
        
        return $this->status ?? 'active';
    }
    
    public function getAccountStatusBadgeAttribute()
    {
        $accountStatus = $this->getAccountStatusAttribute();
        
        return match($accountStatus) {
            'active' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>',
            'inactive' => '<span class="badge bg-secondary"><i class="fas fa-pause-circle me-1"></i>Disabled</span>',
            'suspended' => '<span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Suspended</span>',
            default => '<span class="badge bg-warning">Unknown</span>'
        };
    }
    
    public function canLogin()
    {
        return $this->status === 'active';
    }
    
    public function canAccessFeatures()
    {
        return $this->status === 'active' && !$this->is_suspended;
    }

    public function hasPermission($permission)
    {
        // If individual permissions are set, use them exclusively
        if ($this->permissions && !empty($this->permissions)) {
            $customPermissions = is_array($this->permissions) ? $this->permissions : json_decode($this->permissions, true);
            if (is_array($customPermissions) && !empty($customPermissions)) {
                $permissionId = \App\Models\Permission::where('name', $permission)->value('id');
                return $permissionId && in_array($permissionId, $customPermissions);
            }
        }
        
        // Otherwise use role-based permissions
        if ($this->role_id) {
            return \Illuminate\Support\Facades\DB::table('permission_role')
                ->join('permissions', 'permissions.id', '=', 'permission_role.permission_id')
                ->where('permission_role.role_id', $this->role_id)
                ->where('permissions.name', $permission)
                ->exists();
        }
        
        return false;
    }
    
    public function getAllPermissions()
    {
        // If individual permissions are set, return them
        if ($this->permissions && !empty($this->permissions)) {
            $customPermissions = is_array($this->permissions) ? $this->permissions : json_decode($this->permissions, true);
            if (is_array($customPermissions) && !empty($customPermissions)) {
                return \App\Models\Permission::whereIn('id', $customPermissions)->get();
            }
        }
        
        // Otherwise return role permissions
        if ($this->role) {
            return $this->role->permissions;
        }
        
        return collect();
    }
    
    public function getPermissionIds()
    {
        // If individual permissions are set, return them
        if ($this->permissions && !empty($this->permissions)) {
            $customPermissions = is_array($this->permissions) ? $this->permissions : json_decode($this->permissions, true);
            if (is_array($customPermissions) && !empty($customPermissions)) {
                return $customPermissions;
            }
        }
        
        // Otherwise return role permission IDs
        if ($this->role) {
            return $this->role->permissions->pluck('id')->toArray();
        }
        
        return [];
    }

    public function isSuperAdmin(): bool
    {
        return false;
    }
    
    public function isStateAdmin(): bool
    {
        return true;
    }
    
    public function isAdmin(): bool
    {
        return true;
    }
    
    public function isAthlete(): bool
    {
        return false;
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
                $count = static::count() ?? 0;
                $model->unique_id = 'STA' . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
            }
        });
        
        static::deleting(function ($model) {
            // Delete state logo file
            if ($model->state_logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($model->state_logo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($model->state_logo);
            }
            
            // Delete all associated documents
            $documents = $model->stateAdminDocuments;
            foreach ($documents as $document) {
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($document->file_path)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($document->file_path);
                }
                $document->delete();
            }
        });
        
        // Clear any caching when role or permissions are updated
        static::updated(function ($model) {
            if ($model->isDirty('role_id') || $model->isDirty('permissions')) {
                // Clear any cached permissions
                $model->refresh();
                $model->load('role.permissions');
                
                // Clear Laravel's permission cache if using Spatie
                if (function_exists('app') && app()->bound('cache')) {
                    app('cache')->forget('spatie.permission.cache');
                }
            }
        });
    }
}