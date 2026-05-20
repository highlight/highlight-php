<?php

namespace Highlight\SDK\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Log\Events\MessageLogged;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\Severity;

class HighlightServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $projectId = config('highlight.project_id') ?? env('HIGHLIGHT_PROJECT_ID');
        if ($projectId && !Highlight::isInitialized()) {
            Highlight::init($projectId);
        }

        if (Highlight::isInitialized()) {
            // Listen to Laravel logs
            $this->app['events']->listen(MessageLogged::class, function (MessageLogged $event) {
                // Handle Exceptions
                if (isset($event->context['exception']) && $event->context['exception'] instanceof \Throwable) {
                    Highlight::recordException($event->context['exception']);
                } else {
                    Highlight::recordLog($event->message, $event->level, $event->context);
                }
            });
        }
    }

    public function register()
    {
    }
}
