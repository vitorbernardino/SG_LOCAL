<?php

/**
 * @file
 */

 namespace Drupal\pamcomplaint\Plugin\Block;

 use Drupal\Core\Block\Attribute\Block;
 use Drupal\Core\Block\BlockBase;
 use Drupal\Core\StringTranslation\TranslatableMarkup;
 use Drupal\Core\Session\AccountInterface;
 use Drupal\Core\Access\AccessResult;

#[Block(
  id: 'pamcomplaint_block',
  admin_label: new TranslatableMarkup('PAM Complaint Block'),
)]
 class PAMComplaintBlock extends BlockBase {
    /**
     * {@inheritdoc}
     */
    public function build() {
        return \Drupal::formBuilder()->getForm('Drupal\pamcomplaint\Form\PAMComplaintForm');
    }

    /**
     * {@inheritdoc}
     */
    public function blockAccess(AccountInterface $account) {
        $node = \Drupal::routeMatch()->getParameter('node');

        if (!(is_null($node))) {
            return AccessResult::allowedIfHasPermission($account, 'view pamcomplaint');
        }

        return AccessResult::forbidden();
    }
 }
