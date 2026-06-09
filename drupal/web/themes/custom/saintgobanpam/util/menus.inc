<?php

function saintgobanpam_preprocess_menu(&$variables, $hook)
{
    if ($variables['menu_name'] == 'main' || $variables['menu_name'] == 'atalhos-navigation' || str_contains($variables['menu_name'], 'menu-principal')) {
        $items = $variables['items'];

        foreach ($items as $key => $item) {
            if($item['original_link']->getDerivativeId()) {
                $entity = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['uuid' => $item['original_link']->getDerivativeId()]);

                if($entity) {
                    foreach ($entity as $link) {
                        if ($link->hasField('field_icone') && $link->get('field_icone')) {
                            $items[$key]['icone'] = $link->get('field_icone')->value;
                        }
                        if ($link->hasField('field_mostrar_destaques') && $link->get('field_mostrar_destaques')) {
                            $items[$key]['field_mostrar_destaques'] = $link->get('field_mostrar_destaques')->value;
                        }
                        if ($link->hasField('field_layout_dos_cards') && $link->get('field_layout_dos_cards')) {
                            $items[$key]['field_layout_dos_cards'] = $link->get('field_layout_dos_cards')->value;
                        }
                        if ($link->hasField('field_estender_largura') && $link->get('field_estender_largura')) {
                            $items[$key]['field_estender_largura'] = $link->get('field_estender_largura')->value;
                        }
                    }
                }
            }
        }

        $variables['items'] = $items;
    }
}
