<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalReturnComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'proposal_id',
        'officer_id',
        'step_number',
        'comments',
        'returned_at'
    ];

    protected $casts = [
        'returned_at' => 'datetime'
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function officer()
    {
        return $this->belongsTo(Officer::class);
    }
}