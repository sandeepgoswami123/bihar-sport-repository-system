<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @method bool isSuperAdmin()
 * @method bool isStateAdmin()
 * @method bool isAdmin()
 * @method bool isAthlete()
 */
class Athlete extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = 'athletes';

    protected $fillable = [
        'name', 'email', 'email_verified_at', 'password', 'password_changed_at', 'google_id', 'aadhaar_ref', 
        'aadhaar_status', 'aadhaar_data', 'aadhaar_photo', 'submitted_for_approval_at', 'first_reminder_sent_at', 'second_reminder_sent_at', 'is_approved', 'approved_by', 'approved_at', 'is_rejected', 'rejected_at', 'role', 'user_role', 'status', 'is_suspended', 'source', 'imported_at',
        'unique_id', 'aadhaar_number', 'photo', 'dob', 'father_name', 'address',
        'state_id', 'state_admin_id', 'documents', 'gender', 'blood_group', 'bio', 'phone', 'phone_verified_at', 'final_submission_status',
        // New extended profile fields
        'height', 'weight', 'education', 'medical_history', 'kit_details', 'bank_info', 'languages', 'success_story', 'achievements', 'academy_id', 'coach_id'
    ];



    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed_at' => 'datetime',
            'submitted_for_approval_at' => 'datetime',
            'first_reminder_sent_at' => 'datetime',
            'second_reminder_sent_at' => 'datetime',
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
            'is_rejected' => 'boolean',
            'rejected_at' => 'datetime',
            'is_suspended' => 'boolean',
            'profile' => 'array',
            'address' => 'array',
            'aadhaar_data' => 'array',
            'documents' => 'array',
            'dob' => 'date',
            'imported_at' => 'datetime',
            // New extended profile fields
            'education' => 'array',
            'medical_history' => 'array',
            'kit_details' => 'array',
            'bank_info' => 'array',
            'languages' => 'array',
            'achievements' => 'array',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }
    
    public function academy()
    {
        return $this->belongsTo(Academy::class);
    }

    public function coach()
    {
        return $this->belongsTo(Athlete::class, 'coach_id');
    }

    public function athletes()
    {
        return $this->hasMany(Athlete::class, 'coach_id');
    }

    public function stateAdmin()
    {
        return $this->belongsTo(StateAdmin::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }



    // Removed approver relationship - using getApproverName() method instead

    public function isSuperAdmin(): bool
    {
        return false;
    }
    
    public function isStateAdmin(): bool
    {
        return false;
    }
    
    public function isAdmin(): bool
    {
        return false;
    }
    
    public function isAthlete(): bool
    {
        return true;
    }



    public function getStatusBadgeAttribute(): string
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
    
    public function getSuspensionBadgeAttribute(): string
    {
        static $suspended = '<span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Suspended</span>';
        static $active = '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Not Suspended</span>';
        
        return $this->is_suspended ? $suspended : $active;
    }
    
    public function getAccountStatusAttribute(): string
    {
        // Combined status for overall account health
        if ($this->is_suspended) {
            return 'suspended';
        }
        
        return $this->status ?? 'active';
    }
    
    public function getAccountStatusBadgeAttribute(): string
    {
        $accountStatus = $this->getAccountStatusAttribute();
        
        return match($accountStatus) {
            'active' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>',
            'inactive' => '<span class="badge bg-secondary"><i class="fas fa-pause-circle me-1"></i>Disabled</span>',
            'suspended' => '<span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Suspended</span>',
            default => '<span class="badge bg-warning">Unknown</span>'
        };
    }
    
    public function canLogin(): bool
    {
        // Athlete can login only if account is active and not suspended
        return $this->status === 'active' && !$this->is_suspended;
    }
    
    public function canAccessFeatures(): bool
    {
        // Suspended athletes can login but with limited access
        return $this->status === 'active';
    }

    public function getSourceBadgeAttribute(): string
    {
        static $cache = [];
        $key = $this->source ?? 'manual';
        
        if (!isset($cache[$key])) {
            $cache[$key] = match($key) {
                'manual' => '<span class="badge bg-primary"><i class="fas fa-user"></i> Manual</span>',
                'google' => '<span class="badge bg-info"><i class="fab fa-google"></i> Google</span>',
                'excel' => '<span class="badge bg-success"><i class="fas fa-file-excel"></i> Excel</span>',
                default => '<span class="badge bg-secondary">Unknown</span>'
            };
        }
        
        return $cache[$key];
    }
    
    public function getUserRoleBadgeAttribute(): string
    {
        static $cache = [];
        $key = $this->user_role ?? 'athlete';
        
        if (!isset($cache[$key])) {
            $cache[$key] = match($key) {
                'athlete' => '<span class="badge bg-primary"><i class="fas fa-running"></i> Athlete</span>',
                'coach' => '<span class="badge bg-success"><i class="fas fa-chalkboard-teacher"></i> Coach</span>',
                'scientist' => '<span class="badge bg-info"><i class="fas fa-flask"></i> Scientist</span>',
                'manager' => '<span class="badge bg-warning"><i class="fas fa-user-tie"></i> Manager</span>',
                default => '<span class="badge bg-secondary">Unknown</span>'
            };
        }
        
        return $cache[$key];
    }

    public function getStateName(): string
    {
        if ($this->stateAdmin) {
            return $this->stateAdmin->getStateName();
        }
        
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
        
        // Priority 1: Aadhaar state (original source)
        if ($this->aadhaar_data && isset($this->aadhaar_data['split_address']['state'])) {
            return $this->aadhaar_data['split_address']['state'];
        }
        
        // Priority 2: Selected state_id (additional/supporting)
        return $states[$this->state_id] ?? 'Not Available';
    }
    
    public function getSelectedStateName(): string
    {
        return $this->state ? $this->state->name : 'Not Selected';
    }

    public function getApproverDisplayName(): string
    {
        return $this->getApproverName();
    }
    
    public function getApproverName(): string
    {
        return $this->approved_by ? 'Admin' : 'Unknown';
    }
    
    public function getApproverType(): string
    {
        return $this->approved_by ? 'Admin' : 'Unknown';
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_athlete');
    }

    public function hasRole($role): bool
    {
        return false; // Athletes don't have roles
    }

    public function hasPermission($permission): bool
    {
        return false;
    }

    public function getAllPermissions()
    {
        return collect(); // Athletes don't have permissions
    }

    public function getUserRoles()
    {
        return collect(); // Athletes don't have roles
    }
    
    public function assignRole($role)
    {
        return $this; // Athletes don't have roles
    }
    
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo && file_exists(storage_path('app/public/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        return null;
    }
    
    public function hasPhoto(): bool
    {
        return !empty($this->photo) && file_exists(storage_path('app/public/' . $this->photo));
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

    // Auto-populate from Aadhaar data if fields are empty
    public function getDobAttribute($value)
    {
        if ($value) {
            return $this->asDate($value);
        }
        
        // Try to get from Aadhaar data if empty
        if ($this->aadhaar_data && isset($this->aadhaar_data['dob'])) {
            return \Carbon\Carbon::parse($this->aadhaar_data['dob']);
        }
        
        return null;
    }
    
    public function getGenderAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Try to get from Aadhaar data if empty
        if ($this->aadhaar_data && isset($this->aadhaar_data['gender'])) {
            return $this->aadhaar_data['gender'];
        }
        
        return null;
    }
    
    public function getGenderDisplayAttribute()
    {
        $gender = $this->gender;
        
        if (!$gender) {
            return 'Not provided';
        }
        
        // Convert short forms to full forms
        return match(strtolower($gender)) {
            'm', 'male' => 'Male',
            'f', 'female' => 'Female',
            'o', 'other' => 'Other',
            default => ucfirst($gender)
        };
    }
    
    public function getFatherNameAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Try to get from Aadhaar data care_of if empty
        if ($this->aadhaar_data && isset($this->aadhaar_data['care_of'])) {
            return $this->aadhaar_data['care_of'];
        }
        
        return null;
    }
    
    public function getNameAttribute($value)
    {
        // If name is already set, return it
        if ($value) {
            return $value;
        }
        
        // Try to get from Aadhaar data if name is empty
        if ($this->aadhaar_data && isset($this->aadhaar_data['name'])) {
            return $this->aadhaar_data['name'];
        }
        
        return $value;
    }
    
    public function getFullNameAttribute()
    {
        // Always prefer Aadhaar name if available (most accurate)
        if ($this->aadhaar_data && isset($this->aadhaar_data['name'])) {
            return $this->aadhaar_data['name'];
        }
        
        // Fallback to stored name
        return $this->attributes['name'] ?? '';
    }
    
    // Format phone number for display (handle different country codes)
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) {
            return null;
        }
        
        $phone = $this->phone;
        
        // If phone already has a valid international format, return as is
        if (preg_match('/^\+\d{1,4}\d{7,15}$/', $phone)) {
            return $phone;
        }
        
        // Remove any duplicate country codes
        $phone = preg_replace('/^(\+\d{1,4})\1/', '$1', $phone);
        
        // If phone is just digits, assume it's Indian and add +91
        if (preg_match('/^\d{10}$/', $phone)) {
            $phone = '+91' . $phone;
        }
        
        // If phone starts with 91 (without +), add +
        if (preg_match('/^91\d{10}$/', $phone)) {
            $phone = '+' . $phone;
        }
        
        // Ensure total length doesn't exceed 15 characters
        if (strlen($phone) > 15) {
            $phone = substr($phone, 0, 15);
        }
        
        return $phone;
    }

    // Custom accessor to handle double-encoded documents JSON
    public function getDocumentsAttribute($value)
    {
        if (empty($value)) {
            return [];
        }
        
        // If it's already an array, return it
        if (is_array($value)) {
            return $value;
        }
        
        // If it's a string, try to decode it
        if (is_string($value)) {
            // First decode attempt
            $decoded = json_decode($value, true);
            
            // If first decode results in a string (double encoded), decode again
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            
            // Return array or empty array if decode failed
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }
    
    // Custom mutator to handle documents storage
    public function setDocumentsAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['documents'] = null;
            return;
        }
        
        // If it's already a JSON string, store as is
        if (is_string($value)) {
            $this->attributes['documents'] = $value;
            return;
        }
        
        // If it's an array, encode to JSON
        if (is_array($value)) {
            $this->attributes['documents'] = json_encode($value);
            return;
        }
        
        $this->attributes['documents'] = null;
    }

    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($model) {
            // Delete photo file
            if ($model->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($model->photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($model->photo);
            }
            
            // Delete document files
            if ($model->documents) {
                $documents = is_array($model->documents) ? $model->documents : json_decode($model->documents, true);
                if (is_array($documents)) {
                    foreach ($documents as $document) {
                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($document)) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($document);
                        }
                    }
                }
            }
        });
    }
}