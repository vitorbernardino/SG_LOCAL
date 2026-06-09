<?php

namespace Drupal\migrate_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;
use Drupal\path_alias\Entity\PathAlias;
use Drupal\taxonomy\Entity\Term;
use Symfony\Component\HttpFoundation\Response;

class CustomInsertController extends ControllerBase {
  public function insertNode($content) {
    // Create a new node object
    $results = $this->getOldData($content);

    dump($results);

    if ($content === 'localizacoes') {
      return $this->importLocations($results);
    }

    if ($content === 'artigos') {
      return $this->importArticles($results);
    }

    if ($content === 'cases') {
      return $this->importCases($results);
    }

    return new Response('Tipo de conteúdo não suportado');
  }

  public function getOldData($content) {
    $pdo = $this->connect();
    $query = $this->chooseQuery($content);
    $stmt = $pdo->query($query);
    return $stmt->fetchAll();
  }

  public function importLocations($results) {
    try {

      foreach ($results as $item) {

        $providedObject = [];
        $providedObject['type'] = 'localizacoes';
        $providedObject['title'] = $item['title'];

        if ($item['responsavel']) {
          $providedObject['field_responsavel'] = $item['responsavel'];
        }

        if ($item['titulo_banner']) {
          $providedObject['field_titulo_do_fundo'] = $item['titulo_banner'];
        }

        if ($item['subtitulo']) {
          $providedObject['field_subtitulo'] = $item['subtitulo'];
        }

        if ($item['pais']) {
          $providedObject['field_pais'] = [
            'target_id' => $this->getTerm($item['pais'], 'pais')
          ];
        }
        if ($item['estado']) {
          $providedObject['field_estado'] = [
            'target_id' =>  $this->getTerm($item['estado'], 'estado')
          ];
        }

        if ($item['cidade']) {
          $providedObject['field_cidade'] = [
            'target_id' =>  $this->getTerm($item['cidade'], 'cidade')
          ];
        }

        if ($item['tipo']) {
          $providedObject['field_tipo'] = [
            'target_id' =>  $this->getTerm($item['tipo'], 'tipo_localizacao')
          ];
        }

        if ($item['cep']) {
          $providedObject['field_cep'] = $item['cep'];
        }

        if ($item['endereco']) {
          $providedObject['field_endereco'] = $item['endereco'];
        }

        if ($item['telefone']) {
          $providedObject['field_telefone'] = $item['telefone'];
        }

        if ($item['fax']) {
          $providedObject['field_fax'] = $item['fax'];
        }

        if ($item['email']) {
          $providedObject['field_email'] = $item['email'];
        }

        if ($item['site']) {
          $providedObject['field_site'] = $item['site'];
        }

        if ($item['latitude']) {
          $providedObject['field_latitude'] = $item['latitude'];
        }

        if ($item['longitude']) {
          $providedObject['field_longitude'] = $item['longitude'];
        }
        $node = Node::create($providedObject);

        //Save the node
        $node->save();
      }

      return  new Response('Sucesso ao importar localizações');

    } catch (\PDOException $e) {
        return new Response('Erro ao importar localizações');
    }
  }


  public function importCases($results) {
    try {

      foreach ($results as $item) {
        $providedObject = [];
        $providedObject['type'] = 'cases';
        $providedObject['title'] = $item['title'];
        $tags = explode(',', $item['tag']);
        $normalizedTags = [];
        foreach ($tags as $tag) {
          $normalizedTags[] = ['target_id' => $this->getTerm($tag, 'tags')];
        }
        $providedObject['field_tags'] = $normalizedTags;
        $providedObject['body'] = [
          'value' => $item['body'],
          'summary' => $item['resumo'],
          'format' => 'full_html',
        ];
        $providedObject['field_local'] = $item['local_value'];

        $node = Node::create($providedObject);
        $node->save();

        $url_alias = $item['url'];

        PathAlias::create([
          'path' => "\/node\/" . $node->id(),
          'alias' => $url_alias,
          'langcode' => 'pt-br',
        ])->save();
      }

      return  new Response('Sucesso ao importar cases');

    } catch (\PDOException $e) {
        return new Response('Erro ao importar cases');
    }
  }

