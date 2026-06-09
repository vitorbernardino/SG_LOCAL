<?php

namespace Drupal\admin_host_guard;

use Drupal\Core\Site\Settings;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Route;

final class AdminHostResolver {

  private const INFRASTRUCTURE_PREFIXES = [
    '/views/ajax',
    '/entity_reference_autocomplete',
    '/session/token',
    '/batch',
    '/contextual/render',
    '/file/progress',
    '/media-library',
    '/layout_builder/',
    '/ckeditor5/',
    '/media/oembed',
    '/history/',
    '/token/',
    '/quickedit/',
    '/filter/tips',
    '/jsonapi',
  ];

  public function getAdminHost(): string {
    $guard = Settings::get('admin_host_guard', []);
    return is_string($guard['admin_host'] ?? NULL) ? $guard['admin_host'] : '';
  }

  public function getPublicHosts(): array {
    $guard = Settings::get('admin_host_guard', []);
    $publicHosts = $guard['public_hosts'] ?? [];
    if (!is_array($publicHosts)) {
      return [];
    }
    return array_values(array_filter($publicHosts, static fn ($host): bool => is_string($host) && $host !== ''));
  }

  public function isAdminRequest(Request $request): bool {
    $adminHost = $this->getAdminHost();
    return $adminHost !== '' && $request->getHost() === $adminHost;
  }

  public function shouldForceAdminBaseUrl(?Route $route, string $path): bool {
    if ($route instanceof Route && $route->getOption('_admin_route')) {
      return TRUE;
    }
    if ($this->isSessionPath($path)) {
      return TRUE;
    }
    if ($this->isAdminInfrastructurePath($path)) {
      return TRUE;
    }
    return !$route instanceof Route;
  }

  public function applyAdminBaseUrl(Request $request, array &$options): void {
    $adminHost = $this->getAdminHost();
    $port = $request->getPort();
    $isStandard = ($request->getScheme() === 'https' && $port === 443)
      || ($request->getScheme() === 'http' && $port === 80);
    $options['absolute'] = TRUE;
    $options['base_url'] = $request->getScheme() . '://' . $adminHost . ($isStandard ? '' : ':' . $port);
  }

  public function rewritePageAttachments(array &$attachments, Request $request): void {
    if (!$this->isAdminRequest($request)) {
      return;
    }
    $publicHosts = $this->getPublicHosts();
    if ($publicHosts === [] || !isset($attachments['#attached']['drupalSettings'])) {
      return;
    }
    $settings = &$attachments['#attached']['drupalSettings'];
    if (!is_array($settings)) {
      return;
    }
    $this->rewriteDrupalSettings($settings, $request->getScheme(), $publicHosts);
  }

  public function rewriteDrupalSettings(array &$settings, string $scheme, array $publicHosts): void {
    $adminHost = $this->getAdminHost();
    if (isset($settings['ajax']) && is_array($settings['ajax'])) {
      foreach ($settings['ajax'] as &$element) {
        if (!is_array($element) || !isset($element['url']) || !is_string($element['url'])) {
          continue;
        }
        $rewritten = $this->rewriteUrlIfPublicHost($element['url'], $scheme, $adminHost, $publicHosts);
        if ($rewritten !== NULL) {
          $element['url'] = $rewritten;
        }
      }
      unset($element);
    }
    if (isset($settings['ajaxTrustedUrl']) && is_array($settings['ajaxTrustedUrl'])) {
      $trusted = [];
      foreach ($settings['ajaxTrustedUrl'] as $url => $value) {
        $key = is_string($url) ? ($this->rewriteUrlIfPublicHost($url, $scheme, $adminHost, $publicHosts) ?? $url) : $url;
        $trusted[$key] = $value;
      }
      $settings['ajaxTrustedUrl'] = $trusted;
    }
    $this->rewriteSettingsRecursive($settings, $scheme, $adminHost, $publicHosts, ['ajax', 'ajaxTrustedUrl']);
  }

