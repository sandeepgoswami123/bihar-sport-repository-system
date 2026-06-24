<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TEvent extends Model
{
    protected $fillable = ['tournament_id', 'tournament_name', 'sport', 'events'];

    protected $casts = [
        'events' => 'array',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }
}
