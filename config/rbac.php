<?php

return [
    'super_admin_slug' => env('RBAC_SUPER_ADMIN_SLUG', 'super-admin'),
    'cache' => [
        'store' => env('RBAC_CACHE_STORE') ?: null,
        'ttl' => (int) env('RBAC_CACHE_TTL', 3600),
        'prefix' => 'rbac:user:',
    ],
    'unauthorized_log_throttle_seconds' => (int) env('RBAC_UNAUTHORIZED_LOG_THROTTLE_SECONDS', 10),
    'route_exclusions' => [
        'login',
        'logout',
        'password.*',
        'verification.*',
    ],
];
