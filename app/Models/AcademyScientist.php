<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademyScientist extends Model
{
    protected $fillable = [
        'academy_id',
        'transferred_from_academy_id',
        'unique_id',
        'name',
        'discipline',
        'category',
        'gender',
        'mobile',
        'state_id',
        'doj',
        'period_upto',
        'academy_type',
        'location_category',
        'status'
    ];

    protected $casts = [
        'discipline' => 'array',
        'doj' => 'date',
        'period_upto' => 'date',
        'transferred_at' => 'datetime'
    ];

    public function academy()
    {
        return $this->belongsTo(Academy::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function transferredFromAcademy()
    {
        return $this->belongsTo(Academy::class, 'transferred_from_academy_id');
    }
}
