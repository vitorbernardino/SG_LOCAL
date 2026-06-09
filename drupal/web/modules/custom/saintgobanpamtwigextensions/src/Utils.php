<?php

namespace Drupal\saintgobanpamtwigextensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Drupal\taxonomy\Entity\Term;
use Drupal\media\Entity\Media;
use Drupal\file\Entity\File;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\node\Entity\Node;
use Drupal\Core\Url;
use Drupal\path_alias\AliasManagerInterface;
use Drupal\Core\Language\LanguageManagerInterface;

/**
 * Custom twig functions.
 */
class Utils extends AbstractExtension {

  protected $formBuilder;

   /**
   * Constructs a new FormRendererExtension object.
   *
   * @param \Drupal\Core\Form\FormBuilderInterface $form_builder
   *   The form builder service.
   */
  public function __construct(FormBuilderInterface $form_builder) {
    $this->formBuilder = $form_builder;
  }


  public function getFunctions() {
    return [
      new TwigFunction('get_menu_field', [$this, 'getMenuField']),
      new TwigFunction('format_bytes', [$this, 'formatBytes']),
      new TwigFunction('get_terms', [$this, 'getTerms']),
      new TwigFunction('get_term', [$this, 'getTerm']),
      new TwigFunction('slugify', [$this, 'Slugify']),
      new TwigFunction('get_posts_by_menu', [$this, 'getPostsByMenu']),
      new TwigFunction('get_query_args', [$this, 'getQueryArgs']),
      new TwigFunction('get_image_by_id', [$this, 'getImageById']),
      new TwigFunction('get_product_list', [$this, 'getProductList']),
      new TwigFunction('get_product_segment', [$this, 'getProductSegment']),
      new TwigFunction('get_product_type', [$this, 'getProductType']),
      new TwigFunction('get_product_line', [$this, 'getProductLine']),
      new TwigFunction('get_product_application', [$this, 'getProductApplication']),
      new TwigFunction('get_product_family', [$this, 'getProductFamily']),
      new TwigFunction('format_date_br', [$this, 'formatDateBr']),
      new TwigFunction('handle_cta_uri', [$this, 'handleCtaUri']),
      new TwigFunction('render_form', [$this, 'renderForm'], ['is_safe' => ['html']]),
      new TwigFunction('validate_url_prefix', [$this, 'validateUrlPrefix']),
      new TwigFunction('get_jobs', [$this, 'getJobs']),
      new TwigFunction('normalize_filter', [$this, 'normalizeFilter']),
    ];
  }

  public function getMenuField($item, $field) {
    if($item['original_link']->getDerivativeId()) {
      $entity = \Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(array('uuid' => $item['original_link']->getDerivativeId()));
      foreach ($entity as $link) {
        if ($link->hasField($field) && ($link->get($field) && $link->get($field)->value)) {
          return $link->get($field)->value;
        }
      }
    }
  }

  public function formatBytes($bytes, $precision = 2) {
      $kilobyte = 1024;
      $megabyte = $kilobyte * 1024;
      $gigabyte = $megabyte * 1024;

      if ($bytes < $kilobyte) {
          return $bytes . ' B';
      } elseif ($bytes < $megabyte) {
          return round($bytes / $kilobyte, $precision) . ' KB';
      } elseif ($bytes < $gigabyte) {
          return round($bytes / $megabyte, $precision) . ' MB';
      } else {
          return round($bytes / $gigabyte, $precision) . ' GB';
      }
  }

  public function replaceAccents($str)
  {
    $a = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ');
    $b = array('A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o');
    return str_replace($a, $b, $str);
  }

  /**
   * Declare your custom twig filter here
   *
   * @return \Twig\TwigFilter[]
   *   TwigFilter array.
   */
  public function getPostsByMenu($str) {
    $query = \Drupal::service('entity_type.manager')
      ->getStorage('node')->getQuery()
      ->condition('type', 'destaques')
      ->condition('field_link_de_menu', "MENU_LINK_CONTENT:".$str)
      ->accessCheck(FALSE);

    $results = $query->execute();

    $storage = \Drupal::entityTypeManager()->getStorage('node');
    $nids = $storage->loadMultiple($results);

    return $nids;
  }

  public function getQueryArgs($str) {
    return \Drupal::request()->query->get($str);
  }

  public function Slugify($text, string $divider = '-') {
    // replace non letter or digits by divider
    $text = $this->replaceAccents($text);

    $text = preg_replace('~[^\pL\d]+~u', $divider, $text);

    // transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);

    // trim
    $text = trim($text, $divider);

    // remove duplicate divider
    $text = preg_replace('~-+~', $divider, $text);

    // lowercase
    $text = strtolower($text);

    if (empty($text)) {
      return 'n-a';
    }

    return $text;
  }

  public function getTerms($str) {
    if (!isset($str)) {
      return;
    }
    $storage = \Drupal::entityTypeManager()
        ->getStorage('taxonomy_term');

    $terms = $storage->loadByProperties([
        'vid' => $str,
    ]);

    return array_map(function ($term) {
        return array(
            "name" => $term->getName(),
            "id" => $term->id(),
            "alias" => \Drupal::service('path_alias.manager')->getAliasByPath('/taxonomy/term/' . $term->id())
        );
    }, $terms);

    return [];
  }

