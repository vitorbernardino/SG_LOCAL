<?php

function saintgobanpam_preprocess_pager(&$variables) {
    $session = \Drupal::request()->getSession();
    $variables['counter'] = $session->get("counter");
    $variables['total'] = $session->get("total");
    $pager_manager = \Drupal::service('pager.manager');
    $pager = $pager_manager->getPager(0);
    $variables['total_items'] = $pager ? $pager->getTotalItems() : 0;



    // $request = \Drupal::request();

    // if ($request->isXmlHttpRequest()) {
    //   $parsedUrl = [];
    //   parse_str($request->getRequestUri(),$parsedUrl);
    //   $view_name = $parsedUrl['view_name'];
    //   $view_display_id = $parsedUrl['view_display_id'];

    //   $view = \Drupal\views\Views::getView($view_name);
    //   $view->setDisplay($view_display_id);
    //   $view->execute();
    //   $total_results = $view->total_rows;
    //   $variables['total_items'] = $total_results;
    // } else {
    //   $pager_manager = \Drupal::service('pager.manager');
    //   $pager_id = $pager_manager->findPage();
    //   $pager = $pager_manager->getPager($pager_id);

      // $reflection = new \ReflectionClass($pager);
      // $property = $reflection->getProperty('totalItems');
      // $property->setAccessible(true);
      // $total_items = $property->getValue($pager);
      // $variables['total_items'] = $total_items;
    // }
}
