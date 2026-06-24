<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'unique_id',
        'age_category_id',
        'state_admin_id',
        'name'
    ];

    public function stateAdmin()
    {
        return $this->belongsTo(StateAdmin::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->unique_id) {
                $lastCategory = static::orderBy('id', 'desc')->first();
                $nextId = $lastCategory ? ($lastCategory->id + 1) : 1;
                $model->unique_id = 'CAT' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
