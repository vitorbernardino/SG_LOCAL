<?php

use Drupal\views\Views;
function saintgobanpam_preprocess_views_exposed_form__vagas(&$variables)
{
    unset($variables['form']['actions']['submit']);
    $variables['form']['field_area_target_id']['#options']['All'] = "Área";
    $variables['form']['field_nivel_target_id']['#options']['All'] = "Nível";
    $variables['form']['field_pais_target_id']['#options']['All'] = "País";
    $variables['form']['field_cidade_target_id']['#options']['All'] = "Cidade";
    $variables['form']['field_estado_target_id']['#options']['All'] = "Estado";
}

function saintgobanpam_preprocess_views_exposed_form__vagas__default(&$variables)
{

    $variables['form']['sort_bef_combine']['#options'] = array_map(function ($option) {
        return str_replace("Ordenar por", "", $option);
    }, $variables['form']['sort_bef_combine']['#options']);
}

function saintgobanpam_preprocess_select__sort_bef_combine__select__vagas__default(&$variables) {
    $view = Views::getView('vagas');
    $view->setDisplay('default');
    $view->execute();
    $query = $view->query;

    $total = $query->view->total_rows;
    $counter = count($query->view->result);

    $query->setLimit(-1);

    $query = $query->query();
    $results = $query->execute()->fetchAll();
    $variables['caption'] = $counter." <span class='d-none d-md-inline-block'>resultados</span>";
}
