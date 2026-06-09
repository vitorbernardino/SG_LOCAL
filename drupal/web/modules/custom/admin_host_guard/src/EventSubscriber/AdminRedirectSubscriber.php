<?php

namespace Drupal\admin_host_guard\EventSubscriber;

use Drupal\admin_host_guard\AdminHostResolver;
use Drupal\Core\Routing\TrustedRedirectResponse;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class AdminRedirectSubscriber implements EventSubscriberInterface {

  public function __construct(
    private readonly AdminHostResolver $resolver,
  ) {}

  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::RESPONSE => ['onResponse', 10],
    ];
  }

  public function onResponse(ResponseEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }

    $request = $event->getRequest();
    $response = $event->getResponse();
    $adminHost = $this->resolver->getAdminHost();
    if ($adminHost === '' || $request->getHost() !== $adminHost) {
      return;
    }

    $publicHosts = $this->resolver->getPublicHosts();
    if ($publicHosts === []) {
      return;
    }

    if ($response instanceof RedirectResponse) {
      $this->rewriteRedirectTarget($event, $response, $request->getScheme(), $adminHost, $publicHosts);
      return;
    }

    $this->rewriteHtmlContent($response, $request->getScheme(), $adminHost, $publicHosts);
  }

  private function rewriteRedirectTarget(ResponseEvent $event, RedirectResponse $response, string $fallbackScheme, string $adminHost, array $publicHosts): void {
    $rewritten = $this->resolver->rewriteUrlIfPublicHost($response->getTargetUrl(), $fallbackScheme, $adminHost, $publicHosts);
    if ($rewritten === NULL) {
      return;
    }

    if ($response instanceof TrustedRedirectResponse) {
      $response->setTrustedTargetUrl($rewritten);
    }
    else {
      $trusted = new TrustedRedirectResponse($rewritten, $response->getStatusCode(), $response->headers->all());
      $event->setResponse($trusted);
    }
  }

  private function rewriteHtmlContent(Response $response, string $fallbackScheme, string $adminHost, array $publicHosts): void {
    $contentType = (string) $response->headers->get('Content-Type', '');
    if (stripos($contentType, 'text/html') !== 0) {
      return;
    }

    $content = $response->getContent();
    if (!is_string($content) || $content === '') {
      return;
    }

    $resolver = $this->resolver;
    $pattern = '/((?:href|action)=["\'])(https?:\/\/[^"\']+)(["\'])/i';
    $updated = preg_replace_callback($pattern, function (array $matches) use ($fallbackScheme, $adminHost, $publicHosts, $resolver): string {
      $parts = parse_url($matches[2]);
      if (!$parts || empty($parts['host']) || !$resolver->hostMatchesPublicHosts((string) $parts['host'], $publicHosts)) {
        return $matches[0];
      }

      $urlPath = $parts['path'] ?? '/';
      if (!$resolver->isAdminPath($urlPath) && !$resolver->isSessionPath($urlPath) && !$resolver->isAdminInfrastructurePath($urlPath)) {
        return $matches[0];
      }

      $rewritten = $resolver->rewriteUrlIfPublicHost($matches[2], $fallbackScheme, $adminHost, $publicHosts);
      return $matches[1] . ($rewritten ?? $matches[2]) . $matches[3];
    }, $content);

    if (is_string($updated) && $updated !== $content) {
      $response->setContent($updated);
    }
  }

}
