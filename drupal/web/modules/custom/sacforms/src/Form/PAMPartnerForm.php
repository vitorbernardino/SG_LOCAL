<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\sacforms\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\ReplaceCommand;

class PAMPartnerForm extends FormBase {

    public $countries = [];
    public $states = [];
    public $cities = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
      return 'pam_partner_form';
    }


    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {

      $node = \Drupal::routeMatch()->getParameter('node');

      if($node){
        $nid = $node->id();
      } else {
        $nid = 0;
      }

      $form['#attached']['library'] = [
            'sacforms/sacforms'
        ];


      $form['element'] = [
          '#type' => 'markup',
          '#markup' => '<small class="partnerMessage"></small>',
      ];

      $form['name'] = [
        '#type' => 'textfield',
        '#title' => t('Nome completo'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome Completo'),
        '#required' => TRUE,
      ];

      $form['company'] = [
        '#type' => 'textfield',
        '#title' => t('Nome da empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome da empresa'),
        '#required' => TRUE,
      ];

      $form['phone'] = [
        '#type' => 'textfield',
        '#title' => t('Telefone para contato'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Telefone'),
        '#description_display' => 'invisible',
        '#placeholder' => '+99 (99) 99999-9999',
        '#required' => TRUE,
      ];

      $form['email'] = [
        '#type' => 'email',
        '#title' => t('E-mail comercial'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('E-mail'),
        '#required' => TRUE,
      ];

      $form['cnpj'] = [
        '#type' => 'textfield',
        '#title' => t('CNPJ da empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('CNPJ da empresa'),
        '#description_display' => 'invisible',
        '#placeholder' => t('000 000 0000-00'),
        '#required' => TRUE,
      ];

      $form['role'] = [
        '#type' => 'textfield',
        '#title' => t('Cargo'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Cargo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Digite seu cargo'),
        '#required' => TRUE,
      ];

      $form['cep'] = [
        '#type' => 'textfield',
        '#title' => t('CEP'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('CEP'),
        '#description_display' => 'invisible',
        '#placeholder' => t('00000-000'),
        '#required' => TRUE,
      ];

      $form['interest'] = [
        '#type' => 'select',
        '#title' => t('Qual Interesse'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Distribuição' => t('Distribuição'),
            'Revenda' => t('Revenda'),
            'Outras Parcerias' => t('Outras Parcerias'),
        ),
        '#description' => t('Qual Interesse'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
      ];

      $form['message'] = [
          '#type' => 'textarea',
          '#title' => t('Mensagem'),
          '#title_display' => 'before',
          '#description' => t('Mensagem'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Descreva os produtos e/ou serviços de interesse e o motivo.'),
          '#required' => FALSE,
      ];

      $form['subject'] = [
        '#type' => 'hidden',
        '#wrapper_attributes' => ['id' => ['subject-field']],
      ];

      $form['nid'] = [
        '#type' => 'hidden',
        '#value' => $nid,
      ];

      $form['actions'] = [
          '#type' => 'button',
          '#value' => t('Enviar'),
          '#ajax' => [
              'callback' => '::submitFormData'
          ]
      ];

      $form['#theme'] = 'pam_partner_forms';

      return $form;
    }

    public function validateForm(array &$form, FormStateInterface $form_state)
    {

    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {

    }

    public function submitFormData(array &$form, FormStateInterface $form_state)
    {
        $ajax_response = new AjaxResponse();

        $name = $form_state->getValue('name');

        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-name','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-name-error', 'O campo Nome completo é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-name','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-name-error', ''));
        }

        $company = $form_state->getValue('company');

        if($company == '' || strlen($company) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-company','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-company-error', 'O campo Nome da empresa é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-company','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-company-error', ''));
        }

        $phone = $form_state->getValue('phone');

        if($phone == '' || strlen($phone) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-phone','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-phone-error', 'O campo Telefone é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-phone','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-phone-error', ''));
        }


        $email = $form_state->getValue('email');

        if($email == '' || strlen($email) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-email','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-email-error', 'O campo E-mail é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-email','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-email-error', ''));
        }


        $cnpj = $form_state->getValue('cnpj');

        if($cnpj == '' || strlen($cnpj) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-cnpj','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-cnpj-error', 'O campo CNPJ é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-cnpj','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-cnpj-error', ''));
        }


        $role = $form_state->getValue('role');

        if($role == '' || strlen($role) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-role','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-role-error', 'O campo Cargo é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-role','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-role-error', ''));
        }

        $cep = $form_state->getValue('cep');

        if($cep == '' || strlen($cep) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-cep','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-cep-error', 'O campo CEP é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-cep','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-cep-error', ''));
        }

        $interest = $form_state->getValue('interest');

        if($interest == '' || strlen($interest) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-interest','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-interest-error', 'O campo Qual Interesse é obrigatório'));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-interest','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-interest-error', ''));
        }

        $subject = $form_state->getValue('subject');

        if($subject == '' || strlen($subject) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-subject','addClass', ['is-invalid']));
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-subject','removeClass', ['is-invalid']));
        }

        $message = $form_state->getValue('message');


        $hasError = $this->messenger()->messagesByType('error');

        if(count($hasError) > 0) {
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }


        try {
          $this->messenger()->deleteByType('error');

          $uid = \Drupal::currentUser()->id();
          $nid = $form_state->getValue('nid');
          $current_time = \Drupal::time()->getRequestTime();

          $query = \Drupal::database()->insert('pampartnerform');

          $query->fields([
              'uid', 'nid', 'name', 'company_name', 'phone', 'email', 'cnpj', 'role', 'cep',  'interest', 'message', 'subject', 'created'
          ]);

          $query->values([
              $uid, $nid, $name, $company, $phone, $email, $cnpj, $role, $cep, $interest, $message, $subject, $current_time
          ]);

          $query->execute();

          $to = $this->validateRecipient($subject);

          $emailMessage = "
            Dados Enviados do formulário de contato Dúvidas <br/>
            Assunto: {$subject}<br/>
            Nome Completo: {$name}<br/>
            Nome da Empresa: {$company}<br/>
            Telefone: {$phone}<br/>
            E-mail Comercial: {$email}<br/>
            CNPJ: {$cnpj}<br/>
            Cargo: {$role}<br/>
            CEP: {$cep}<br/>
            Qual Interesse: {$interest}<br/>
            Mensagem: {$message}<br/>
          ";

          $this->sendEmail($to, $emailMessage);


          $ajax_response->addCommand(new InvokeCommand('#pam-partner-form','trigger', ['reset']));
          $ajax_response->addCommand(new HtmlCommand('.partnerMessage', t('Obrigado @entry por seu interesse em nossa parceria!!', ['@entry' => $name])));
          return $ajax_response;

        } catch (\Exception $e) {
          $ajax_response->addCommand(new HtmlCommand('.partnerMessage', 'Falha ao realizar a inscrição!'));
          return $ajax_response;
        }
    }

    public function validateRecipient($subject) {
      $to = [\Drupal::config('system.site')->get('mail')];

      if ($subject == 'Distribuidor') {
        $to = ['samoel.montoia@saint-gobain.com','taina.carvalho@saint-gobain.com'];
        return $to;
      }

      if ($subject == 'Representante') {
        $to = ['alexandre.rodrigues@saint-gobain.com'];
        return $to;
      }

      if ($subject == 'Revendedor') {
        $to = ['nubia.oliveira@saint-gobain.com','lauriana.santos@saint-gobain.com'];
        return $to;
      }

      return $to;
    }

    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'sacforms';
      $key = 'sac_partner_form_submission';
      $params['message'] = $message;
      $langcode = \Drupal::currentUser()->getPreferredLangcode();
      $send = TRUE;

      // Get the mail manager service.
      $mailManager = \Drupal::service('plugin.manager.mail');

      // Send the email.
      foreach ($to as $address) {
        $result = $mailManager->mail($module, $key, $address, $langcode, $params, NULL, $send);
      }

      return $result['result'];
    }
}
