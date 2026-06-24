<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Proposal extends Model
{
    protected $fillable = [
        'proposal_id', 'state_admin_id', 'tournament_id', 'proposal_head_name', 'category',
        'start_date', 'end_date', 'proposed_budget', 'budget_comments', 'tournament_name',
        'sport', 'tournament_brochure', 'status', 'current_role',
        'return_comments', 'returned_by', 'returned_at', 'return_step',
        'step1_comments', 'step2_comments', 'step3_comments'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'proposed_budget' => 'decimal:2',
    ];

    public function stateAdmin()
    {
        return $this->belongsTo(StateAdmin::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function stakeholders()
    {
        return $this->hasMany(ProposalStakeholder::class);
    }

    public function budgetDetails()
    {
        return $this->hasMany(ProposalBudgetDetail::class);
    }

    public function returnComments()
    {
        return $this->hasMany(ProposalReturnComment::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->proposal_id) {
                $sportCode = static::getSportCode($model->sport);
                $month = now()->format('m');
                $year = now()->format('Y');
                $prefix = $sportCode . $month . $year;
                
                $lastProposal = static::where('proposal_id', 'like', $prefix . '%')
                    ->orderBy('proposal_id', 'desc')
                    ->first();
                
                $nextNumber = 1;
                if ($lastProposal) {
                    $lastNumber = (int) substr($lastProposal->proposal_id, -4);
                    $nextNumber = $lastNumber + 1;
                }
                
                $model->proposal_id = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }
    
    private static function getSportCode($sport)
    {
        $sportCodes = [
            'athletics' => 'ATH',
            'badminton' => 'BAD',
            'basketball' => 'BAS',
            'boxing' => 'BOX',
            'cricket' => 'CRI',
            'football' => 'FOO',
            'hockey' => 'HOC',
            'kabaddi' => 'KAB',
            'swimming' => 'SWI',
            'tennis' => 'TEN',
            'volleyball' => 'VOL',
            'wrestling' => 'WRE',
            'weightlifting' => 'WEI',
            'cycling' => 'CYC',
            'archery' => 'ARC',
            'shooting' => 'SHO',
            'table-tennis' => 'TTA',
            'judo' => 'JUD',
            'karate' => 'KAR',
            'taekwondo' => 'TAE'
        ];
        
        $sportKey = strtolower(str_replace([' ', '-', '_'], '-', $sport));
        return $sportCodes[$sportKey] ?? 'GEN';
    }
}
