<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Academy extends Authenticatable
{
    protected $fillable = [
        'name',
        'phone',
        'logo',
        'state_id',
        'district',
        'sports_list',
        'email',
        'password',
        'unique_id',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'sports_list' => 'array',
        'email_verified_at' => 'datetime',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function athletes()
    {
        return $this->hasMany(AcademyAthlete::class, 'academy_id');
    }

    public function coaches()
    {
        return $this->hasMany(AcademyCoach::class, 'academy_id');
    }

    public function scientists()
    {
        return $this->hasMany(AcademyScientist::class, 'academy_id');
    }

    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function getSportsListNamesAttribute()
    {
        $sportsList = [
            'football' => 'Football',
            'cricket' => 'Cricket',
            'basketball' => 'Basketball',
            'volleyball' => 'Volleyball',
            'badminton' => 'Badminton',
            'tennis' => 'Tennis',
            'hockey' => 'Hockey',
            'athletics' => 'Athletics',
            'swimming' => 'Swimming',
            'wrestling' => 'Wrestling',
            'boxing' => 'Boxing',
            'kabaddi' => 'Kabaddi',
            'kho_kho' => 'Kho Kho',
            'table_tennis' => 'Table Tennis',
            'chess' => 'Chess',
            'archery' => 'Archery'
        ];

        if (!$this->sports_list) {
            return [];
        }

        return collect($this->sports_list)->map(function($sport) use ($sportsList) {
            return $sportsList[$sport] ?? $sport;
        })->toArray();
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            default => '<span class="badge bg-light text-dark">Unknown</span>'
        };
    }
}