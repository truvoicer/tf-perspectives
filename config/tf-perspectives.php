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

    'routes' => [
        'login' => 'perspectives/auth',
        'register' => 'perspectives/auth',
        'forgot_password' => 'perspectives/auth/forgot-password',
        'reset_password' => 'perspectives/auth/reset-password',
        'verify_email' => 'perspectives/auth/verify-email',
        'bookmarks' => 'perspectives/bookmarks',
        'dashboard' => 'perspectives/dashboard',
        'notifications' => 'perspectives/notifications',
        'categories.index' => 'perspectives/perspective-categories/index',
        'categories.show' => 'perspectives/perspective-categories/show',
        'feed' => 'perspectives/feed',
        'thread' => 'perspectives/thread',
        'profile.show' => 'perspectives/profile/show',
        'search' => 'perspectives/search',
    ],
    'load_web_routes' => true,
    'load_api_routes' => true,
];
