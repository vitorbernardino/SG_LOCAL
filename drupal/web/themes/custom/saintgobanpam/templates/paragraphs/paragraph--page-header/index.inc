<?php
// use Drupal\taxonomy\Entity\Term;
// function saintgobanpam_preprocess_paragraph__page_header(&$variables) {
//   // $current_uri = \Drupal::request()->getRequestUri();
//   // $params = \Drupal\Core\Url::fromUserInput($current_uri)->getRouteParameters();

//   // if(isset($params['view_id'])) {
//   //   $view = \Drupal::entityTypeManager()
//   //   ->getStorage('view')
//   //   ->load($params['view_id'])
//   //   ->getExecutable();  
//   // }

//   // $paragraph = $variables['paragraph'];

//   $node = \Drupal::routeMatch()->getParameter('node');

//   if($node) {
//     // $variables['node'] = $node;

//     // $variables['allowed_stretching'] = [
//     //   'cases',
//     //   'articles'
//     // ];
  
//     // $variables['bundle'] = $node->bundle();  
  
//     // if(in_array($variables['bundle'], $variables['allowed_stretching'])) {
//     //   $variables['tags'] = [];
      
//     //   if($node->hasField("field_tipo_de_case") && $node->bundle() == 'cases') {
//     //     foreach ($node->field_tipo_de_case as $key => $term) {
//     //       $variables['tags'][] = Term::load($term->entity->id());
//     //     }
//     //   }
  
//     //   if($node->hasField("field_segmentos")) {
//     //     foreach ($node->field_segmentos as $key => $term) {
//     //       $variables['tags'][] = Term::load($term->entity->id());
//     //     }
//     //   }      
//     // }
  
//     // if($node->hasField("field_imagem")) {
//     //   $variables['field_imagem'] = \Drupal::service('file_url_generator')->generateAbsoluteString($node->field_imagem->entity->getFileUri());
//     // }
//   }

//   // $variables['node_title'] = isset($view) && $view->getTitle() ? $view->getTitle() : ($node && $node instanceof \Drupal\node\NodeInterface ? $node->getTitle() : '');
// }