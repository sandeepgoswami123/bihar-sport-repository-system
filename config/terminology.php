<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Terminology Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains terminology mappings for the application.
    | Change these values to update terminology across the entire system.
    |
    */

    'state_admin' => [
        'singular' => 'Federation Admin',
        'plural' => 'Federation Admins',
        'singular_lower' => 'federation admin',
        'plural_lower' => 'federation admins',
    ],

    'state' => [
        'singular' => 'Federation',
        'plural' => 'Federations',
        'singular_lower' => 'federation',
        'plural_lower' => 'federations',
    ],

    // Database table and column names remain unchanged for backward compatibility
    'database' => [
        'table' => 'state_admins',
        'column' => 'state_id',
        'foreign_key' => 'state_admin_id',
    ],
];
