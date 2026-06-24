<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalBudgetDetail extends Model
{
    protected $fillable = [
        'proposal_id', 'section', 'stakeholder_type', 'unique_id', 'budget_head', 'total_players', 'total_days',
        'currency', 'rate_per_day', 'conversion_rate', 'total_amount'
    ];

    protected $casts = [
        'rate_per_day' => 'decimal:2',
        'conversion_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }
}
