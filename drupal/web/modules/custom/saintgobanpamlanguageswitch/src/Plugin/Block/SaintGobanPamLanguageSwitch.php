<?php 

namespace Drupal\saintgobanpamlanguageswitch\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

#[Block(
  id: 'saintgobanpamlanguageswitch_block',
  admin_label: new TranslatableMarkup('SaintGoban Language Switch'),
  category: new TranslatableMarkup('Bloco de troca de idioma'),
)]
class SaintGobanPamLanguageSwitch extends BlockBase {

 /**
  * {@inheritdoc}
  */
  public function defaultConfiguration() {
    return ['label_display' => FALSE];
  }

  public function build() {
    // Gets a list of all directories in /sites.
    $sites = glob(DRUPAL_ROOT . '/sites/*', GLOB_ONLYDIR);
    // Strips the absolute path except for the last name.
    $sites = array_map('basename', $sites);
    // Removes the 'all' folder.
    $sites = array_diff($sites, array('all'));    

    $current = array_map(function ($slice) {
        if($slice == 'default') {
          $slice = 'pt-br';
        }
        return $slice;
    }, explode("/", \Drupal\Core\DrupalKernel::findSitePath(\Drupal::request())));

    $renderable = [
      '#theme' => 'saintgobanpamlanguageswitch',
      '#attached' => array(
        'library' => array('saintgobanpamlanguageswitch/saintgobanpamlanguageswitch'),
      ),
      '#multisites' => array(
        "current" => end($current),
        "instances" => array_map(function ($site) {
            if($site == 'default') {
              $site = 'pt-br';
            }

            return $site;
        }, $sites)
      ),
      '#languages' => array(
        'codes' => \Drupal::languageManager()->getLanguages(),
        'current' => \Drupal::languageManager()->getCurrentLanguage()
      )
    ];

    return $renderable;
  }
}