  public function getTerm($str) {
    if (!isset($str)) {
      return;
    }
    return Term::load($str);
  }

  public function getImageById($id) {
    if(!isset($id)) {
      return;
    }
    $media = Media::load($id);

    if($media) {
      $fid = $media->getSource()->getSourceFieldValue($media);
      $file = File::load($fid);

      if($file) {
        return $file = [
          'uri' => $file->getFileUri(),
          'name' => $file->getFilename(),
        ];
      }
    }
  }

  function formatDateBr($date, $format = 'j F') {

    $formattedDate = date($format, strtotime($date));

    $months = [
      'January' => 'Janeiro',
      'February' => 'Fevereiro',
      'March' => 'Março',
      'April' => 'Abril',
      'May' => 'Maio',
      'June' => 'Junho',
      'July' => 'Julho',
      'August' => 'Agosto',
      'September' => 'Setembro',
      'October' => 'Outubro',
      'November' => 'Novembro',
      'December' => 'Dezembro',
    ];


    $translated_date = strtr($formattedDate, $months);

    return $translated_date;
  }

  public function getProductList($familyFamilyIds = '', $maxItems = 10)
  {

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

    // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 2;
    if ($language_code != 'pt-br') {
      $code = 0;
    }

    //0 Argentina
    //2 Brasil
    $params = array(
      'countryId' => $code,
      'maxItems' => $maxItems,
    );
    if ($familyFamilyIds != '') {
      $params['familyFamilyIds'] = $familyFamilyIds;
    }
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function getProductSegment()
  {
    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

      // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 'pt-br';
    if ($language_code != 'pt-br') {
      $code = 'es';
    }

    $url = $baseUrl.'/api/Segments';
    $params = array('language' => $code);
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function getProductType()
  {
    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

     // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 'pt-br';
    if ($language_code != 'pt-br') {
      $code = 'es';
    }

    $url = $baseUrl.'/api/Types';
    $params = array('language' => $code);
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function getProductLine()
  {

    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

    // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 'pt-br';
    if ($language_code != 'pt-br') {
      $code = 'es';
    }

    $url = $baseUrl.'/api/Families';
    $params = array('language' => $code);
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function getProductFamily() {

    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

     // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 'pt-br';
    if ($language_code != 'pt-br') {
      $code = 'es';
    }

    $url = $baseUrl.'/api/FamilyFamilies';
    $params = array('language' => $code);
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function getProductApplication()
  {
    switch ($_SERVER['SERVER_NAME']) {
      case 'saint-gobain-drupal-frontend.ddev.site':
      case 'dev-sgpam-com-br.content.saint-gobain.io':
        $baseUrl = "https://produto-dev.sgpam.com.br";
        break;

      default:
        $baseUrl = "https://produto.sgpam.com.br";
        break;
    }

     // Obter o idioma atual.
    $current_language = \Drupal::languageManager()->getCurrentLanguage();
    $language_code = $current_language->getId();

    $code = 'pt-br';
    if ($language_code != 'pt-br') {
      $code = 'es';
    }

    $url = $baseUrl.'/api/Applications';
    $params = array('language' => $code);
    $query = http_build_query($params);
    $request_url = $url . '?' . $query;
    $response = file_get_contents($request_url);
    $data = json_decode($response, true);
    return $data;
  }

  public function handleCtaUri($path) {
    if (!isset($path)) {
      return '#';
    }

    if(!str_contains($path, 'entity:')) {
      $path = str_replace('internal:','/', $path);
      return $path;
    }

    $languagecode = \Drupal::languageManager()->getCurrentLanguage()->getId();
    $default_languagecode = \Drupal::languageManager()->getDefaultLanguage()->getId();

    $prefix = '';

    if ($languagecode != $default_languagecode) {
      $prefix = '/ar';
    }


    $path = str_replace('entity:','/', $path);

    $alias_manager = \Drupal::service('path_alias.manager');

    $alias = $alias_manager->getAliasByPath($path);

    return $prefix.$alias;
  }

  public function renderForm($form_id) {
    $form = \Drupal::formBuilder()->getForm("Drupal\sacforms\Form\\".$form_id);

    return $form;
  }

  public function validateUrlPrefix($url) {

    $pattern = "/https:\/\/[^\s]+/";
    preg_match_all($pattern, $url, $matches);

    if(count($matches) < 0) {
      return $url;
    }

    return 'https://'.$url;
  }

  public function getJobs($url) {
    // Obter o XML da URL
    $xmlString = file_get_contents($url);

    if ($xmlString === FALSE) {
        die('Erro ao acessar o XML na URL fornecida.');
    }

    // Carregar o XML
    $xml = simplexml_load_string($xmlString, "SimpleXMLElement", LIBXML_NOCDATA);

    if ($xml === FALSE) {
        die('Erro ao carregar o XML.');
    }

    // Converter para JSON
    $json = json_encode($xml, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return json_decode($json, true);
  }

  public function normalizeFilter($bundle, $index) {
    $normalizedBundle = [];

    foreach ($bundle as $item) {
      if(!in_array(trim($item[$index]) ,$normalizedBundle)) {
        array_push($normalizedBundle, trim($item[$index]));
      }
    }

    return $normalizedBundle;
  }
}
