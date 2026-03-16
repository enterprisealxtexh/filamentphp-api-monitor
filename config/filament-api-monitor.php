<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Table Names
    |--------------------------------------------------------------------------
    | Customize the table names used for API monitoring
    */
    'table_prefix' => env('API_MONITOR_TABLE_PREFIX', 'api_'),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    | Default rate limits for API calls
    */
    'rate_limiting' => [
        'enabled' => env('API_MONITOR_RATE_LIMITING_ENABLED', true),
        'requests_per_minute' => (int) env('API_MONITOR_REQUESTS_PER_MINUTE', 100),
        'cache_driver' => env('API_MONITOR_CACHE_DRIVER', 'cache'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    | Control what gets logged and retention policies
    */
    'logging' => [
        'enabled' => env('API_MONITOR_LOGGING_ENABLED', true),
        'log_request_headers' => env('API_MONITOR_LOG_HEADERS', false),
        'log_response_body' => env('API_MONITOR_LOG_RESPONSE_BODY', false),
        'retention_days' => (int) env('API_MONITOR_LOG_RETENTION_DAYS', 90),
    ],

    /*
    |--------------------------------------------------------------------------
    | Path Exclusions
    |--------------------------------------------------------------------------
    | Paths that should NOT be logged or rate limited
    */
    'exclude_paths' => [
        '/health',
        '/status',
        '/metrics',
        env('API_MONITOR_EXCLUDE_PATHS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Filament Configuration
    |--------------------------------------------------------------------------
    | Control Filament panel integration
    */
    'filament' => [
        'navigation_icon' => env('API_MONITOR_NAV_ICON', 'heroicon-o-signal-slot'),
        'navigation_sort' => (int) env('API_MONITOR_NAV_SORT', 50),
        'navigation_group' => env('API_MONITOR_NAV_GROUP', 'Monitoring'),
        'dark_mode' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | IP Blocking Configuration
    |--------------------------------------------------------------------------
    | Control IP blocking behavior
    */
    'ip_blocking' => [
        'enabled' => env('API_MONITOR_IP_BLOCKING_ENABLED', true),
        'auto_block_after_failures' => (int) env('API_MONITOR_AUTO_BLOCK_AFTER_FAILURES', 10),
    ],
];
