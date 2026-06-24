<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalStakeholder extends Model
{
    protected $fillable = [
        'proposal_id', 'athlete_id', 'stakeholder_type', 'scheme'
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }
}
