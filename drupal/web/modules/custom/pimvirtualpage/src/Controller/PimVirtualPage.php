<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

 namespace Drupal\pimvirtualpage\Controller;


use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Request;

 class PimVirtualPage extends ControllerBase {

  public function content($id, $url) {
    // Pass the string to the template.

    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

    $url = $baseUrl.'/api/Products';

    $params = array(
      'id' => $id,
    );

    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    $data['base_url'] = $baseUrl;

    $render = [];
    $render['#theme'] = 'pim_virtual_page_template';
    $render['#attached']['library'] = ['pimvirtualpage/pimvirtualpage'];
    $render['#string'] = $data;

    return $render;
  }

 }
