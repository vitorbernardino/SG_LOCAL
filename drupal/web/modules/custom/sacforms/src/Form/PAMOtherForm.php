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

class PAMOtherForm extends FormBase {

    public $countries = [];
    public $states = [];
    public $cities = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
      return 'pam_other_form';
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
          '#markup' => '<small class="otherAlert"></small>',
      ];

      $form['name_other'] = [
        '#type' => 'textfield',
        '#title' => t('Nome completo'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome Completo'),
        '#required' => TRUE,
      ];

      $form['company_other'] = [
        '#type' => 'textfield',
        '#title' => t('Nome da empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome da empresa'),
        '#required' => TRUE,
      ];

      $form['phone_other'] = [
        '#type' => 'textfield',
        '#title' => t('Telefone'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Telefone'),
        '#description_display' => 'invisible',
        '#placeholder' => '+99 (99) 99999-9999',
        '#required' => TRUE,
      ];

      $form['email_other'] = [
        '#type' => 'email',
        '#title' => t('E-mail'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('E-mail'),
        '#required' => TRUE,
      ];

      $form['market_other'] = [
        '#type' => 'select',
        '#title' => t('Mercado'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Saneamento público' => t('Saneamento público'),
            'Saneamento Privado' => t('Saneamento Privado'),
            'Indústria' => t('Indústria'),
            'Mineração' => t('Mineração'),
            'Irrigação' => t('Irrigação'),
            'Construção Civil' => t('Construção Civil'),
            'Predial e outros' => t('Predial e outros'),
        ),
        '#description' => t('Mercado'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
      ];

      $form['segment_other'] = [
        '#type' => 'select',
        '#title' => t('Segmento de atuação'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Projetista' => t('Projetista'),
            'Empreiteira' => t('Empreiteira'),
            'Saneamento público' => t('Saneamento público'),
            'Saneamento privado' => t('Saneamento privado'),
            'Indústria' => t('Indústria'),
            'Irrigação' => t('Irrigação'),
            'Construção civil' => t('Construção civil'),
            'Predial e mineração' => t('Predial e mineração'),
        ),
        '#description' => t('Segmento de atuação'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
      ];

      $form['acting_other'] = [
        '#type' => 'select',
        '#title' => t('Atuação'),
        '#title_display' => 'before',
        '#options' => array(
            'Saneamento Público' => t('Saneamento Público'),
            'Saneamento Privado' => t('Saneamento Privado'),
            'Industria' => t('Industria'),
            'Mineração' => t('Mineração'),
            'Outros' => t('Outros'),
        ),
        '#description' => t('Segmento'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
        '#states' => [
          'visible' => [
            ':input[name="segment_other"]' => ['value' => 'Projetista'],
          ],
        ],
      ];

      $form['message_other'] = [
          '#type' => 'textarea',
          '#title' => t('Mensagem'),
          '#title_display' => 'before',
          '#description' => t('Mensagem'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Escreva sua dúvida aqui.'),
          '#required' => TRUE,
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

      $form['#theme'] = 'pam_other_forms';
      $form['#prefix'] = '<span id="form-wrapper">';
      $form['#suffix'] = '</span>';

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

        $errorCount = 0;

        $name = $form_state->getValue('name_other');

        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="name_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_other"]', 'O campo Nome completo é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="name_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_other"]', ''));
        }

        $company = $form_state->getValue('company_other');

        if($company == '' || strlen($company) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="company_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_other"]', 'O campo Nome da empresa é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="company_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_other"]', ''));
        }

        $phone = $form_state->getValue('phone_other');

        if($phone == '' || strlen($phone) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_other"]', 'O campo Telefone é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_other"]', ''));
        }


        $email = $form_state->getValue('email_other');

        if($email == '' || strlen($email) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="email_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_other"]', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="email_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_other"]', ''));
        }


        $market = $form_state->getValue('market_other');

        if($market == '' || strlen($market) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="market_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_other"]', 'O campo Mercado é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="market_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_other"]', ''));
        }


        $segment = $form_state->getValue('segment_other');

        if($segment == '' || strlen($segment) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_other"]', 'O campo Segmento de atuação é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_other"]', ''));
        }

        $acting = $form_state->getValue('acting_other');

        if($segment == 'Projetista' && ($acting == '' || strlen($acting) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_other"]','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_other"]', 'O campo Atuação é obrigatório'));
          $errorCount++;
        } else {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_other"]','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_other"]', ''));
        }

        $message = $form_state->getValue('message_other');

        if($message == '' || strlen($message) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="message_other"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="message_other"]', 'O campo Mensagem é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="message_other"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="message_other"]', ''));
        }



        if($errorCount > 0) {
          $ajax_response->addCommand(new HtmlCommand('.otherAlert', t('Existem erros no preenchimento dos campos')));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }

        try {

          $this->messenger()->deleteByType('error');

          $uid = \Drupal::currentUser()->id();
          $nid = $form_state->getValue('nid');
          $current_time = \Drupal::time()->getRequestTime();

          $query = \Drupal::database()->insert('pamothersform');

          $query->fields([
              'uid', 'nid', 'name', 'company_name', 'phone', 'email', 'market', 'segment', 'message', 'acting', 'created'
          ]);

          $query->values([
              $uid, $nid, $name, $company, $phone, $email, $market, $segment, $message, $acting, $current_time
          ]);

          $query->execute();

          $form['name_other']['#value'] = '';
          $form['company_other']['#value'] = '';
          $form['phone_other']['#value'] = '';
          $form['email_other']['#value'] = '';
          $form['market_other']['#value'] = '';
          $form['segment_other']['#value'] = '';
          $form['acting_other']['#value'] = '';
          $form['message_other']['#value'] = '';

          $form_state->setRebuild(TRUE);
          $ajax_response->addCommand(new ReplaceCommand('#form-wrapper', $form));
          $ajax_response->addCommand(new HtmlCommand('.otherAlert', t('Obrigado @entry por seu contato!', ['@entry' => $name])));

          $to = \Drupal::config('system.site')->get('mail');

          $emailMessage = "
            Dados Enviados do formulário de contato OUTROS <br/>
            Nome Completo: {$name}<br/>
            Nome da Empresa: {$company}<br/>
            Telefone: {$phone}<br/>
            E-mail: {$email}<br/>
            Mercado: {$market}<br/>
            Segmentação: {$segment}<br/>
            Atuação: {$acting}<br/>
            Mensagem: {$message}<br/>
          ";

          $this->sendEmail($to, $emailMessage);

          return $ajax_response;

        } catch (\Exception $e) {
          $ajax_response->addCommand(new HtmlCommand('.otherAlert', 'Falha ao realizar a inscrição!'));
          return $ajax_response;
        }
    }

    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'sacforms';
      $key = 'sac_other_form_submission';
      $params['message'] = $message;
      $langcode = \Drupal::currentUser()->getPreferredLangcode();
      $send = TRUE;

      // Get the mail manager service.
      $mailManager = \Drupal::service('plugin.manager.mail');

      // Send the email.
      $result = $mailManager->mail($module, $key, $to, $langcode, $params, NULL, $send);

      return $result['result'];
    }
}
