<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Auth view components
    |--------------------------------------------------------------------------
    |
    | These are the Inertia component names that the package's auth routes
    | render. Override any of them in the host app's config to substitute
    | a custom component without touching the routes themselves.
    |
    | Example:
    |   'auth' => [
    |       'login' => 'auth/my-custom-login',
    |   ],
    |
    */

    'auth_views' => [
        'login' => 'auth',
        'register' => 'auth',
        'forgot_password' => 'auth/forgot-password',
        'reset_password' => 'auth/reset-password',
        'verify_email' => 'auth/verify-email',
        'bookmarks' => 'bookmarks',
        'dashboard' => 'dashboard',
        'notifications' => 'notifications',
        'categories.index' => 'perspective-categories/index',
        'categories.show' => 'perspective-categories/show',
        'feed' => 'feed',
        'thread' => 'thread',
        'profile.show' => 'profile/show',
        'search' => 'search',
    ],
    'load_web_routes' => true,
    'load_api_routes' => true,
];
