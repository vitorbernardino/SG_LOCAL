<?php 

use Drupal\Core\Form\FormStateInterface;
function saintgobanpam_form_search_block_form_alter(&$form) {  
  unset($form['actions']);
  $form['keys']['#attributes']['placeholder'] = t('Pesquise');
}

function saintgobanpam_form_suggestion_block_form_alter(&$form) {  
  unset($form['actions']);
  $form['keys']['#attributes']['placeholder'] = t('Pesquise');
}