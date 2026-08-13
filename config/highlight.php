<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Highlight Project ID
    |--------------------------------------------------------------------------
    |
    | Find this in your Highlight project settings. Leaving this empty
    | disables the SDK entirely (no exception handler wrapping, no network
    | calls), so it's safe to leave unset in local/testing environments.
    |
    */
    'project_id' => env('HIGHLIGHT_PROJECT_ID'),

    /*
    |--------------------------------------------------------------------------
    | Backend URL
    |--------------------------------------------------------------------------
    |
    | Override only if you're routing through a collector/proxy instead of
    | sending directly to Highlight.
    |
    */
    'backend_url' => env('HIGHLIGHT_BACKEND_URL'),

    /*
    |--------------------------------------------------------------------------
    | Environment / Service Name / Version
    |--------------------------------------------------------------------------
    |
    | Defaults to Laravel's own APP_ENV / APP_NAME when not set.
    |
    */
    'environment' => env('HIGHLIGHT_ENVIRONMENT', env('APP_ENV')),
    'service_name' => env('HIGHLIGHT_SERVICE_NAME', env('APP_NAME')),
    'service_version' => env('HIGHLIGHT_SERVICE_VERSION'),

    /*
    |--------------------------------------------------------------------------
    | Metrics
    |--------------------------------------------------------------------------
    */
    'metrics_enabled' => env('HIGHLIGHT_METRICS_ENABLED', true),

];
