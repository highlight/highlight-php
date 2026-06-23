<?php

declare(strict_types=1);

namespace Highlight\SDK\Framework\Laravel;

use Illuminate\Support\ServiceProvider;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightOptions;

class HighlightServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (!$this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__ . '/config/highlight.php' => config_path('highlight.php'),
        ], 'highlight-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/highlight.php', 'highlight');

        $this->app->singleton(Highlight::class, function () {
            $config = config('highlight');

            if (Highlight::isInitialized()) {
                return app(Highlight::class);
            }

            $projectId = $config['project_id'] ?? '';
            if (empty($projectId)) {
                throw new \RuntimeException('Highlight project_id is not configured.');
            }

            $builder = HighlightOptions::builder($projectId);

            if (!empty($config['service_name'])) {
                $builder->serviceName($config['service_name']);
            }
            if (!empty($config['environment'])) {
                $builder->environment($config['environment']);
            }
            if (!empty($config['version'])) {
                $builder->version($config['version']);
            }
            if (!empty($config['backend_url'])) {
                $builder->backendUrl($config['backend_url']);
            }

            Highlight::initWithOptions($builder->build());

            return app(Highlight::class);
        });

        $this->app->middleware(HighlightMiddleware::class);
    }
}
