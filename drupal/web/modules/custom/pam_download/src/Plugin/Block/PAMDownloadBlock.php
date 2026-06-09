<?php

/**
 * @file
 */

 namespace Drupal\pam_download\Plugin\Block;

 use Drupal\Core\Block\Attribute\Block;
 use Drupal\Core\Block\BlockBase;
 use Drupal\Core\StringTranslation\TranslatableMarkup;
 use Drupal\Core\Session\AccountInterface;
 use Drupal\Core\Access\AccessResult;

#[Block(
  id: 'pam_download_block',
  admin_label: new TranslatableMarkup('PAM Download Block'),
)]
 class PAMDownloadBlock extends BlockBase {
    /**
     * {@inheritdoc}
     */
    public function build() {
        return \Drupal::formBuilder()->getForm('Drupal\pam_download\Form\PAMDownloadForm');
    }

    /**
     * {@inheritdoc}
     */
    public function blockAccess(AccountInterface $account) {
        return AccessResult::allowedIfHasPermission($account, 'view pam_download');
    }
 }
