<?php

namespace Drupal\sg_multilingual_frontpage\PathProcessor;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\PathProcessor\PathProcessorFront;
use Symfony\Component\HttpFoundation\Request;

final class MultilingualFrontPathProcessor extends PathProcessorFront {

  public function __construct(
    ConfigFactoryInterface $config,
    private LanguageManagerInterface $languageManager,
  ) {
    parent::__construct($config);
  }

  public function processInbound($path, Request $request) {
    if ($path !== '/') {
      return $path;
    }
    $langcode = $this->languageManager->getCurrentLanguage()->getId();
    $paths = $this->config->get('sg_multilingual_frontpage.settings')->get('paths');
    $paths = is_array($paths) ? $paths : [];
    $candidate = $paths[$langcode] ?? NULL;
    if (is_string($candidate) && $candidate !== '') {
      $components = parse_url($candidate);
      $path = $components['path'] ?? '/';
      if (!empty($components['query'])) {
        parse_str($components['query'], $parameters);
        $parameters = array_replace($parameters, $request->query->all());
        $request->query->replace($parameters);
      }
      return $path;
    }
    return parent::processInbound($path, $request);
  }

}
