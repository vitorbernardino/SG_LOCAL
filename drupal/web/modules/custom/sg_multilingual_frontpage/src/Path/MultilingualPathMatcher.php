<?php

namespace Drupal\sg_multilingual_frontpage\Path;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Path\PathMatcher;
use Drupal\Core\Routing\RouteMatchInterface;

final class MultilingualPathMatcher extends PathMatcher {

  public function __construct(
    ConfigFactoryInterface $config_factory,
    RouteMatchInterface $route_match,
    private LanguageManagerInterface $languageManager,
  ) {
    parent::__construct($config_factory, $route_match);
  }

  protected function getFrontPagePath() {
    if (!isset($this->frontPage)) {
      $langcode = $this->languageManager->getCurrentLanguage()->getId();
      $paths = $this->configFactory->get('sg_multilingual_frontpage.settings')->get('paths');
      $paths = is_array($paths) ? $paths : [];
      $candidate = $paths[$langcode] ?? NULL;
      if (is_string($candidate) && $candidate !== '') {
        $components = parse_url($candidate);
        $this->frontPage = $components['path'] ?? '';
      }
      else {
        $this->frontPage = $this->configFactory->get('system.site')->get('page.front') ?? '';
      }
    }
    return $this->frontPage;
  }

}
