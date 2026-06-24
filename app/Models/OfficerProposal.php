<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficerProposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'officer_proposal_id',
        'original_proposal_id',
        'officer_id',
        'proposal_head_name',
        'category',
        'start_date',
        'end_date',
        'proposed_budget',
        'tournament_name',
        'sport',
        'status',
        'current_role',
        'tournament_id',
        'stakeholders_data',
        'budget_details_data',
        'officer_remarks',
        'admin_session_content'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'proposed_budget' => 'decimal:2',
        'stakeholders_data' => 'array',
        'budget_details_data' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->officer_proposal_id)) {
                $lastId = static::max('id') ?? 0;
                $model->officer_proposal_id = 'OPR' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    public function originalProposal()
    {
        return $this->belongsTo(Proposal::class, 'original_proposal_id');
    }

    public function officer()
    {
        return $this->belongsTo(Officer::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }
}