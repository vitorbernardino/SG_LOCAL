<?php

function saintgobanpam_preprocess_block__saintgobanpam_redessociais(&$variables) {
  $langcode = \Drupal::languageManager()->getCurrentLanguage()->getId();

  // Busca a configuração de redes sociais para o idioma atual.
  $redes_sociais_setting = theme_get_setting('redes_sociais_' . $langcode);

  if ($redes_sociais_setting) {
    // Processa as URLs das redes sociais para exibição.
    $redes_sociais = array_map(function ($item) {
      return [
        "url" => $item,
        "icone" => explode("www.", explode(".com", $item)[0])[1]
      ];
    }, explode(",", $redes_sociais_setting));

    $variables['redes_sociais'] = $redes_sociais;
  }
}

function saintgobanpam_preprocess_block__system_branding_block(&$variables) {
  $logo_url = saintgobanpam_get_site_logo_url();
  if ($logo_url) {
    $variables['site_logo_url'] = $logo_url;
  }
  unset($variables['site_logo']);
}
