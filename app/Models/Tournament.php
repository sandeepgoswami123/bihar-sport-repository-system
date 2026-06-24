<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'unique_id', 'state_admin_id', 'tournament_type', 'name', 'edition', 'year',
        'sports', 'category', 'age_category', 'start_date', 'end_date',
        'country', 'state', 'city', 'venue', 'kit_details'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'age_category' => 'array',
        'kit_details' => 'array',
    ];

    public function stateAdmin()
    {
        return $this->belongsTo(StateAdmin::class);
    }

    public function events()
    {
        return $this->hasOne(TEvent::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->unique_id) {
                $count = static::count() ?? 0;
                $model->unique_id = 'TRN' . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
