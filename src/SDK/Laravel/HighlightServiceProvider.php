<?php

declare(strict_types=1);

namespace Highlight\SDK\Laravel;

use Highlight\SDK\Common\HighlightOptions;
use Highlight\SDK\Highlight;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Log\LogManager;
use Illuminate\Support\ServiceProvider;
use Monolog\Logger as Monolog;

/**
 * Wires the Highlight PHP SDK into a Laravel application:
 *
 *  - initializes Highlight using config/highlight.php (or HIGHLIGHT_* env vars)
 *  - reports every exception Laravel's own handler would report
 *  - registers a 'highlight' log channel that routes Laravel logs to
 *    Highlight (add it to a 'stack' channel, or set LOG_CHANNEL=highlight,
 *    to opt in)
 */
final class HighlightServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../../config/highlight.php', 'highlight');

        if (!$this->app['config']->get('highlight.project_id')) {
            // No project ID configured: don't wrap the exception handler or
            // touch the network, so the SDK is a no-op until it's configured.
            return;
        }

        $this->app->extend(ExceptionHandler::class, function (ExceptionHandler $handler) {
            return new HighlightExceptionHandler($handler);
        });
    }

    public function boot(): void
    {
        $config = $this->app['config']->get('highlight', []);

        if (empty($config['project_id']) || Highlight::isInitialized()) {
            return;
        }

        $builder = HighlightOptions::builder($config['project_id']);
        if (!empty($config['backend_url'])) {
            $builder->backendUrl($config['backend_url']);
        }
        if (!empty($config['environment'])) {
            $builder->environment($config['environment']);
        }
        if (!empty($config['service_name'])) {
            $builder->serviceName($config['service_name']);
        }
        if (!empty($config['service_version'])) {
            $builder->version($config['service_version']);
        }
        if (isset($config['metrics_enabled'])) {
            $builder->metric((bool) $config['metrics_enabled']);
        }

        Highlight::initWithOptions($builder->build());

        $this->app->make(LogManager::class)->extend('highlight', function (Application $app, array $config) {
            return new Monolog('highlight', [new HighlightLogHandler()]);
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../../config/highlight.php' => $this->app->configPath('highlight.php'),
            ], 'highlight-config');
        }
    }
}
