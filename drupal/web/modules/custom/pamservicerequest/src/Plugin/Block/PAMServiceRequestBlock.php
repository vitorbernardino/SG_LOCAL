<?php

/**
 * @file
 */

 namespace Drupal\pamservicerequest\Plugin\Block;

 use Drupal\Core\Block\Attribute\Block;
 use Drupal\Core\Block\BlockBase;
 use Drupal\Core\StringTranslation\TranslatableMarkup;
 use Drupal\Core\Session\AccountInterface;
 use Drupal\Core\Access\AccessResult;

#[Block(
  id: 'pamservicerequest_block',
  admin_label: new TranslatableMarkup('PAM Service Request Block'),
)]
 class PAMServiceRequestBlock extends BlockBase {
    /**
     * {@inheritdoc}
     */
    public function build() {
        return \Drupal::formBuilder()->getForm('Drupal\pamservicerequest\Form\PAMServiceRequestForm');
    }

    /**
     * {@inheritdoc}
     */
    public function blockAccess(AccountInterface $account) {
        $node = \Drupal::routeMatch()->getParameter('node');

        if (!(is_null($node))) {
            return AccessResult::allowedIfHasPermission($account, 'view pamservicerequest');
        }

        return AccessResult::forbidden();
    }
 }
