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

class PAMPriceForm extends FormBase {

    public $cepDate = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
      return 'pam_price_form';
    }

    public function getCEP($cep) {
      $url = "https://brasilapi.com.br/api/cep/v2/{$cep}";
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
      $response = curl_exec($ch);
      if (curl_errno($ch)) {
          echo 'Error:' . curl_error($ch);
      } else {
        $data = json_decode($response, true);
      }
      curl_close($ch);

      $this->cepDate = $data;

    }

    public function searchCEP(array &$form, FormStateInterface $form_state) {
      $cep = $form_state->getValue('cep_price');

      $this->getCEP($cep);

      $response = new AjaxResponse();

      if (isset($this->cepDate['state'])) {

        $form['state_price']['#value'] = $this->cepDate['state'];
        $form['country_price']['#value'] = 'Brasil';

      } else {

        $form['state_price']['#value'] = '';
        $form['country_price']['#value'] = '';

      }

      $response->addCommand(new ReplaceCommand('.js-form-item-state-price', $form['state_price']));
      $response->addCommand(new ReplaceCommand('.js-form-item-country-price', $form['country_price']));

      return $response;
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
          '#markup' => '<small class="priceAlert"></small>',
      ];

      $form['name_price'] = [
        '#type' => 'textfield',
        '#title' => t('Nome completo'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome Completo'),
        '#required' => TRUE,
      ];

      $form['company_price'] = [
        '#type' => 'textfield',
        '#title' => t('Nome da empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome da empresa'),
        '#required' => TRUE,
      ];

      $form['phone_price'] = [
        '#type' => 'textfield',
        '#title' => t('Telefone'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Telefone'),
        '#description_display' => 'invisible',
        '#placeholder' => '+99 (99) 99999-9999',
        '#required' => TRUE,
      ];

      $form['email_price'] = [
        '#type' => 'email',
        '#title' => t('E-mail'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('E-mail'),
        '#required' => TRUE,
      ];

      $form['market_price'] = [
        '#type' => 'select',
        '#title' => t('Mercado'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Saneamento público' => t('Saneamento público'),
            'Saneamento privado' => t('Saneamento privado'),
            'Indústria' => t('Indústria'),
            'Mineração' => t('Mineração'),
            'Irrigação' => t('Irrigação'),
            'Construção civil' => t('Construção civil'),
            'Predial e outros' => t('Predial e outros'),
        ),
        '#description' => t('Mercado'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
      ];

      $form['segment_price'] = [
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

      $form['acting_price'] = [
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
            ':input[name="segment_price"]' => ['value' => 'Projetista'],
          ],
        ],
      ];

      $form['type_price'] = [
          '#type' => 'radios',
          '#default_value' => 1,
          '#options' => [
            1 => t('Solicitação de cotação'),
            0 => t('Consulta de cotação enviada'),
          ],
          '#title_display' => 'invisible',
          '#description' => t('Tipo'),
          '#description_display' => 'invisible',
          '#required' => TRUE,
      ];

      $form['project_price'] = [
        '#type' => 'textfield',
        '#title' => t('Nome'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome do Projeto'),
        '#description_display' => 'invisible',
        '#placeholder' => 'Nome do Projeto',
        '#required' => TRUE,
      ];

      $form['date_price'] = [
        '#type' => 'date',
        '#title' => t('Previsão de Inicio'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Previsão de Inicio'),
        '#description_display' => 'invisible',
        // '#placeholder' => 'Nome do Projeto',
        '#required' => TRUE,
      ];

      $form['cep_price'] = [
        '#type' => 'textfield',
        '#title' => t('CEP'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('CEP'),
        '#description_display' => 'invisible',
        '#placeholder' => '000.00-000',
        '#required' => TRUE,
        '#ajax' => [
          'callback' => '::searchCEP',
          'disable-refocus' => FALSE,
          'event' => 'blur',
          'wrapper' => 'edit-output', // This element is updated with this AJAX callback.
          'progress' => [
            'type' => 'throbber',
            'message' => $this->t('Carregando Cidades...'),
          ],
        ]
      ];

      $form['country_price'] = [
        '#type' => 'textfield',
        '#title' => t('País'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('País'),
        '#description_display' => 'invisible',
        '#placeholder' => 'País',
        '#required' => TRUE,
      ];

      $form['state_price'] = [
        '#type' => 'textfield',
        '#title' => t('Estado'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Estado'),
        '#description_display' => 'invisible',
        '#placeholder' => 'Estado',
        '#required' => TRUE,
      ];

       $form['message_price'] = [
          '#type' => 'textarea',
          '#title' => t('Mensagem'),
          '#title_display' => 'before',
          '#description' => t('Mensagem'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Inclua informações adicionais sobre sua solicitação neste campo.'),
          '#required' => FALSE,
      ];

      $form['document_price'] = [
          '#type' => 'file',
          '#title' => t('Anexe fotos e/ou ou documentos que desejar'),
          '#title_display' => 'before',
          '#description' => t('Deixe seu nome completo'),
          '#description_display' => 'invisible',
          '#upload_validators' => [
            'file_validate_extensions' => ['pdf docx doc'],
          ],
          '#wrapper_attributes' => ['class' => ['my-custom-upload'], 'id' => ['price-form']],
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

      $form['#theme'] = 'pam_price_forms';
      $form['#prefix'] = '<span id="price-form-wrapper">';
      $form['#suffix'] = '</span>';

      return $form;
    }

    public function validateForm(array &$form, FormStateInterface $form_state)
    {
      if ($form_state->getValue('document_price')) {
        $destination = 'public://price_files';
        \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

        $form['document_price']['#upload_location'] = $destination;
        $saved_file = _file_save_upload_from_form($form['document_price'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
      }
    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {

    }

    public function submitFormData(array &$form, FormStateInterface $form_state)
    {
        $ajax_response = new AjaxResponse();

        $errorCount = 0;

        $name = $form_state->getValue('name_price');

        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="name_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_price"]', 'O campo Nome completo é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="name_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name_price"]', ''));
        }

        $company = $form_state->getValue('company_price');

        if($company == '' || strlen($company) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="company_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_price"]', 'O campo Nome da empresa é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="company_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_price"]', ''));
        }

        $phone = $form_state->getValue('phone_price');

        if($phone == '' || strlen($phone) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_price"]', 'O campo Telefone é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="phone_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone_price"]', ''));
        }


        $email = $form_state->getValue('email_price');

        if($email == '' || strlen($email) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="email_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_price"]', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="email_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email_price"]', ''));
        }


        $market = $form_state->getValue('market_price');

        if($market == '' || strlen($market) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="market_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_price"]', 'O campo Mercado é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="market_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="market_price"]', ''));
        }


        $segment = $form_state->getValue('segment_price');

        if($segment == '' || strlen($segment) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_price"]', 'O campo Segmento é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="segment_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment_price"]', ''));
        }

        $type = $form_state->getValue('type_price');

        $project = $form_state->getValue('project_price');

        if($project == '' || strlen($project) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="project_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="project_price"]', 'O campo Nome do projeto é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="project_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="project_price"]', ''));
        }

        $date = $form_state->getValue('date_price');

        if($date == '') {
            $ajax_response->addCommand(new InvokeCommand('[name="date_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="date_price"]', 'O campo Previsão de Inicio é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="date_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="date_price"]', ''));
        }

        $cep = $form_state->getValue('cep_price');

        if($cep == '' || strlen($cep) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="cep_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="cep_price"]', 'O campo CEP é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="cep_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="cep_price"]', ''));
        }

        $country = $form_state->getValue('country_price');

        if($country == '' || strlen($country) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="country_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="country_price"]', 'O campo País é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="country_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="country_price"]', ''));
        }

        $state = $form_state->getValue('state_price');

        if($state == '' || strlen($state) < 2) {
            $ajax_response->addCommand(new InvokeCommand('[name="state_price"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="state_price"]', 'O campo Estado é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="state_price"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="state_price"]', ''));
        }

        if ($form_state->getValue('document_price')) {

          $destination = 'public://complaint_files';
          \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

          $form['document_price']['#upload_location'] = $destination;
          $saved_file = _file_save_upload_from_form($form['document_price'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
          if($saved_file) {
            $document = \Drupal::service('file_url_generator')->generateAbsoluteString($saved_file->getFileUri());
          }
        } else {
          $document = '';
        }

        $message = $form_state->getValue('message_price');

        $acting = $form_state->getValue('acting_price');

        if($segment == 'Projetista' && ($acting == '' || strlen($acting) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_price"]','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_price"]', 'O campo Atuação é obrigatório'));
          $errorCount++;
        } else {
          $ajax_response->addCommand(new InvokeCommand('[name="acting_price"]','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="acting_price"]', ''));
        }


        if($errorCount > 0) {
          $ajax_response->addCommand(new HtmlCommand('.priceAlert', t('Existem erros no preenchimento dos campos')));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }

        try {
          $this->messenger()->deleteByType('error');

          $uid = \Drupal::currentUser()->id();
          $nid = $form_state->getValue('nid');
          $current_time = \Drupal::time()->getRequestTime();

          $query = \Drupal::database()->insert('pamquoteform');

          $query->fields([
              'uid', 'nid', 'name', 'company_name', 'phone', 'email', 'market', 'segment', 'type', 'project_name', 'start_forecast', 'cep', 'country', 'state', 'message', 'document', 'acting', 'created'
          ]);

          $query->values([
              $uid, $nid, $name, $company, $phone, $email, $market, $segment, $type, $project, $date,  $cep, $country, $state, $message, $document, $acting, $current_time
          ]);

          $query->execute();

          $form['name_price']['#value'] = '';
          $form['company_price']['#value'] = '';
          $form['phone_price']['#value'] = '';
          $form['email_price']['#value'] = '';
          $form['market_price']['#value'] = '';
          $form['segment_price']['#value'] = '';
          $form['acting_price']['#value'] = '';
          $form['type_price']['#value'] = '';
          $form['project_price']['#value'] = '';
          $form['date_price']['#value'] = '';
          $form['cep_price']['#value'] = '';
          $form['country_price']['#value'] = '';
          $form['state_price']['#value'] = '';
          $form['message_price']['#value'] = '';
          $form['document_price']['#value'] = '';
          $form['document_price']['#value'] = '';

          $form_state->setRebuild(TRUE);
          $ajax_response->addCommand(new ReplaceCommand('#price-form-wrapper', $form));
          $ajax_response->addCommand(new HtmlCommand('.priceAlert', t('Obrigado @entry, seu orçamento foi solicitado com sucesso!', ['@entry' => $name])));

          $to = $this->validateRecipient($market, $country, $state);

          $type = $type ? 'Solicitação de cotação' : 'Consulta de cotação enviada';

          $emailMessage = "
            Dados Enviados do formulário de contato Cotação <br/>
            Nome Completo: {$name}<br/>
            Nome da Empresa: {$company}<br/>
            Telefone: {$phone}<br/>
            E-mail: {$email}<br/>
            Mercado: {$market}<br/>
            Segmentação: {$segment}<br/>
            Atuação: {$acting}<br/>
            Tipo de Consulta: {$type}<br/>
            Nome do Projeto: {$project}<br/>
            Data de Início: {$date}<br/>
            CEP: {$cep}<br/>
            País: {$country}<br/>
            Estado: {$state}<br/>
            Mensagem: {$message}<br/>
            Documento: {$document}<br/>
          ";

          $this->sendEmail($to, $emailMessage);

          return $ajax_response;

        } catch (\Exception $e) {
          $ajax_response->addCommand(new HtmlCommand('.priceAlert', 'Falha ao realizar a inscrição!'));
          return $ajax_response;
        }
    }

    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'sacforms';
      $key = 'sac_price_form_submission';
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

    public function validateRecipient($market, $country, $state) {

      $to = [\Drupal::config('system.site')->get('mail')];

      $regionOne = ['CE','PB','PE','PI','RN'];
      $regionTwo = ['PA','RR','RO','AM','AC','AP','RJ'];
      $regionThree = ['AL','TO','BA','SE','ES'];
      $regionFour = ['DF','GO','MA','MT','MS','MG'];
      $regionFive = ['SP','PR','SC','RS'];

      if ($market == 'Saneamento público') {
        if(in_array($state, $regionOne)) {
          $to = ['leonardo.martins@saint-gobain.com','franciele.assis@saint-gobain.com'];
          return $to;
        }

        if(in_array($state, $regionTwo)) {
          $to = ['wallace.melo@saint-gobain.com','taina.carvalho@saint-gobain.com'];
          return $to;
        }

        if(in_array($state, $regionThree)) {
          $to = ['wallace.melo@saint-gobain.com','rafaela.ferreira.silva@saint-gobain.com'];
          return $to;
        }

        if(in_array($state, $regionFour)) {
          $to = ['felipe.calomeni@saint-gobain.com','franciele.assis@saint-gobain.com'];
          return $to;
        }

        if(in_array($state, $regionFive)) {
          $to = ['marcelo.queiroz@saint-gobain.com','rafaela.ferreira.silva@saint-gobain.com'];
          return $to;
        }
      }

      if ($market == 'Saneamento privado') {
        $to = ['antonio.possidonio@saint-gobain.com','franciele.assis@saint-gobain.com', 'taina.carvalho@saint-gobain.com'];
        return $to;
      }

      if ($market == 'Indústria' || $market == 'Mineração' || $market == 'Irrigação' || $market == 'Predial e outros') {
        $to = ['jose-sidney.araujo@saint-gobain.com','lucas.Reis@saint-gobain.com', 'rafaela.ferreira.silva@saint-gobain.com'];
        return $to;
      }

      if ($market == 'Construção civil') {
        $to = ['luiz.oliveira@saint-gobain.com','thiago.lima@saint-gobain.com'];
        return $to;
      }

      return $to;
    }
}
