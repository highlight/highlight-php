<?php

declare(strict_types=1);

namespace Highlight\SDK\Framework\Symfony;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightOptions;

class HighlightBundle extends Bundle
{
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()->set('highlight.project_id', $config['project_id'] ?? '');
        $container->parameters()->set('highlight.service_name', $config['service_name'] ?? '');
        $container->parameters()->set('highlight.environment', $config['environment'] ?? '');
        $container->parameters()->set('highlight.version', $config['version'] ?? '');
        $container->parameters()->set('highlight.backend_url', $config['backend_url'] ?? '');

        $container->services()
            ->set('highlight.middleware', HighlightMiddleware::class)
            ->tag('kernel.event_subscriber');
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public static function configure(array $config): void
    {
        if (Highlight::isInitialized()) {
            return;
        }

        $projectId = $config['project_id'] ?? '';
        if (empty($projectId)) {
            return;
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
    }
}
