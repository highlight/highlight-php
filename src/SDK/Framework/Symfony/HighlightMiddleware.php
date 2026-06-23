<?php

declare(strict_types=1);

namespace Highlight\SDK\Framework\Symfony;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Highlight\SDK\Highlight;
use Highlight\SDK\Common\HighlightHeader;

class HighlightMiddleware implements EventSubscriberInterface
{
    private string $requestId = '';
    private string $sessionId = '';

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 1024],
            KernelEvents::EXCEPTION => ['onKernelException', 1024],
            KernelEvents::RESPONSE => ['onKernelResponse', -1024],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        $headerValue = $request->headers->get(HighlightHeader::X_HIGHLIGHT_REQUEST);

        if ($headerValue !== null) {
            $header = HighlightHeader::parse($headerValue);
            if ($header !== null) {
                $this->sessionId = $header->sessionId();
                $this->requestId = $header->requestId();
            }
        }
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        if (!Highlight::isInitialized()) {
            return;
        }

        $throwable = $event->getThrowable();
        Highlight::recordException(
            $throwable,
            $this->sessionId ?: null,
            $this->requestId ?: null
        );
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $this->sessionId = '';
        $this->requestId = '';
    }
}
