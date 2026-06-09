<?php

namespace Drupal\sacforms\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Class ReportFilterForm.
 *
 * Formulário para coletar filtros de relatórios.
 */
class PartnerReportFilterForm extends FormBase {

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
    $form['company_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Company'),
      '#description' => $this->t('Filter by Company'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['company_name']) ? $query['company_name'] : '',
    ];

    $form['cnpj'] = [
      '#type' => 'textfield',
      '#title' => $this->t('CNPJ'),
      '#description' => $this->t('Filter by CNPJ'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['cnpj']) ? $query['cnpj'] : '',
    ];

    $form['interest'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Interest'),
      '#description' => $this->t('Filter by Interest'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['interest']) ? $query['interest'] : '',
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
    $form_state->setRedirect('sacformspartner.reports', [
      'start' => $form_state->getValue('start'),
      'end' => $form_state->getValue('end'),
      'company_name' => $form_state->getValue('company_name'),
      'cnpj' => $form_state->getValue('cnpj'),
      'interest' => $form_state->getValue('interest'),
      'limite' => $form_state->getValue('limite'),
    ]);
  }

}
