<?php

namespace Drupal\sgpam_google_maps\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings form for the Google Maps API integration.
 */
class GoogleMapsSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['sgpam_google_maps.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'sgpam_google_maps_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('sgpam_google_maps.settings');

    $form['api_key'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Google Maps API Key'),
      '#description' => $this->t('Insira a chave de API do Google Maps. A chave deve ter as APIs <em>Maps JavaScript API</em> e <em>Geocoding API</em> habilitadas no Google Cloud Console. Para segurança adicional, restrinja a chave por referenciador HTTP ao(s) domínio(s) do site.'),
      '#default_value' => $config->get('api_key') ?? '',
      '#maxlength' => 255,
      '#required' => TRUE,
    ];

    $form['map_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map ID'),
      '#description' => $this->t('Insira o Map ID gerado no Google Cloud Console (necessário para o uso de <em>Advanced Markers</em>).'),
      '#default_value' => $config->get('map_id') ?? '',
      '#maxlength' => 255,
      '#required' => FALSE,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('sgpam_google_maps.settings')
      ->set('api_key', trim($form_state->getValue('api_key')))
      ->set('map_id', trim($form_state->getValue('map_id')))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
