<?php

if (!function_exists('term')) {
    function term($key, $case = 'default')
    {
        $terms = config('terminology');
        
        $keys = explode('.', $key);
        $value = $terms;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $key;
            }
            $value = $value[$k];
        }
        
        return $value;
    }
}

if (!function_exists('state_admin_term')) {
    function state_admin_term($plural = false, $lower = false)
    {
        if ($plural && $lower) return 'federation admins';
        if ($plural) return 'Federation Admins';
        if ($lower) return 'federation admin';
        return 'Federation Admin';
    }
}

if (!function_exists('state_term')) {
    function state_term($plural = false, $lower = false)
    {
        if ($plural && $lower) return 'federations';
        if ($plural) return 'Federations';
        if ($lower) return 'federation';
        return 'Federation';
    }
}