  public function importArticles($results) {
    try {

      foreach ($results as $item) {
        $providedObject = [];
        $providedObject['type'] = 'article';
        $providedObject['title'] = $item['title'];
        $providedObject['field_resumo_do_artigo'] = $item['resumo'];
        $providedObject['field_author_name'] = $item['autor'];
        $tags = explode(',', $item['tag']);
        $normalizedTags = [];
        foreach ($tags as $tag) {
          $normalizedTags[] = ['target_id' => $this->getTerm($tag, 'tags')];
        }
        $providedObject['field_tags'] = $normalizedTags;
        $providedObject['body'] = [
          'value' => $item['body'],
          'format' => 'basic_html',
        ];

        $node = Node::create($providedObject);
        $node->save();

        $url_alias = $item['url'];

        PathAlias::create([
          'path' => "\/node\/" . $node->id(),
          'alias' => $url_alias,
          'langcode' => 'pt-br',
        ])->save();
      }

      return  new Response('Sucesso ao importar artigos');

    } catch (\PDOException $e) {
        return new Response('Erro ao importar artigos');
    }
  }

  public function chooseQuery($type) {
    switch ($type) {
      case 'localizacoes':
      default:
        $query = "
                select n.nid, n.title, fdftdf.field_titulo_do_fundo_value as titulo_banner, fdfs.field_subtitulo_value as subtitulo,
                ttd.name as tipo, fdfr.field_responsavel_value as responsavel, ttdp.name as pais, ttde.name as estado,
                ttdc.name as cidade, fdfc2.field_cep_value as cep, fdfe2.field_endereco_value as endereco,
                fdft.field_telefone_value as telefone, fdff.field_fax_value as fax, fdfe3.field_email_value as email,
                fdfs2.field_site_value as site, fdfl.field_latitude_value as latitude, fdfl2.field_longitude_value as longitude
                from node n
                left join field_data_field_tipo t on t.entity_id =  n.nid
                left join taxonomy_term_data ttd on ttd.tid =  t.field_tipo_tid
                left join field_data_field_responsavel fdfr on fdfr.entity_id =  n.nid
                left join field_data_field_titulo_do_fundo fdftdf on fdftdf.entity_id =  n.nid
                left join field_data_field_subtitulo fdfs on fdfs.entity_id =  n.nid
                left join field_data_field_pais fdfp on fdfp.entity_id =  n.nid
                left join taxonomy_term_data ttdp on ttdp.tid =  fdfp.field_pais_tid
                left join field_data_field_estado fdfe on fdfe.entity_id =  n.nid
                left join taxonomy_term_data ttde on ttde.tid =  fdfe.field_estado_tid
                left join field_data_field_cidade fdfc on fdfc.entity_id =  n.nid
                left join taxonomy_term_data ttdc on ttdc.tid =  fdfc.field_cidade_tid
                left join field_data_field_cep fdfc2 on fdfc2.entity_id =  n.nid
                left join field_data_field_endereco fdfe2 on fdfe2.entity_id =  n.nid
                left join field_data_field_telefone fdft on fdft.entity_id =  n.nid
                left join field_data_field_fax fdff on fdff.entity_id =  n.nid
                left join field_data_field_email fdfe3 on fdfe3.entity_id =  n.nid
                left join field_data_field_site fdfs2 on fdfs2.entity_id =  n.nid
                left join field_data_field_latitude fdfl on fdfl.entity_id =  n.nid
                left join field_data_field_longitude fdfl2 on fdfl2.entity_id =  n.nid
                where n.type = 'localizacoes' and n.status = 1 and n.language = 'pt-br'
                and created >= UNIX_TIMESTAMP('2021-12-03 00:00:00')
              ";
        break;

      case 'artigos':
        $query = "
                select n.nid, n.title, fdfla.field_latam_artigo_value as is_latam, fdfd.field_detalhes_value as resumo, frft.field_titulo_value as autor,
                fdfi.field_imagem_fid as author_mage, fdfidc.field_imagem_de_capa_fid as cover, GROUP_CONCAT(ttd.name separator ', ') as tag,
                fdfd2.field_downloads_nid as download, fdb.body_value as body, ua.alias as url
                from node n
                left join field_data_field_latam_artigo fdfla on fdfla.entity_id =  n.nid
                left join field_data_field_detalhes fdfd on fdfd.entity_id =  n.nid
                left join field_revision_field_titulo frft on frft.entity_id =  n.nid
                left join field_data_field_imagem fdfi on fdfi.entity_id =  n.nid
                left join field_data_field_imagem_de_capa fdfidc on fdfidc.entity_id =  n.nid
                left join field_data_field_tags fdft on fdft.entity_id =  n.nid
                left join taxonomy_term_data ttd on ttd.tid =  fdft.field_tags_tid
                left join field_data_field_downloads fdfd2 on fdfd2.entity_id =  n.nid
                left join field_data_body fdb on fdb.entity_id =  n.nid
                left join url_alias ua on ua.source = concat('node/',n.nid)
                where n.type = 'blog' and n.status = 1 and n.language = 'pt-br'
                and created >= UNIX_TIMESTAMP('2021-12-03 00:00:00')
                GROUP BY n.nid, n.title, is_latam, resumo, autor, author_mage, cover, download, body, url
              ";
        break;
      case 'cases':
        $query = "
                select n.nid , n.title, fdftc.field_tipo_case_value as case_type, fdfo.field_ordem_value as ordem, fdfc.field_cargo_value as cargo,
                ttdc.name as origin, fdfl.field_local_value as local_value, fdfctt.field_conteudo_value as body, fdfctt.field_conteudo_summary as summary,
                ua.alias as url, GROUP_CONCAT(ttdctg.name separator ', ') as tag, fdfv.field_video_value as video, fdfr.field_resumo_value as resumo
                from node n
                left join field_data_field_tipo_case fdftc on fdftc.entity_id = n.nid
                left join field_data_field_ordem fdfo on fdfo.entity_id = n.nid
                left join field_data_field_cargo fdfc on fdfc.entity_id = n.nid
                left join field_data_field_area_origem fdfao on fdfao.entity_id = n.nid
                left join taxonomy_term_data ttdc on ttdc.tid =  fdfao.field_area_origem_tid
                left join field_data_field_local fdfl on fdfl.entity_id = n.nid
                left join field_data_field_conteudo fdfc2 on fdfc2.entity_id = n.nid
                left join url_alias ua on ua.source = concat('node/',n.nid)
                left join field_data_field_conteudo fdfctt on fdfctt.entity_id = n.nid
                left join field_data_field_tags fdft on fdft.entity_id = n.nid
                left join taxonomy_term_data ttdctg on ttdctg.tid =  fdft.field_tags_tid
                left join field_data_field_video fdfv on fdfv.entity_id = n.nid
                left join field_data_field_resumo fdfr on fdfr.entity_id = n.nid
                where n.type = 'cases_depoimentos' and n.status = 1 and n.language = 'pt-br' and fdftc.field_tipo_case_value = 2
                and created >= UNIX_TIMESTAMP('2021-12-03 00:00:00')
                GROUP BY n.nid, n.title, case_type, ordem, cargo, origin, local_value, body, summary, url, video, resumo
              ";
        break;
    }
    return $query;
  }

  public function getTerm($term_name, $vocabulary_id) {

    $storage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');

    $term = $storage->loadByProperties([
      'name' => $term_name,
      'vid' => $vocabulary_id,
    ]);

    if (empty($term)) {
      $term = Term::create([
        'vid' => $vocabulary_id,
        'name' => $term_name,
      ]);
      $term->save();
    } else {
      $term = reset($term); // Get the first term found.
    }

    return  $term->id();
  }

  public function connect() {
    $host = getenv('MIGRATE_DB_HOST');
    $db = getenv('MIGRATE_DB_NAME');
    $user = getenv('MIGRATE_DB_USER');
    $pass = getenv('MIGRATE_DB_PASS');
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset"; // Data Source Name (DSN)
    $options = [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
      return  new \PDO($dsn, $user, $pass, $options);

    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
  }

  public function removeNode($nid) {
    $node = Node::load($nid);
    if ($node) {
      $node->delete();
      return new Response('Node with ID ' . $nid . ' has been deleted.');
    } else {
      return new Response('Node with ID ' . $nid . ' not found.');
    }
  }
}
