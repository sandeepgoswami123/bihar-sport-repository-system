<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RejectedAthlete extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'aadhaar_number', 'aadhaar_data', 'state_id', 
        'source', 'documents', 'rejected_at', 'rejected_by', 'rejection_reason', 'original_created_at'
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    protected function casts(): array
    {
        return [
            'aadhaar_data' => 'array',
            'documents' => 'array',
            'rejected_at' => 'datetime',
            'original_created_at' => 'datetime',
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

    public function getStateName(): string
    {
        // Prioritize Aadhaar state over selected state
        if ($this->aadhaar_data && isset($this->aadhaar_data['split_address']['state'])) {
            return $this->aadhaar_data['split_address']['state'];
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
        
        return $states[$this->state_id] ?? 'Unknown';
    }
    
    public function getSelectedStateName(): ?string
    {
        return $this->state ? $this->state->name : null;
    }
    
    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($model) {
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