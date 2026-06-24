<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AthleteProfileUpdate extends Model
{
    protected $fillable = [
        'athlete_id', 'pending_changes', 'approved_fields', 'rejected_fields', 'status', 'approved_by', 'approved_by_type', 'approved_at', 'rejection_reason'
    ];

    protected $casts = [
        'pending_changes' => 'array',
        'approved_fields' => 'array',
        'rejected_fields' => 'array',
        'approved_at' => 'datetime'
    ];

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }

    public function approver()
    {
        // This can be either a SuperAdmin or StateAdmin
        return $this->morphTo('approved', 'approved_by_type', 'approved_by');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'approved' => '<span class="badge bg-success">Approved</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'partial' => '<span class="badge bg-info">Partially Approved</span>',
            default => '<span class="badge bg-secondary">Unknown</span>'
        };
    }
    
    public function getPendingFields()
    {
        $pendingChanges = $this->pending_changes ?: [];
        $approvedFields = $this->approved_fields ?: [];
        $rejectedFields = $this->rejected_fields ?: [];
        
        $pendingFieldNames = [];
        
        foreach ($pendingChanges as $field => $change) {
            // Field is pending if it's not in approved_fields and not in rejected_fields
            if (!isset($approvedFields[$field]) && !isset($rejectedFields[$field])) {
                $pendingFieldNames[] = $field;
            }
        }
        
        return $pendingFieldNames;
    }
    
    public function hasApprovedFields()
    {
        return $this->status === 'approved' || $this->status === 'partial';
    }
    
    public function canApplyChanges()
    {
        return $this->status === 'approved';
    }
}