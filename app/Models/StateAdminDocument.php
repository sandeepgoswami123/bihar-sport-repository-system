<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StateAdminDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_admin_id',
        'document_type',
        'file_name',
        'file_path',
        'file_size',
        'mime_type'
    ];

    public function stateAdmin()
    {
        return $this->belongsTo(StateAdmin::class);
    }

    public function getDocumentTypeNameAttribute()
    {
        $types = [
            'aadhaar' => 'Aadhaar Card',
            'pan' => 'PAN Card',
            'certificate' => 'Certificate',
            'license' => 'License',
            'other' => 'Other Document'
        ];
        
        return $types[$this->document_type] ?? ucfirst($this->document_type);
    }
    
    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($model) {
            // Delete the actual file when document record is deleted
            if ($model->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($model->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($model->file_path);
            }
        });
    }
}