<?php

namespace Drupal\admin_host_guard\PathProcessor;

use Drupal\admin_host_guard\AdminHostResolver;
use Drupal\Core\PathProcessor\OutboundPathProcessorInterface;
use Drupal\Core\Render\BubbleableMetadata;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Route;

final class AdminHostPathProcessor implements OutboundPathProcessorInterface {

  public function __construct(
    private readonly AdminHostResolver $resolver,
  ) {}

  public function processOutbound($path, &$options = [], ?Request $request = NULL, ?BubbleableMetadata $bubbleable_metadata = NULL): string {
    if ($request === NULL || !$this->resolver->isAdminRequest($request)) {
      return $path;
    }

    $route = $options['route'] ?? NULL;
    $routeObject = $route instanceof Route ? $route : NULL;
    if (!$this->resolver->shouldForceAdminBaseUrl($routeObject, $path)) {
      return $path;
    }

    $this->resolver->applyAdminBaseUrl($request, $options);
    return $path;
  }

}
