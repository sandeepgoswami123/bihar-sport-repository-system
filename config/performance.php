<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Optimization Settings
    |--------------------------------------------------------------------------
    |
    | These settings help optimize the application performance for login
    | and registration flows without changing existing logic.
    |
    */

    // Query optimization
    'eager_load_relations' => env('EAGER_LOAD_RELATIONS', true),
    
    // Cache optimization
    'cache_queries' => env('CACHE_QUERIES', true),
    'cache_ttl' => env('CACHE_TTL', 3600), // 1 hour
    
    // Session optimization
    'session_gc_probability' => env('SESSION_GC_PROBABILITY', 1),
    'session_gc_divisor' => env('SESSION_GC_DIVISOR', 1000),
    
    // Database optimization
    'db_persistent' => env('DB_PERSISTENT', false),
    'db_strict' => env('DB_STRICT', false),
];
