<?php

namespace Drupal\pamacademyform\Form;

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
    $form['username'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Username'),
      '#description' => $this->t('Filter by Username'),
      '#size' => 20,
      '#maxlength' => 64,
      '#default_value' => !empty($query['username']) ? $query['username'] : '',
    ];

    // Campo para filtrar pelo módulo.
    $form['module'] = [
      '#type' => 'textfield',
      '#title' => $this->t('PAM Module'),
      '#description' => $this->t('Filter by PAM Module'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['module']) ? $query['module'] : '',
    ];

    // Campo para filtrar pelo e-mail.
    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('E-mail'),
      '#description' => $this->t('Filter by E-mail'),
      '#size' => 20,
      '#maxlength' => 128,
      '#default_value' => !empty($query['email']) ? $query['email'] : '',
    ];

    $form['limite'] = [
      '#type' => 'number',
      '#title' => $this->t('Limit'),
      '#min' => 1,
      '#description' => $this->t('Max items to show'),
      '#default_value' => isset($query['limite']) && $query['limite'] !== '' ? $query['limite'] : 10,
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
    $form_state->setRedirect('pamacademyform.reports', [
      'username' => $form_state->getValue('username'),
      'module' => $form_state->getValue('module'),
      'email' => $form_state->getValue('email'),
      'limite' => $form_state->getValue('limite'),
    ]);
  }

}
