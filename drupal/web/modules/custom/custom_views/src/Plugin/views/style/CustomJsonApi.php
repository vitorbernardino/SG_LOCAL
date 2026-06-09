<?php

namespace Drupal\custom_views\Plugin\views\style;

use Drupal\rest\Plugin\views\style\Serializer;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Pager\PagerManagerInterface;

#[ViewsStyle(
  id: 'custom_json_api',
  title: new TranslatableMarkup('Custom JSON API'),
  help: new TranslatableMarkup('Extends the JSON API to include pagination metadata.'),
  display_types: ['data'],
)]
class CustomJsonApi extends Serializer {

  /**
   * The pager manager service.
   *
   * @var \Drupal\Core\Pager\PagerManagerInterface
   */
  protected $pagerManager;

  /**
   * Constructs a CustomJsonApi object.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin ID for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Symfony\Component\Serializer\SerializerInterface $serializer
   *   The serializer service.
   * @param array $serializer_formats
   *   The available serialization formats.
   * @param array $serializer_format_providers
   *   The available serialization format providers.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager service.
   * @param \Drupal\Core\Pager\PagerManagerInterface $pager_manager
   *   The pager manager service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, SerializerInterface $serializer, array $serializer_formats, array $serializer_format_providers, EntityTypeManagerInterface $entity_type_manager, PagerManagerInterface $pager_manager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer, $serializer_formats, $serializer_format_providers, $entity_type_manager);
    $this->pagerManager = $pager_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('serializer'),
      $container->getParameter('serializer.formats'),
      $container->getParameter('serializer.format_providers'),
      $container->get('entity_type.manager'),
      $container->get('pager.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function render() {
    $build = parent::render();
    $total_items = $this->view->total_rows;
    $items_per_page = $this->view->query->getLimit();
    $current_page = $this->pagerManager->createPager($total_items, $items_per_page)->getCurrentPage();
    $total_pages = ceil($total_items / $items_per_page);

    $normalizedBuild = [];
    $normalizedBuild['metadata']['total_items'] = $total_items;
    $normalizedBuild['metadata']['items_per_page'] = $items_per_page;
    $normalizedBuild['metadata']['current_page'] = $current_page;
    $normalizedBuild['metadata']['total_pages'] = $total_pages-1;
    $normalizedBuild['items'] = json_decode($build, true);

    return json_encode($normalizedBuild);
  }

}
