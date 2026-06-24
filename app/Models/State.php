<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['code', 'name'];

    public function athletes()
    {
        return $this->hasMany(Athlete::class);
    }

    public function rejectedAthletes()
    {
        return $this->hasMany(RejectedAthlete::class);
    }
}