  public function isAdminPath(string $urlPath): bool {
    $clean = $this->stripLanguagePrefix($urlPath);
    return str_starts_with($clean, '/admin/') || $clean === '/admin';
  }

  public function isSessionPath(string $path): bool {
    $clean = $this->stripLanguagePrefix($path);
    if ($clean === '/user/logout') {
      return TRUE;
    }
    $customPattern = Settings::get('custom_login_pattern', '');
    return $customPattern !== '' && $clean === rtrim($customPattern, '/') . '/logout';
  }

  public function isAdminInfrastructurePath(string $path): bool {
    $clean = $this->stripLanguagePrefix($path);
    foreach (self::INFRASTRUCTURE_PREFIXES as $prefix) {
      if ($clean === $prefix || str_starts_with($clean, $prefix)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  public function hostMatchesPublicHosts(string $host, array $publicHosts): bool {
    foreach ($publicHosts as $pattern) {
      if ($host === $pattern) {
        return TRUE;
      }
      if (str_ends_with($pattern, '.*')) {
        $prefix = substr($pattern, 0, -2);
        if ($prefix !== '' && str_starts_with($host, $prefix . '.')) {
          return TRUE;
        }
      }
    }
    return FALSE;
  }

  public function rewriteUrlIfPublicHost(string $url, string $fallbackScheme, string $adminHost, array $publicHosts): ?string {
    $parts = parse_url($url);
    if (!$parts || empty($parts['host']) || !$this->hostMatchesPublicHosts((string) $parts['host'], $publicHosts)) {
      return NULL;
    }

    $scheme = $parts['scheme'] ?? $fallbackScheme;
    $user = $parts['user'] ?? NULL;
    $pass = $parts['pass'] ?? NULL;
    $auth = $user ? $user . ($pass ? ':' . $pass : '') . '@' : '';
    $port = isset($parts['port']) ? ':' . $parts['port'] : '';
    $path = $parts['path'] ?? '';
    $query = isset($parts['query']) ? '?' . $parts['query'] : '';
    $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

    $guard = Settings::get('admin_host_guard', []);
    $adminPort = $guard['admin_port'] ?? NULL;
    if ($adminPort !== NULL) {
      $isStandard = ($scheme === 'https' && (int) $adminPort === 443) || ($scheme === 'http' && (int) $adminPort === 80);
      $port = $isStandard ? '' : ':' . $adminPort;
    }

    return $scheme . '://' . $auth . $adminHost . $port . $path . $query . $fragment;
  }

  private function rewriteSettingsRecursive(array &$data, string $scheme, string $adminHost, array $publicHosts, array $skipKeys): void {
    foreach ($data as $key => &$value) {
      if (in_array($key, $skipKeys, TRUE)) {
        continue;
      }
      if (is_string($value)) {
        if (!$this->isAbsoluteUrl($value)) {
          continue;
        }
        $urlPath = parse_url($value, PHP_URL_PATH) ?? '/';
        if (!$this->isAdminPath($urlPath) && !$this->isSessionPath($urlPath) && !$this->isAdminInfrastructurePath($urlPath)) {
          continue;
        }
        $rewritten = $this->rewriteUrlIfPublicHost($value, $scheme, $adminHost, $publicHosts);
        if ($rewritten !== NULL) {
          $value = $rewritten;
        }
      }
      elseif (is_array($value)) {
        $this->rewriteSettingsRecursive($value, $scheme, $adminHost, $publicHosts, []);
      }
    }
  }

  private function stripLanguagePrefix(string $path): string {
    return preg_replace('#^/[a-z]{2}(-[a-zA-Z0-9]+)?(?=/)#', '', $path) ?? $path;
  }

  private function isAbsoluteUrl(string $value): bool {
    return str_starts_with($value, 'http://') || str_starts_with($value, 'https://');
  }

}
