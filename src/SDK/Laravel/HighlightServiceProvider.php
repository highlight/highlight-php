<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Highlight;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\ServiceProvider;

/**
 * Laravel service provider that automatically configures Highlight.
 *
 * This provider:
 * 1. Publishes a config file for Highlight settings
 * 2. Initializes the Highlight SDK on boot
 * 3. Registers the exception handler decorator for automatic error capture
 * 4. Registers the Monolog log handler for automatic log forwarding
 */
class HighlightServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom($this->configPath(), 'highlight');

        // Decorate the existing exception handler with Highlight's handler
        $this->app->extend(ExceptionHandler::class, function (ExceptionHandler $handler, $app) {
            return new HighlightExceptionHandler($handler);
        });
    }

    public function boot(): void
    {
        $this->publishes([
            $this->configPath() => $this->app->configPath('highlight.php'),
        ], 'highlight-config');

        $config = $this->app['config']->get('highlight', []);

        $projectId = $config['project_id'] ?? env('HIGHLIGHT_PROJECT_ID', '');
        if (empty($projectId)) {
            return;
        }

        Highlight::init($projectId, [
            'otlp_endpoint' => $config['otlp_endpoint'] ?? env('HIGHLIGHT_OTLP_ENDPOINT', Highlight::OTLP_HTTP),
            'service_name' => $config['service_name'] ?? env('APP_NAME', 'laravel-app'),
            'service_version' => $config['service_version'] ?? env('APP_VERSION', ''),
            'environment' => $config['environment'] ?? env('APP_ENV', 'production'),
        ]);
    }

    private function configPath(): string
    {
        return __DIR__ . '/../../config/highlight.php';
    }
}
