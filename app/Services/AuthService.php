<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\SuperAdmin;
use App\Models\StateAdmin;
use App\Models\Athlete;
use App\Models\State;

class AuthService
{
    public static function user()
    {
        if (Auth::guard('super_admin')->check()) {
            return Auth::guard('super_admin')->user();
        }
        
        if (Auth::guard('state_admin')->check()) {
            $user = Auth::guard('state_admin')->user();
            if ($user && $user->status === 'inactive') {
                Auth::guard('state_admin')->logout();
                return null;
            }
            return $user;
        }
        
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            if ($user && $user->status === 'inactive') {
                Auth::guard('web')->logout();
                return null;
            }
            return $user;
        }
        
        return null;
    }
    
    public static function id()
    {
        $user = self::user();
        return $user ? $user->id : null;
    }
    
    public static function check()
    {
        return Auth::guard('super_admin')->check() || 
               Auth::guard('state_admin')->check() || 
               Auth::guard('web')->check();
    }
    
    public static function isSuperAdmin()
    {
        return Auth::guard('super_admin')->check();
    }
    
    public static function isStateAdmin()
    {
        return Auth::guard('state_admin')->check();
    }
    
    public static function isAthlete()
    {
        return Auth::guard('web')->check();
    }
    
    public static function getUserType()
    {
        if (self::isSuperAdmin()) {
            return 'super_admin';
        }
        
        if (self::isStateAdmin()) {
            return 'state_admin';
        }
        
        if (self::isAthlete()) {
            return 'athlete';
        }
        
        return null;
    }
    
    public static function isAdmin()
    {
        if (self::isSuperAdmin()) {
            return true;
        }
        
        if (Auth::guard('state_admin')->check()) {
            $user = Auth::guard('state_admin')->user();
            if ($user && $user->status === 'inactive') {
                Auth::guard('state_admin')->logout();
                return false;
            }
            return true;
        }
        
        return false;
    }
    
    public static function getStateId()
    {
        if (self::isStateAdmin()) {
            $stateAdmin = Auth::guard('state_admin')->user();
            // Convert state code to state ID for proper athlete filtering
            if ($stateAdmin->state_id === 'all') {
                return null; // Super admin can see all
            }
            // Get the actual state ID from the states table using the code
            $state = \App\Models\State::where('code', $stateAdmin->state_id)->first();
            return $state ? $state->id : null;
        }
        
        if (self::isAthlete()) {
            return Auth::guard('web')->user()->state_id;
        }
        
        return null;
    }
    
    public static function hasPermission($permission)
    {
        if (self::isSuperAdmin()) {
            return true;
        }
        
        if (Auth::guard('state_admin')->check()) {
            $user = Auth::guard('state_admin')->user();
            if ($user && $user->status === 'inactive') {
                Auth::guard('state_admin')->logout();
                return false;
            }
            
            // Use the model's hasPermission method for consistent logic
            return $user ? $user->hasPermission($permission) : false;
        }
        
        return false;
    }
}