<?php

function saintgobanpam_preprocess_block__formulario_buscar_no_sitepage(&$variables) {
  $variables['header_tagline'] = sg_site_branding_get_tagline();
}
