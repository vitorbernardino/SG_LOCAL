<?php

namespace Drupal\saintgobanpamnewsletter\Plugin\Block;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\file\Entity\File;

#[Block(
  id: 'saintgobanpamnewsletter_block',
  admin_label: new TranslatableMarkup('SaintGoban Newsletter'),
  category: new TranslatableMarkup('Newsletter'),
)]
class SaintGobanPamNewsletter extends BlockBase
{

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration()
  {
    return ['label_display' => FALSE];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $formState)
  {
    $form['titulo'] = array(
        '#type' => 'textfield',
        '#title' => t('Titulo'),
        '#description' => t('Titulo exibido no bloco'),
        '#default_value' => isset($this->configuration['titulo']) ? $this->configuration['titulo'] : '',
    );

    $form['texto'] = array(
        '#type' => 'textarea',
        '#title' => t('Texto'),
        '#description' => t('Texto exibido no bloco'),
        '#default_value' => isset($this->configuration['texto']) ? $this->configuration['texto'] : '',
    );    

    $form['webform_id'] = array(
        '#type' => 'textfield',
        '#title' => t('Webform ID'),
        '#description' => t('ID do webform que será exibido'),
        '#default_value' => isset($this->configuration['webform_id']) ? $this->configuration['webform_id'] : '',
    );    

    $form['image'] = array(
      '#type' => 'managed_file',
      '#upload_location' => 'public://',
      '#title' => t('Image'),
      '#upload_validators' => [
        'FileExtension' => [
          'extensions' => 'jpg jpeg png gif',
        ],
      ],
      '#default_value' => isset($this->configuration['image']) ? $this->configuration['image'] : '',
      '#required' => false
    );

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $formState)
  {
    // Save image as permanent.
    $image = $formState->getValue('image');

    $this->configuration['titulo'] = $formState->getValue('titulo');
    $this->configuration['texto'] = $formState->getValue('texto'); 
    $this->configuration['webform_id'] = $formState->getValue('webform_id'); 

    if ($image != $this->configuration['image']) {
      if (!empty($image[0])) {
        $file = File::load($image[0]);
        $file->setPermanent();
        $file->save();
      }
    }

    // Save configurations.
    $this->configuration['image'] = $formState->getValue('image');
  }


  public function build()
  {
    $image = $this->configuration['image'];
    $file = File::load($image[0]);
    $webform = \Drupal::entityTypeManager()->getStorage('webform')->load($this->configuration['webform_id']);
    
    $build = [
      '#theme' => 'saintgobanpamnewsletter',
      '#attached' => array(
        'library' => array('saintgobanpamnewsletter/saintgobanpamnewsletter'),
      ),
      '#titulo' => $this->configuration['titulo'],
      '#texto' => $this->configuration['texto'],
      '#webform_id' => $this->configuration['webform_id'] && $webform ? $webform->getSubmissionForm() : null,
      '#image' => !empty($image[0]) && $file ? $file->createFileUrl() : null,      
    ];    

    return $build;
  }
}