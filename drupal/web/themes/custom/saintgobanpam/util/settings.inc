<?php

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\File\FileExists;
use Drupal\file\Upload\FormUploadedFile;

function saintgobanpam_get_site_logo_url($langcode = NULL) {
  static $cache = [];
  $langcode = $langcode ?: \Drupal::languageManager()->getCurrentLanguage()->getId();
  if (array_key_exists($langcode, $cache)) {
    return $cache[$langcode];
  }
  $setting = theme_get_setting('site_logo_' . $langcode);
  if ($setting && !empty($setting[0])) {
    $file = \Drupal\file\Entity\File::load((int) $setting[0]);
    if ($file) {
      $cache[$langcode] = \Drupal::service('file_url_generator')->generateAbsoluteString($file->getFileUri());
      return $cache[$langcode];
    }
  }
  $cache[$langcode] = NULL;
  return NULL;
}

function saintgobanpam_save_managed_file_permanent($value) {
  if (empty($value)) {
    return;
  }
  $fid = is_array($value) ? (int) reset($value) : (int) $value;
  if ($fid && ($file = \Drupal\file\Entity\File::load($fid))) {
    $file->setPermanent();
    $file->save();
  }
}

function saintgobanpam_form_system_theme_settings_alter(&$form, FormStateInterface $form_state) {

    if (isset($form['logo'])) {
      $form['logo']['#access'] = FALSE;
    }

    $form['head'] = [
      '#type' => 'details',
      '#title' => 'Head',
      '#open' => TRUE,
    ];

    $form['head']['descricao'] = [
        '#type' => 'textarea',
        '#title' => 'Description',
        '#default_value' => theme_get_setting('descricao')
    ];

    $form['head']['scripts'] = [
        '#type' => 'textarea',
        '#title' => 'Scripts',
        '#default_value' => theme_get_setting('scripts')
    ];

    $language_manager = \Drupal::languageManager();
    $languages = $language_manager->getLanguages();

    $form['head']['thumbnail'] = [
        '#type' => 'managed_file',
        '#upload_location' => 'public://',
        '#title' => 'Thumbnail',
        '#default_value' => theme_get_setting('thumbnail'),
    ];

    foreach ($languages as $langcode => $language) {
      $form['head']['site_logo_'. $langcode] = [
          '#type' => 'managed_file',
          '#upload_location' => 'public://',
          '#title' => t('Main Logo') . ' (' . $language->getName() . ')',
          '#default_value' => theme_get_setting('site_logo_'. $langcode),
      ];
    }

    $form['footer'] = [
      '#type' => 'details',
      '#title' => 'Footer',
      '#open' => TRUE,
    ];

    foreach ($languages as $langcode => $language) {
      $form['footer']['redes_sociais_' . $langcode] = [
        '#type' => 'textarea',
        '#title' => t('Social Networks') . ' (' . $language->getName() . ')',
        '#description' => t('Enter social networks URLs for the footer, separated by commas.'),
        '#default_value' => theme_get_setting('redes_sociais_' . $langcode),
      ];
    }

    $form['#validate'][] = 'saintgobanpam_form_system_theme_settings_validate';
    $form['#submit'][] = 'saintgobanpam_form_system_theme_settings_submit';
}

function saintgobanpam_form_system_theme_settings_validate(&$form, FormStateInterface $form_state) {
    $all_files = \Drupal::request()->files->get('files', []);

    if (!empty($all_files['thumbnail'])) {
      $validators = ['FileExtension' => ['extensions' => 'png jpg jpeg gif']];
      try {
        $result = \Drupal::service('file.upload_handler')->handleFileUpload(
          new FormUploadedFile($all_files['thumbnail']),
          $validators,
          'public://',
          FileExists::Rename
        );
        if ($result->hasViolations()) {
          $form_state->setErrorByName('thumbnail', t('The file cannot be uploaded.'));
          return;
        }
        $file = $result->getFile();
        if ($file) {
          $form_state->setValue('thumbnail_upload', $file->id());
        }
      } catch (\Exception $e) {
        $form_state->setErrorByName('thumbnail', t('The file cannot be uploaded.'));
      }
    }
}

function saintgobanpam_form_system_theme_settings_submit(&$form, FormStateInterface $form_state) {
    saintgobanpam_save_managed_file_permanent($form_state->getValue('thumbnail'));
    foreach (\Drupal::languageManager()->getLanguages() as $langcode => $language) {
      saintgobanpam_save_managed_file_permanent($form_state->getValue('site_logo_' . $langcode));
    }
}



