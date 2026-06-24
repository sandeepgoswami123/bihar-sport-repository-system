<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Federation extends Model
{
    protected $fillable = ['name', 'code'];

    public function stateAdmins()
    {
        return $this->hasMany(StateAdmin::class);
    }
}
