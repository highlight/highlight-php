<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Highlight Project ID
    |--------------------------------------------------------------------------
    |
    | Your Highlight project ID, found at app.highlight.io/setup.
    | Set via HIGHLIGHT_PROJECT_ID environment variable or directly here.
    |
    */
    'project_id' => env('HIGHLIGHT_PROJECT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | OTLP Endpoint
    |--------------------------------------------------------------------------
    |
    | The OpenTelemetry collector endpoint. Override for self-hosted deployments.
    |
    */
    'otlp_endpoint' => env('HIGHLIGHT_OTLP_ENDPOINT', 'https://otel.highlight.io:4318'),

    /*
    |--------------------------------------------------------------------------
    | Service Name
    |--------------------------------------------------------------------------
    |
    | The name of your application/service as it will appear in Highlight.
    |
    */
    'service_name' => env('APP_NAME', 'laravel-app'),

    /*
    |--------------------------------------------------------------------------
    | Service Version
    |--------------------------------------------------------------------------
    |
    | The version of your application (e.g., git SHA or semver tag).
    |
    */
    'service_version' => env('APP_VERSION', ''),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | The deployment environment (e.g., production, staging, development).
    |
    */
    'environment' => env('APP_ENV', 'production'),
];
