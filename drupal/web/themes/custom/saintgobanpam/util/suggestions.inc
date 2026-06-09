<?php 

function saintgobanpam_theme_suggestions_node_alter(
    array &$suggestions,
    array $variables, $hook
) {
    $node = \Drupal::routeMatch()->getParameter("node");
    if ($node) {
        $content_type = $node->bundle();
        $suggestions[] = $hook."__" . $content_type . "__" . $node->bundle();
    }
}

function saintgobanpam_theme_suggestions_block_alter(array &$suggestions, array $variables, $hook) 
{
    $block = $variables['elements'];
    $blockType = $block['#configuration']['provider'];
    if ($blockType == "block_content") {
      $bundle = $block['content']['#block_content']->bundle();
      array_splice($suggestions, 2, 0, 'block__' . $bundle);
    }
}

function saintgobanpam_theme_suggestions_select_alter(
    array &$suggestions,
    array $variables,
    $hook
) {
    $element = $variables['element'];
    $suggestions[] = $hook."__".$element['#type'];
    $suggestions[] = $hook."__".$element['#name'];
    if(isset($element['#context'])) {
        $suggestions[] = $hook."__".$element['#type']."__".$element['#context']['#view_id'];
        $suggestions[] = $hook."__".$element['#type']."__".$element['#context']['#display_id'];
        $suggestions[] = $hook."__".$element['#type']."__".$element['#context']['#view_id']."__".$element['#context']['#display_id'];
        $suggestions[] = $hook."__".$element['#name']."__".$element['#type']."__".$element['#context']['#view_id']."__".$element['#context']['#display_id'];
    }
}

function saintgobanpam_theme_suggestions_page_alter(
    array &$suggestions,
    array $variables,
    $hook
) {
    $current_path = \Drupal::service('path.current')->getPath();
    $result = \Drupal::service('path_alias.manager')->getAliasByPath($current_path);
  
    $path_alias = trim($result, '/');
    $path_alias = str_replace('/', '-', $path_alias);

    $node = \Drupal::routeMatch()->getParameter("node");
    if ($node) {
        $suggestions[] = $hook."__".str_replace('-','_',$path_alias);
    }
}

function saintgobanpam_theme_suggestions_views_view_alter(
    array &$suggestions,
    array $variables, $hook
) {
    $node = \Drupal::routeMatch()->getParameter("node");
    if ($node) {
        $content_type = $node->bundle();
        $suggestions[] = $hook."__" . $content_type;
        $suggestions[] = $hook."__" . $content_type . '__' . $variables['view']->getDisplay()->display['id'];
    }
}

function saintgobanpam_theme_suggestions_views_view_unformatted_alter(
    array &$suggestions,
    array $variables, $hook
) {
    $node = \Drupal::routeMatch()->getParameter("node");
    if ($node) {
        $content_type = $node->bundle();
        $suggestions[] = $hook."__" . $content_type;
    }
}

function saintgobanpam_theme_suggestions_views_view_field_alter(
    array &$suggestions,
    array &$variables,
    $hook
) {
    if ($variables["view"]->id() && $variables["view"]->current_display) {
        $suggestions[] =
            $hook .
            "__" .
            $variables["view"]->id() .
            "__" .
            $variables["view"]->current_display .
            "__" .
            $variables["field"]->field;
    }
}

function saintgobanpam_theme_suggestions_menu_alter(
    array &$suggestions,
    array $variables, $hook
) {
    if (isset($variables["attributes"]["block"])) {
        $hook = str_replace(
            ["block-", "-"],
            ["", "_"],
            $variables["attributes"]["block"]
        );
        $suggestions[] = $variables["theme_hook_original"] . "__" . $hook;
    }
}

function saintgobanpam_theme_suggestions_views_exposed_form_alter(array &$suggestions, array $vars, $hook)
{
  $suggestions[] = $hook.'__' . str_replace(
    ['views-exposed-form-', '-'],
    ['', '_'],
    $vars['form']['#id']
  );
}

function saintgobanpam_theme_suggestions_container_alter(array &$suggestions, array &$variables, $hook)
{
  $element = $variables['element'];

  if (isset($element['#type']) && $element['#type'] == 'view') {
    $suggestions[] = $hook.'__' . $element['#name'];
    $suggestions[] = $hook.'__' . $element['#name'] . '__' . $element['#display_id'];
  }

  if (isset($element['#type']) && $element['#type'] == 'container' && isset($element['children']['#type'])) {
    $suggestions[] = $hook.'__' . $element['children']['#type'];
  }
}

function saintgobanpam_theme_suggestions_input_alter(&$suggestions, array $variables, $hook)
{
    if (!empty($variables['element']['#id'])) {
        $suggestions[] = $hook . '__' . str_replace('-', '_', $variables['element']['#id']);
        if (isset($variables['element']['#context'])) {
            $suggestions[] = $hook . '__' . str_replace('-', '_', $variables['element']['#id']) . '__' . $variables['element']['#context']['#view_id'] . '__' . $variables['element']['#context']['#display_id'];
        }
    }
}

function saintgobanpam_theme_suggestions_form_element_alter(&$suggestions, array $variables, $hook)
{
    $id = $variables['element']['#id'] ?? NULL;

    if (!empty($id)) {
        $suggestions[] = $hook . '__' . str_replace('-', '_', $id);
    }

    if (!empty($variables['element']['#type'])) {
        $suggestions[] = $hook . '__' . $variables['element']['#type'];
    }

    if (!empty($id) && isset($variables['element']['#context'])) {
        $type = $variables['element']['#type'];
        $view_id = $variables['element']['#context']['#view_id'];
        $display_id = $variables['element']['#context']['#display_id'];
        $safe_id = str_replace('-', '_', $id);

        $suggestions[] = $hook . '__' . $type . '__' . $view_id;
        $suggestions[] = $hook . '__' . $type . '__' . $view_id . '__' . $display_id;
        $suggestions[] = $hook . '__' . $type . '__' . $safe_id . '__' . $view_id;
        $suggestions[] = $hook . '__' . $type . '__' . $safe_id . '__' . $view_id . '__' . $display_id;
    }

    $variables['id'] = $id;
}