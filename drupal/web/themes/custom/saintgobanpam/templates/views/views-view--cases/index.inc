<?php

use Drupal\views\Views;

function saintgobanpam_preprocess_bef_radios(array &$variables)
{
    $variables['element']['All']['#title'] = $variables['element']['#options']['All'] = "Todos";
}

function saintgobanpam_preprocess_views_exposed_form__cases_block_1(&$variables)
{
    unset($variables['form']['actions']);
    $variables['form']['field_categoria_target_id']['#options']['All'] = "Todos";
    unset($variables['form']['sort_bef_combine']['#title']);

    $variables['form']['sort_bef_combine']['#options'] = array_map(function ($option) {
        return str_replace("Ordenar por", "", $option);
    }, $variables['form']['sort_bef_combine']['#options']);
}

function saintgobanpam_preprocess_select__sort_bef_combine__select__cases__block_1(&$variables) {
    $view = Views::getView('cases');
    $view->setDisplay('block_1');
    $view->execute();
    $query = $view->query;

    $total = $query->view->total_rows;
    $counter = count($query->view->result);

    $session = \Drupal::request()->getSession();
    $session->set('counter', $counter);
    $session->set('total', $total);

    $query->setLimit(-1);

    $query = $query->query();
    $results = $query->execute()->fetchAll();
    $variables['caption'] = $counter." <span class='d-none d-md-inline-block'>resultados</span> de ".$total;
}
