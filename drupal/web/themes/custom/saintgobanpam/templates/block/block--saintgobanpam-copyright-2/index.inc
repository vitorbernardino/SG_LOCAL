<?php 

function saintgobanpam_preprocess_block__saintgobanpam_copyright_2(&$variables) {
  $config = \Drupal::config('system.site');
  $variables['site_name'] = $config->get('name');
}