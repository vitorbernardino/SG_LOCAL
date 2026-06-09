<?php

function saintgobanpam_preprocess_breadcrumb(&$variables)
{
    $current_uri = \Drupal::request()->getRequestUri();
    $params = \Drupal\Core\Url::fromUserInput($current_uri)->getRouteParameters();
    $variables['breadcrumb'] = [];

    $node = \Drupal::routeMatch()->getParameter('node');

    $menu_link_manager = \Drupal::service('plugin.manager.menu.link');

    if ($node) {
        $menu_link = $menu_link_manager->loadLinksByRoute('entity.node.canonical', [
            'node' => $node->id()
        ]);

        switch ($node->bundle()) {
            case $node->bundle():
                $tree = \Drupal::menuTree()->load('main', new \Drupal\Core\Menu\MenuTreeParameters());
                $variables['teste'] = $tree;
                foreach ($tree as $item) {
                    // 1.
                    if($item->hasChildren) {
                        foreach ($item->subtree as $key => $item) {
                            // 2.
                            if($item->hasChildren) {
                                foreach ($item->subtree as $key => $item) {
                                    if($item->link->getTitle() == $node->type->entity->label()) {

                                        $parents = $menu_link_manager->getParentIds($item->link->getParent());
                                        $parents = array_reverse($parents);

                                        foreach ($parents as $parent) {
                                            if ($parent) {
                                                if (!in_array($menu_link_manager->createInstance($parent)->getTitle(), array_column($variables['breadcrumb'], 'text'))) {
                                                    $variables['breadcrumb'][] = ["text" => $menu_link_manager->createInstance($parent)->getTitle(), "url" => ""];
                                                }
                                            }
                                        }
                                    } elseif($item->link->getTitle() == $node->title->value) {
                                        $parents = $menu_link_manager->getParentIds($item->link->getParent());
                                        $parents = array_reverse($parents);

                                        foreach ($parents as $parent) {
                                            if ($parent) {
                                                if (!in_array($menu_link_manager->createInstance($parent)->getTitle(), array_column($variables['breadcrumb'], 'text'))) {
                                                    $variables['breadcrumb'][] = ["text" => $menu_link_manager->createInstance($parent)->getTitle(), "url" => ""];
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($node->bundle() != 'page') {
                    $variables['breadcrumb'][] = ["text" => $node->type->entity->label(), "url" => ""];
                }

                break;
            default:
                foreach ($menu_link as $key => $link) {
                    if ($link->getPluginDefinition()['menu_name'] == 'main') {
                        $parents = $menu_link_manager->getParentIds($link->getParent());
                        $parents = array_reverse($parents);
                        foreach ($parents as $parent) {
                            if ($parent) {
                                if (!in_array($menu_link_manager->createInstance($parent)->getTitle(), array_column($variables['breadcrumb'], 'text'))) {
                                    $variables['breadcrumb'][] = ["text" => $menu_link_manager->createInstance($parent)->getTitle(), "url" => ""];
                                }
                            }
                        }
                    }
                }
                break;
        }

        $variables['breadcrumb'][] = ["text" => $node->getTitle(), "url" => ""];
    } elseif (isset($params['view_id'])) {
        $view = \Drupal::entityTypeManager()
            ->getStorage('view')
            ->load($params['view_id'])
            ->getExecutable();

        $view = $view->getTitle();

        $tree = \Drupal::menuTree()->load('main', new \Drupal\Core\Menu\MenuTreeParameters());

        foreach ($tree as $item) {
            // 1.
            if($item->hasChildren) {
                foreach ($item->subtree as $key => $item) {
                    // 2.
                    if($item->hasChildren) {
                        foreach ($item->subtree as $key => $item) {
                            if($item->link->getTitle() == $view) {
                                $parents = $menu_link_manager->getParentIds($item->link->getParent());
                                $parents = array_reverse($parents);

                                foreach ($parents as $parent) {
                                    if ($parent) {
                                        if (!in_array($menu_link_manager->createInstance($parent)->getTitle(), array_column($variables['breadcrumb'], 'text'))) {
                                            $variables['breadcrumb'][] = ["text" => $menu_link_manager->createInstance($parent)->getTitle(), "url" => ""];
                                        }
                                    }
                                }

                                $variables['breadcrumb'][] = ["text" => $view, "url" => ""];
                            }
                        }
                    }
                }
            }
        }
    }
}
