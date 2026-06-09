<?php 

function saintgobanpam_preprocess_field__node__field_page_header__cases(&$variables) {
    $node = \Drupal::routeMatch()->getParameter('node');
    $variables['node'] = $node;
}