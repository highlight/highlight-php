<?php

return [
    'project_id' => env('HIGHLIGHT_PROJECT_ID', ''),
    'service_name' => env('HIGHLIGHT_SERVICE_NAME', env('APP_NAME', 'laravel-app')),
    'environment' => env('HIGHLIGHT_ENVIRONMENT', env('APP_ENV', 'development')),
    'version' => env('HIGHLIGHT_VERSION', env('APP_VERSION', 'unknown')),
    'backend_url' => env('HIGHLIGHT_BACKEND_URL', ''),
];
