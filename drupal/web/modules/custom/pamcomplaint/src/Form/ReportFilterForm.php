<?php

namespace Drupal\pamcomplaint\Form;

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
    $form['type'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Tipo'),
      '#description' => $this->t('Filter by type'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['type']) ? $query['type'] : '',
    ];

    // Campo para filtrar pelo e-mail.
    $form['protocol'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Protocol'),
      '#description' => $this->t('Filter by Protocol'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['protocol']) ? $query['protocol'] : '',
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
    $form_state->setRedirect('pamcomplaint.reports', [
      'start' => $form_state->getValue('start'),
      'end' => $form_state->getValue('end'),
      'type' => $form_state->getValue('type'),
      'protocol' => $form_state->getValue('protocol'),
      'limite' => $form_state->getValue('limite'),
    ]);
  }

}
