<?php

/**
 * @file
 */

 namespace Drupal\pamacademyform\Plugin\Block;

 use Drupal\Core\Block\Attribute\Block;
 use Drupal\Core\Block\BlockBase;
 use Drupal\Core\StringTranslation\TranslatableMarkup;
 use Drupal\Core\Session\AccountInterface;
 use Drupal\Core\Access\AccessResult;

#[Block(
  id: 'pamacademy_block',
  admin_label: new TranslatableMarkup('PAM Academy Block'),
)]
 class PAMAcademyBlock extends BlockBase {
    /**
     * {@inheritdoc}
     */
    public function build() {
        // return [
        //     '#type' => 'markup',
        //     '#markup' => $this->t('PAM Academy Block'),
        // ];
        return \Drupal::formBuilder()->getForm('Drupal\pamacademyform\Form\PAMAcademyForm');
    }

    /**
     * {@inheritdoc}
     */
    public function blockAccess(AccountInterface $account) {
        $node = \Drupal::routeMatch()->getParameter('node');

        if (!(is_null($node))) {
            return AccessResult::allowedIfHasPermission($account, 'view pamacademyform');
        }

        return AccessResult::forbidden();
    }
 }