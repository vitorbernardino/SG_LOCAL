<?php

namespace Drupal\pamservicerequest\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Class ReportFilterForm.
 *
 * Formulário para coletar filtros de relatórios.
 */
class ReportFilterForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'report_filter_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {

    $query = \Drupal::request()->query->all();
    // Campo para filtrar pelo nome de usuário.
    $form['start'] = [
      '#type' => 'date',
      '#title' => $this->t('Start Date'),
      '#description' => $this->t('Filter by start date'),
      '#size' => 20,
      '#maxlength' => 64,
      '#default_value' => !empty($query['start']) ? $query['start'] : '',
    ];

    $form['end'] = [
      '#type' => 'date',
      '#title' => $this->t('End Date'),
      '#description' => $this->t('Filter by end date'),
      '#size' => 20,
      '#maxlength' => 64,
      '#default_value' => !empty($query['end']) ? $query['end'] : '',
    ];

    // Campo para filtrar pelo módulo.
    $form['country'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Country'),
      '#description' => $this->t('Filter by Country'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['country']) ? $query['country'] : '',
    ];

    // Campo para filtrar pelo e-mail.
    $form['company_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Company'),
      '#description' => $this->t('Filter by Company'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['company_name']) ? $query['company_name'] : '',
    ];

    $form['segment'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Segment'),
      '#description' => $this->t('Filter by Segment'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['segment']) ? $query['segment'] : '',
    ];

    $form['acting'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Acting'),
      '#description' => $this->t('Filter by Acting'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['acting']) ? $query['acting'] : '',
    ];

    $form['limite'] = [
      '#type' => 'number',
      '#title' => $this->t('Limit'),
      '#min' => 1,
      '#description' => $this->t('Max items to show'),
      '#default_value' => !empty($query['limite']) && $query['limite'] != '' ? $query['limite'] : 10,
    ];

    // Botão de submissão.
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Apply Filter'),
      '#button_type' => 'primary',
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Redirecionar para a página do relatório com os parâmetros do filtro.
    $form_state->setRedirect('pamservicerequest.reports', [
      'start' => $form_state->getValue('start'),
      'end' => $form_state->getValue('end'),
      'country' => $form_state->getValue('country'),
      'company_name' => $form_state->getValue('company_name'),
      'segment' => $form_state->getValue('segment'),
      'acting' => $form_state->getValue('acting'),
      'limite' => $form_state->getValue('limite'),
    ]);
  }

}
