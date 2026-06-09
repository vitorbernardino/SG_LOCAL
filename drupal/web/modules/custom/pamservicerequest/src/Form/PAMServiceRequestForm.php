<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pamservicerequest\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\ReplaceCommand;

class PAMServiceRequestForm extends FormBase {

    public $countries = [];
    public $states = [];
    public $cities = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
      return 'pam_service_request_form';
    }


    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {

      $this->getCountries();

      $node = \Drupal::routeMatch()->getParameter('node');

      if($node){
        $nid = $node->id();
      } else {
        $nid = 0;
      }

      $form['#attached']['library'] = [
            'pamservicerequest/pamservicerequest'
        ];


      $form['element'] = [
          '#type' => 'markup',
          '#markup' => '<small class="fileUploadSuccess"></small>',
      ];

      $form['name'] = [
        '#type' => 'textfield',
        '#title' => t('Nome'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Nome'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Nome'),
        '#required' => TRUE,
      ];

      $form['phone'] = [
        '#type' => 'textfield',
        '#title' => t('Telefone'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Telefone'),
        '#description_display' => 'invisible',
        '#placeholder' => '+99 (99) 99999-9999',
        '#required' => TRUE,
      ];

      $form['email'] = [
        '#type' => 'email',
        '#title' => t('E-mail'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#placeholder' => t('E-mail'),
        '#required' => TRUE,
      ];

      $form['company_name'] = [
        '#type' => 'textfield',
        '#title' => t('Empresa'),
        '#title_display' => 'before',
        '#size' => 40,
        '#description' => t('Empresa'),
        '#description_display' => 'invisible',
        '#placeholder' => t('Empresa'),
        '#required' => TRUE,
      ];

      $form['segment'] = [
        '#type' => 'select',
        '#title' => t('Segmento'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => array(
            'Projetista' => t('Projetista'),
            'Empreiteira' => t('Empreiteira'),
            'Cia Saneamento público' => t('Cia Saneamento público'),
            'Cia Saneamento privado' => t('Cia Saneamento privado'),
            'Indústria' => t('Indústria'),
            'Mineração' => t('Mineração'),
        ),
        '#description' => t('Segmento'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
        '#states' => [
          'visible' => [
            ':input[name="identify"]' => ['checked' => TRUE],
          ],
        ],
      ];

      $form['acting'] = [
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
            ':input[name="segment"]' => ['value' => 'Projetista'],
          ],
        ],
      ];

      $form['country'] = [
        '#type' => 'select',
        '#title' => t('País'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => $this->countries,
        '#description' => t('País'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
        '#states' => [
          'visible' => [
            ':input[name="identify"]' => ['checked' => TRUE],
          ],
        ],
        '#ajax' => [
          'callback' => '::ajaxGetState',
          'disable-refocus' => FALSE,
          'event' => 'change',
          'wrapper' => 'edit-output', // This element is updated with this AJAX callback.
          'progress' => [
            'type' => 'throbber',
            'message' => $this->t('Carregando Estados...'),
          ],
        ]
      ];

      $form['state'] = [
        '#type' => 'select',
        '#title' => t('Estado'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => [],
        '#description' => t('Estado'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
        '#validated' => TRUE,
        '#states' => [
          'visible' => [
            ':input[name="identify"]' => ['checked' => TRUE],
          ],
        ],
        '#ajax' => [
          'callback' => '::ajaxGetCities',
          'disable-refocus' => FALSE,
          'event' => 'change',
          'wrapper' => 'edit-output', // This element is updated with this AJAX callback.
          'progress' => [
            'type' => 'throbber',
            'message' => $this->t('Carregando Cidades...'),
          ],
        ]
      ];

      $form['city'] = [
        '#type' => 'select',
        '#title' => t('Cidade'),
        '#title_display' => 'before',
        '#empty_value' => '',
        '#empty_option' => t('Selecione uma Opção'),
        '#options' => [],
        '#description' => t('Cidade'),
        '#description_display' => 'invisible',
        '#required' => TRUE,
        '#validated' => TRUE,
        '#states' => [
          'visible' => [
            ':input[name="identify"]' => ['checked' => TRUE],
          ],
        ],
      ];

      $form['newsletter'] = [
        '#type' => 'checkbox',
        '#title' => t('Aceito receber newsletter e conteúdos.'),
        '#title_display' => 'after',
        '#description' => t('Aceito receber newsletter e conteúdos.'),
        '#description_display' => 'invisible',
        '#required' => FALSE,
      ];

      $form['description'] = [
        '#type' => 'textarea',
        '#title' => t('Descrição'),
        '#title_display' => 'before',
        '#description' => t('Limite máximo de caracteres: 150 (considerando os espaços)'),
        '#description_display' => 'after',
        '#maxlength' => 150,
        '#placeholder' => t('Descrição'),
        '#required' => TRUE,
      ];

      $form['document'] = [
        '#type' => 'file',
        '#title' => t('Anexe fotos e/ou ou documentos que desejar'),
        '#title_display' => 'before',
        '#description' => t('Deixe seu nome completo'),
        '#description_display' => 'invisible',
        '#upload_validators' => [
          'file_validate_extensions' => ['pdf docx doc'],
        ],
        '#wrapper_attributes' => ['class' => ['my-custom-upload'], 'id' => ['request-form']],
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

      $form['#theme'] = 'pam_service_request_form';
      $form['#prefix'] = '<span id="service-form-wrapper">';
      $form['#suffix'] = '</span>';

      return $form;
    }

    public function getCountries() {
      $url = 'http://api.geonames.org/countryInfoJSON';
      $params = array(
          'username' => 'gabriel.oliveira'
      );
      $query = http_build_query($params);
      $request_url = $url . '?' . $query;
      $response = file_get_contents($request_url);
      $data = json_decode($response, true);

      $normalizedData = [];
      $codes = ['AR','BO','BR','CL', 'CO', 'CR', 'CU', 'EC', 'SV', 'GT', 'HT', 'HN', 'MX', 'NI', 'PA', 'PY', 'PE', 'DO', 'UY', 'VE'];

      $search = ['Brazil', 'Dominican Republic', 'Ecuador', 'Paraguay', 'Uruguay'];
      $replace = ['Brasil', 'República Dominicana', 'Equador', 'Paraguai', 'Uruguai'];

      foreach ($data['geonames'] as $country) {
        if (in_array($country['countryCode'],$codes)) {
          $normalizedData[$country['geonameId']] = str_replace($search,$replace,$country['countryName']);
        }
      }

      $this->countries = $normalizedData;
    }

    public function getStates($code) {
      $url = 'http://api.geonames.org/childrenJSON';
      $params = array(
          'username' => 'gabriel.oliveira',
          'geonameId' => $code,
          'featureCode' => 'ADM1'
      );
      $query = http_build_query($params);
      $request_url = $url . '?' . $query;
      $response = file_get_contents($request_url);
      $data = json_decode($response, true);

      $normalizedData = [];

      foreach ($data['geonames'] as $states) {
        $normalizedData[$states['geonameId']] = $states['toponymName'];
      }

      $this->states = $normalizedData;
    }

    public function getCity($code) {
      $url = 'http://api.geonames.org/childrenJSON';
      $params = array(
          'username' => 'gabriel.oliveira',
          'geonameId' => $code,
          'featureCode' => 'ADM2'
      );
      $query = http_build_query($params);
      $request_url = $url . '?' . $query;
      $response = file_get_contents($request_url);
      $data = json_decode($response, true);

      $normalizedData = [];

      foreach ($data['geonames'] as $cities) {
        $normalizedData[$cities['geonameId']] = $cities['toponymName'];
      }

      $this->cities = $normalizedData;

    }

    public function ajaxGetState(array &$form, FormStateInterface $form_state) {

      $countryCode = $form_state->getValue('country');

      $this->getStates($countryCode);

      $form['state']['#options'] = ['' => t('Selecione uma Opção')]+$this->states;

      $response = new AjaxResponse();

      $response->addCommand(new ReplaceCommand('.js-form-item-state', $form['state']));

      return $response;
    }

    public function ajaxGetCities(array &$form, FormStateInterface $form_state) {
      $cityCode = $form_state->getValue('state');

      $this->getCity($cityCode);

      $form['city']['#options'] = ['' => t('Selecione uma Opção')]+$this->cities;

      $response = new AjaxResponse();

      $response->addCommand(new ReplaceCommand('.js-form-item-city', $form['city']));

      return $response;
    }

    public function getGeoNameDetail($code) {
      $url = 'http://api.geonames.org/getJSON';
      $params = array(
        'username' => 'gabriel.oliveira',
        'geonameId' => $code,
      );
      $query = http_build_query($params);
      $request_url = $url . '?' . $query;
      $response = file_get_contents($request_url);
      $data = json_decode($response, true);
      return $data['name'];
    }

    public function validateForm(array &$form, FormStateInterface $form_state)
    {

      $destination = 'public://service_request_files';
      \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

      $form['document']['#upload_location'] = $destination;
      $saved_file = _file_save_upload_from_form($form['document'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);

    }

    public function submitForm(array &$form, FormStateInterface $form_state)
    {


      try {

        $uid = \Drupal::currentUser()->id();
        $nid = $form_state->getValue('nid');
        $name = $form_state->getValue('name');
        // $interest_group = $form_state->getValue('interest_group');
        $phone = $form_state->getValue('phone');
        $email = $form_state->getValue('email');
        $company_name = $form_state->getValue('company_name');
        $segment = $form_state->getValue('segment');
        $country = $this->getGeoNameDetail($form_state->getValue('country'));
        $state = $this->getGeoNameDetail($form_state->getValue('state'));
        $city = $this->getGeoNameDetail($form_state->getValue('city'));
        $acting = $form_state->getValue('acting');
        $newsletter = $form_state->getValue('newsletter');
        $description = $form_state->getValue('description');
        $current_time = \Drupal::time()->getRequestTime();

        $destination = 'public://service_request_files';
        \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

        $form['document']['#upload_location'] = $destination;
        $saved_file = _file_save_upload_from_form($form['document'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
        if($saved_file) {
          $document = \Drupal::service('file_url_generator')->generateAbsoluteString($saved_file->getFileUri());
        }

        $query = \Drupal::database()->insert('pamservicerequest');

        $query->fields([
            'uid','nid', 'name', 'phone', 'email', 'company_name', 'segment', 'country', 'state', 'city', 'description', 'document_path', 'acting', 'newsletter', 'created'
        ]);

        $query->values([
            $uid, $nid, $name, $phone, $email, $company_name, $segment, $country, $state, $city, $description, $document, $acting, $newsletter, $current_time
        ]);

        $query->execute();

        $this->messenger()->addMessage(t('Obrigado @entry por se inscrever', ['@entry' => $name]));

      } catch (\Exception $e) {
          $this->messenger()->addError(t('Falha ao realizar a inscrição'));
      }
    }

    public function submitFormData(array &$form, FormStateInterface $form_state)
    {
        $ajax_response = new AjaxResponse();

        $errorCount = 0;

        $uid = \Drupal::currentUser()->id();
        $nid = $form_state->getValue('nid');
        $name = $form_state->getValue('name');
        $phone = $form_state->getValue('phone');
        $email = $form_state->getValue('email');
        $company_name = $form_state->getValue('company_name');
        $segment = $form_state->getValue('segment');
        $acting = $form_state->getValue('acting');
        $country = $this->getGeoNameDetail($form_state->getValue('country'));
        $state = $this->getGeoNameDetail($form_state->getValue('state'));
        $city = $this->getGeoNameDetail($form_state->getValue('city'));
        $newsletter = $form_state->getValue('newsletter');
        $description = $form_state->getValue('description');
        $current_time = \Drupal::time()->getRequestTime();


        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="name"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name"]', 'O campo Nome é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="name"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="name"]', ''));
        }

        if($phone == '' || strlen($phone) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="phone"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone"]', 'O campo Telefone é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="phone"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="phone"]', ''));
        }

        if($email == '' || strlen($email) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="email"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email"]', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="email"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="email"]', ''));
        }

        if($company_name == '' || strlen($company_name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="company_name"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_name"]', 'O campo Empresa é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="company_name"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="company_name"]', ''));
        }

        if($segment == '' || strlen($segment) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="segment"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment"]', 'O campo Segmento é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="segment"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="segment"]', ''));
        }

        if($segment == 'Projetista' && ($acting == '' || strlen($acting) < 3)) {
            $ajax_response->addCommand(new InvokeCommand('[name="acting"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="acting"]', 'O campo Atuação é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="acting"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="acting"]', ''));
        }

        if($country == '' || strlen($country) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="country"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="country"]', 'O campo País é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="country"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="country"]', ''));
        }

        if($state == '' || strlen($state) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="state"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="state"]', 'O campo Estado é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="state"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="state"]', ''));
        }

        if($city == '' || strlen($city) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="city"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="city"]', 'O campo Cidade é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="city"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="city"]', ''));
        }

        if($description == '' || strlen($description) < 3) {
            $ajax_response->addCommand(new InvokeCommand('[name="description"]','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="description"]', 'O campo Descrição é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('[name="description"]','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('[data-error="description"]', ''));
        }

        if ($form_state->getValue('document')) {
          $ajax_response->addCommand(new InvokeCommand('.drag-area','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="files[document]"]', ''));
        } else {
          $errorCount++;
          $ajax_response->addCommand(new InvokeCommand('.drag-area','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('[data-error="files[document]"]', 'O arquivo anexo é obrigatório'));
        }

        if($errorCount > 0) {
          $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', t('Existem erros no preenchimento dos campos')));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }

        try {
          $this->messenger()->deleteByType('error');

          $destination = 'public://service_request_files';
          \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

          $form['document']['#upload_location'] = $destination;
          $saved_file = _file_save_upload_from_form($form['document'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
          if($saved_file) {
            $document = \Drupal::service('file_url_generator')->generateAbsoluteString($saved_file->getFileUri());
          }

          $query = \Drupal::database()->insert('pamservicerequest');

          $query->fields([
              'uid','nid', 'name', 'phone', 'email', 'company_name', 'segment', 'country', 'state', 'city', 'description', 'document_path', 'acting', 'newsletter', 'created'
          ]);

          $query->values([
              $uid, $nid, $name, $phone, $email, $company_name, $segment, $country, $state, $city, $description, $document, $acting, $newsletter, $current_time
          ]);

          $query->execute();


          $form['segment']['#value'] = '';
          $form['acting']['#value'] = '';

          $form_state->setRebuild(TRUE);
          $ajax_response->addCommand(new ReplaceCommand('.form-item-segment', $form['segment']));
          $ajax_response->addCommand(new ReplaceCommand('.form-item-acting', $form['acting']));
          $ajax_response->addCommand(new InvokeCommand('#pam-service-request-form','trigger', ['reset']));
          $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', 'Sua solicitação foi enviada com sucesso!'));

          $to = \Drupal::config('system.site')->get('mail');

          $newsletter = $newsletter ? 'Sim' : 'Não';

          $emailMessage = "
            Dados Enviados do formulário de contato Serviço <br/>
            Nome Completo: {$name}<br/>
            Telefone: {$phone}<br/>
            E-mail: {$email}<br/>
            Nome da Empresa: {$company_name}<br/>
            Segmentação: {$segment}<br/>
            Atuação: {$acting}<br/>
            País: {$country}<br/>
            Estado: {$state}<br/>
            Cidade: {$city}<br/>
            Descrição: {$description}<br/>
            Documento: {$document}<br/>
            Newsletter: {$newsletter}<br/>
          ";

          $this->sendEmail($to, $emailMessage);


          return $ajax_response;

        } catch (\Exception $e) {
             $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', 'Falha ao realizar a inscrição!'));
            return $ajax_response;
        }
    }


    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'pamservicerequest';
      $key = 'pam_service_form_submission';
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
