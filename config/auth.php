<?php
// =====================================================================
// FILE: config/auth.php
// IMPORTANT: Replace your existing config/auth.php with this content
// =====================================================================

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    | Default guard for web routes and password broker for password reset.
    */
    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    | Two guards: 'web' for customers, 'admin' for admin panel.
    | Each uses session driver + their own provider.
    */
    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],

        // *** ADMIN GUARD ***
        // Used by: Auth::guard('admin')->check()
        // Protects all /admin/* routes via AdminMiddleware
        'admin' => [
            'driver'   => 'session',
            'provider' => 'admins',   // uses the 'admins' table
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    | Two providers: 'users' for customers, 'admins' for admin accounts.
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],

        // *** ADMIN PROVIDER ***
        // Points to the App\Models\Admin model and 'admins' table
        'admins' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Admin::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
