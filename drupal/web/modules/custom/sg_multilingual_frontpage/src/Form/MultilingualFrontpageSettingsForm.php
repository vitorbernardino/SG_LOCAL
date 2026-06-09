<?php

namespace Drupal\sg_multilingual_frontpage\Form;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\TypedConfigManagerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Path\PathValidatorInterface;
use Drupal\node\NodeInterface;
use Drupal\path_alias\AliasManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

final class MultilingualFrontpageSettingsForm extends ConfigFormBase {

  public function __construct(
    ConfigFactoryInterface $config_factory,
    TypedConfigManagerInterface $typed_config_manager,
    private LanguageManagerInterface $languageManager,
    private PathValidatorInterface $pathValidator,
    private EntityTypeManagerInterface $entityTypeManager,
    private AliasManagerInterface $aliasManager,
  ) {
    parent::__construct($config_factory, $typed_config_manager);
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('config.factory'),
      $container->get('config.typed'),
      $container->get('language_manager'),
      $container->get('path.validator'),
      $container->get('entity_type.manager'),
      $container->get('path_alias.manager'),
    );
  }

  public function getFormId() {
    return 'sg_multilingual_frontpage_settings';
  }

  protected function getEditableConfigNames() {
    return ['sg_multilingual_frontpage.settings'];
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('sg_multilingual_frontpage.settings');
    $paths = $config->get('paths');
    $paths = is_array($paths) ? $paths : [];
    $default_langcode = $this->languageManager->getDefaultLanguage()->getId();
    $form['paths'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Internal front paths'),
      '#description' => $this->t('Leave both fields empty to use the default site front page from system configuration for that language. A custom internal path overrides the selected content.'),
      '#tree' => TRUE,
    ];
    foreach ($this->languageManager->getLanguages() as $langcode => $language) {
      $stored = isset($paths[$langcode]) ? trim((string) $paths[$langcode]) : '';
      $internal = $stored === '' ? '' : $this->aliasManager->getPathByAlias($stored);
      $default_node = $this->loadDefaultNode($langcode, $internal);
      $path_default = '';
      if ($stored !== '') {
        if ($default_node === NULL) {
          $path_default = $stored;
        }
        elseif ($internal !== '/node/' . $default_node->id()) {
          $path_default = $stored;
        }
      }
      $form['paths'][$langcode] = [
        '#type' => 'container',
        '#attributes' => ['class' => ['sg-multilingual-frontpage-lang']],
      ];
      $form['paths'][$langcode]['node'] = [
        '#type' => 'entity_autocomplete',
        '#title' => $this->t('Front page content for @label (@langcode)', [
          '@label' => $language->getName(),
          '@langcode' => $langcode,
        ]),
        '#target_type' => 'node',
        '#selection_settings' => [],
        '#default_value' => $default_node,
        '#size' => 60,
      ];
      $form['paths'][$langcode]['path'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Custom internal path (optional)'),
        '#description' => $this->t('Overrides the content above. Use for views, routes, or aliases not tied to a single node.'),
        '#default_value' => $path_default,
        '#maxlength' => 255,
      ];
    }
    $form['sync_default'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Keep default language path in sync with site default front page (system.site:page.front)'),
      '#default_value' => TRUE,
      '#description' => $this->t('When enabled, saving updates system.site page.front to match the path for @langcode.', [
        '@langcode' => $default_langcode,
      ]),
    ];
    return parent::buildForm($form, $form_state);
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {
    foreach ($this->languageManager->getLanguages() as $langcode => $language) {
      $path_raw = trim((string) $form_state->getValue(['paths', $langcode, 'path']));
      $node_val = $form_state->getValue(['paths', $langcode, 'node']);
      if ($path_raw !== '') {
        $internal = $this->aliasManager->getPathByAlias($path_raw);
        $form_state->setValue(['paths', $langcode, 'path'], $internal);
        if ($internal === '' || $internal[0] !== '/') {
          $form_state->setError($form['paths'][$langcode]['path'], $this->t('The path %path must resolve to an internal path starting with a slash.', ['%path' => $path_raw]));
          continue;
        }
        if (!$this->pathValidator->isValid($internal)) {
          $form_state->setError($form['paths'][$langcode]['path'], $this->t('The path %path is invalid or not accessible.', ['%path' => $internal]));
        }
        continue;
      }
      if ($node_val === NULL || $node_val === '') {
        continue;
      }
      $nid = is_numeric($node_val) ? (int) $node_val : NULL;
      if ($nid === NULL) {
        $form_state->setError($form['paths'][$langcode]['node'], $this->t('Select a valid content item.'));
        continue;
      }
      $candidate = '/node/' . $nid;
      if (!$this->pathValidator->isValid($candidate)) {
        $form_state->setError($form['paths'][$langcode]['node'], $this->t('The selected content is not reachable as a front page.'));
      }
    }
    parent::validateForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $paths = [];
    foreach ($this->languageManager->getLanguages() as $langcode => $language) {
      $path_val = trim((string) $form_state->getValue(['paths', $langcode, 'path']));
      $node_val = $form_state->getValue(['paths', $langcode, 'node']);
      if ($path_val !== '') {
        $paths[$langcode] = $path_val;
      }
      elseif ($node_val !== NULL && $node_val !== '' && is_numeric($node_val)) {
        $paths[$langcode] = '/node/' . (int) $node_val;
      }
      else {
        $paths[$langcode] = '';
      }
    }
    $this->config('sg_multilingual_frontpage.settings')->set('paths', $paths)->save();
    $default_langcode = $this->languageManager->getDefaultLanguage()->getId();
    if ($form_state->getValue('sync_default') && ($paths[$default_langcode] ?? '') !== '') {
      $this->configFactory->getEditable('system.site')->set('page.front', $paths[$default_langcode])->save();
    }
    parent::submitForm($form, $form_state);
  }

  private function loadDefaultNode(string $langcode, string $internal_path): ?NodeInterface {
    if ($internal_path === '' || !preg_match('#^/node/(\d+)$#', $internal_path, $m)) {
      return NULL;
    }
    $node = $this->entityTypeManager->getStorage('node')->load($m[1]);
    if (!$node instanceof NodeInterface) {
      return NULL;
    }
    if ($node->hasTranslation($langcode)) {
      return $node->getTranslation($langcode);
    }
    return $node;
  }

}
