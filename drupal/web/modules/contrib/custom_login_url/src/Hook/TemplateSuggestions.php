<?php

namespace Drupal\custom_login_url\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Init hooks for template suggestions on login page.
 */
class TemplateSuggestions {

  public function __construct(
    #[Autowire(service: 'current_route_match')] protected readonly RouteMatchInterface $routeMatch,
  ) {
  }

  /**
   * Keep default template suggestions.
   */
  #[Hook('theme_suggestions_page_alter')]
  public function keepTemplateSuggestions(array &$suggestions, array &$variables, $hook): void {
    $login_page_suggestions = [];

    if ($this->routeMatch->getRouteName() === 'entity.user.canonical') {
      $login_page_suggestions = ['page__user'];
    }
    elseif ($this->routeMatch->getRouteName() === 'user.login') {
      $login_page_suggestions = ['page__user', 'page__user__login'];
    }

    if (!empty($login_page_suggestions)) {
      array_unshift($suggestions, ...$login_page_suggestions);
    }
  }

}
