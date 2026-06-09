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

class PAMSacForm extends FormBase {

    public $countries = [];
    public $states = [];
    public $cities = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
      return 'pam_sac_form';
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
          '#markup' => '<small class="sacAlert"></small>',
      ];

      $form['name_sac'] = [
        '#type' => 'textfield',
        '#title' => t('Nome completo'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome Completo'),
        '#required' => TRUE,
      ];

      $form['company_sac'] = [
        '#type' => 'textfield',
        '#title' => t('Nome da empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome da empresa'),
        '#required' => TRUE,
      ];

      $form['phone_sac'] = [
        '#type' => 'textfield',
        '#title' => t('Telefone'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Telefone'),
        '#description_display' => 'invisible',
        '#placeholder' => '+99 (99) 99999-9999',
        '#required' => TRUE,
      ];

      $form['email_sac'] = [
        '#type' => 'email',
        '#title' => t('E-mail'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('E-mail'),
        '#required' => TRUE,
      ];

      $form['market_sac'] = [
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

      $form['segment_sac'] = [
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

      $form['acting_sac'] = [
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
            ':input[name="segment_sac"]' => ['value' => 'Projetista'],
          ],
        ],
      ];

      $form['type_sac'] = [
          '#type' => 'radios',
          '#default_value' => 1,
          '#options' => [
            1 => t('Dúvida técnica'),
            0 => t('Outras dúvidas'),
          ],
          '#title_display' => 'invisible',
          '#description' => t('Tipo'),
          '#description_display' => 'invisible',
          '#required' => TRUE,
      ];

      $form['subject_sac'] = [
        '#type' => 'select',
        '#title' => t('Assunto'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Dúvida Técnica' => t('Dúvida Técnica'),
            'Solicitação de cotação' => t('Solicitação de cotação'),
            'Informações Comerciais' => t('Informações Comerciais'),
            'Ser um fornecedor' => t('Ser um fornecedor'),
            'Reclamações e Sugestões' => t('Reclamações e Sugestões'),
            'Outros' => t('Outros'),
        ),
        '#description' => t('Assunto'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
      ];

       $form['message_sac'] = [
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

      $form['#theme'] = 'pam_sac_forms';

      $form['#prefix'] = '<span id="sac-form-wrapper">';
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

        $name = $form_state->getValue('name_sac');

        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="name_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_sac"]', 'O campo Nome completo é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="name_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_sac"]', ''));
        }

        $company = $form_state->getValue('company_sac');

        if($company == '' || strlen($company) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="company_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_sac"]', 'O campo Nome da empresa é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="company_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_sac"]', ''));
        }

        $phone = $form_state->getValue('phone_sac');

        if($phone == '' || strlen($phone) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_sac"]', 'O campo Telefone é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_sac"]', ''));
        }


        $email = $form_state->getValue('email_sac');

        if($email == '' || strlen($email) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="email_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_sac"]', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="email_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_sac"]', ''));
        }


        $market = $form_state->getValue('market_sac');

        if($market == '' || strlen($market) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="market_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_sac"]', 'O campo Mercado é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="market_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_sac"]', ''));
        }


        $segment = $form_state->getValue('segment_sac');

        if($segment == '' || strlen($segment) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_sac"]', 'O campo Segmento de atuação é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_sac"]', ''));
        }

        $subject = $form_state->getValue('subject_sac');

        if($subject == '' || strlen($subject) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="subject_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="subject_sac"]', 'O campo Assunto é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="subject_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="subject_sac"]', ''));
        }


        $message = $form_state->getValue('message_sac');

        if($message == '' || strlen($message) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="message_sac"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="message_sac"]', 'O campo Mensagem é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="message_sac"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="message_sac"]', ''));
        }

        $acting = $form_state->getValue('acting_sac');

        if($segment == 'Projetista' && ($acting == '' || strlen($acting) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_sac"]','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_sac"]', 'O campo Atuação é obrigatório'));
          $errorCount++;
        } else {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_sac"]','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_sac"]', ''));
        }

        $type = $form_state->getValue('type_sac');

        if($errorCount > 0) {
          $ajax_response->addCommand(new HtmlCommand('.sacAlert', t('Existem erros no preenchimento dos campos')));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }

        try {

          $this->messenger()->deleteByType('error');

          $uid = \Drupal::currentUser()->id();
          $nid = $form_state->getValue('nid');
          $current_time = \Drupal::time()->getRequestTime();

          $query = \Drupal::database()->insert('doubtsform');

          $query->fields([
              'uid','nid','name','company_name','phone','email','market','segment','type','subject','message','acting','created'
          ]);

          $query->values([
              $uid, $nid, $name, $company, $phone, $email, $market, $segment, $type, $subject, $message, $acting, $current_time
          ]);

          $query->execute();

          $form['name_sac']['#value'] = '';
          $form['company_sac']['#value'] = '';
          $form['phone_sac']['#value'] = '';
          $form['email_sac']['#value'] = '';
          $form['market_sac']['#value'] = '';
          $form['segment_sac']['#value'] = '';
          $form['acting_sac']['#value'] = '';
          $form['type_sac']['#value'] = '';
          $form['subject_sac']['#value'] = '';
          $form['message_sac']['#value'] = '';

          $form_state->setRebuild(TRUE);
          $ajax_response->addCommand(new ReplaceCommand('#sac-form-wrapper', $form));
          $ajax_response->addCommand(new HtmlCommand('.sacAlert', t('Obrigado @entry, sua dúvida foi enviada com sucesso!', ['@entry' => $name])));


          $type = $type ? 'Dúvida técnica' : 'Outras dúvidas';

          $to = $this->validateRecipient($type);

          $emailMessage = "
            Dados Enviados do formulário de contato Dúvidas <br/>
            Nome Completo: {$name}<br/>
            Nome da Empresa: {$company}<br/>
            Telefone: {$phone}<br/>
            E-mail: {$email}<br/>
            Mercado: {$market}<br/>
            Segmentação: {$segment}<br/>
            Atuação: {$acting}<br/>
            Tipo de Dúvida: {$type}<br/>
            Assunto: {$subject}<br/>
            Mensagem: {$message}<br/>
          ";

          $this->sendEmail($to, $emailMessage);

          return $ajax_response;

        } catch (\Exception $e) {
          $ajax_response->addCommand(new HtmlCommand('.sacAlert', 'Falha ao enviar dúvida!'));
          return $ajax_response;
        }
    }

    public function validateRecipient($type) {
      $to = [\Drupal::config('system.site')->get('mail')];

      if ($type == 'Dúvida técnica') {
        $to = ['tiago.nunes-leite@saint-gobain.com','olavo.ianhez@saint-gobain.com', 'edgar.nascimento@saint-gobain.com'];
        return $to;
      }

      return $to;
    }


    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'sacforms';
      $key = 'sac_sac_form_submission';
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
