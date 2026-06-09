<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pam_download\Form;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Ajax\ReplaceCommand;
use Drupal\node\Entity\Node;


class PAMDownloadForm extends FormBase {

    public $countries = [];
    public $states = [];
    public $cities = [];

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
        return 'pam_download_form';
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
            'pam_download/pam_download'
        ];

        $form['element'] = [
           '#type' => 'markup',
           '#markup' => '<small class="success"></small>',
        ];

        $form['download_wrapper'] = [
           '#type' => 'markup',
           '#markup' => '<small class="downloadFormSuccess"></small>',
        ];

        $form['download_type'] = [
            '#type' => 'hidden',
            '#title' => t('Tipo de Download'),
            '#title_display' => 'before',
            '#size' => 40,
            '#description' => t('Deixe seu nome completo'),
            '#description_display' => 'invisible',
            '#placeholder' => t('Nome'),
            '#required' => TRUE,
        ];

        $form['download_name'] = [
            '#type' => 'hidden',
            '#title' => t('File Name'),
            '#title_display' => 'before',
            '#size' => 40,
            '#description' => t('Deixe seu nome completo'),
            '#description_display' => 'invisible',
            '#placeholder' => t('Nome'),
            '#required' => TRUE,
        ];

        $form['download_link'] = [
            '#type' => 'hidden',
            '#title' => t('File Link'),
            '#title_display' => 'before',
            '#size' => 40,
            '#description' => t('Deixe seu nome completo'),
            '#description_display' => 'invisible',
            '#placeholder' => t('Nome'),
            '#required' => TRUE,
        ];

        $form['name'] = [
            '#type' => 'textfield',
            '#title' => t('Nome'),
            '#title_display' => 'before',
            '#size' => 40,
            '#description' => t('Deixe seu nome completo'),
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
            '#placeholder' => t('Telefone'),
            '#required' => TRUE,
        ];

        $form['email'] = [
            '#type' => 'textfield',
            '#title' => t('E-mail'),
            '#title_display' => 'before',
            '#size' => 40,
            '#description' => t('E-mail'),
            '#description_display' => 'invisible',
            '#placeholder' => t('E-mail'),
            '#required' => TRUE,
        ];

        $form['company'] = [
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
            '#options' => array(
                'Projetista' => t('Projetista'),
                'Empreiteira' => t('Empreiteira'),
                'Cia Saneamento público' => t('Cia Saneamento público'),
                'Cia sane privado' => t('Cia Saneamento privado'),
                'Indústria' => t('Indústria'),
                'Mineração' => t('Mineração'),
            ),
            '#description' => t('Segmento'),
            '#description_display' => 'invisible',
            '#required' => TRUE,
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
            '#options' => $this->countries,
            '#description' => t('País'),
            '#description_display' => 'invisible',
            '#required' => TRUE,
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
            '#options' => $this->states,
            '#description' => t('Estado'),
            '#description_display' => 'invisible',
            '#required' => TRUE,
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
            '#options' => $this->cities,
            '#description' => t('Cidade'),
            '#description_display' => 'invisible',
            '#required' => TRUE,
        ];

        $form['newsletter'] = [
            '#type' => 'checkbox',
            '#title' => t('Aceito receber newsletter e conteúdos.'),
            '#title_display' => 'after',
            '#description' => t('Aceito receber newsletter e conteúdos.'),
            '#description_display' => 'invisible',
            '#required' => FALSE,
        ];

        $form['actions'] = [
            '#type' => 'button',
            '#value' => t('Enviar'),
            '#ajax' => [
                'callback' => '::submitFormData'
            ]
        ];

        $form['nid'] = [
            '#type' => 'hidden',
            '#value' => $nid,
        ];

        $form['#theme'] = 'pam_download_form';

        return $form;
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

     /**
     * {@inheritdoc}
     */
    public function validateForm(array &$form, FormStateInterface $form_state)
    {
      $value = $form_state->getValue('name');
      if($value == '' || strlen($value) < 3) {
          $form_state->setErrorByName('name', $this->t('Campo Obrigatório'));
      }
    }

    public function test_input($info)
    {
        $info = trim($info);
        $info = stripslashes($info);
        $info = htmlspecialchars($info);
        return $info;
    }

    public function getNodeTitle($nid)
    {
      $node = Node::load($nid);
      if ($node) {
        return $node->getTitle();
      }
      return '';
    }

    public function submitFormData(array &$form, FormStateInterface $form_state)
    {
        $ajax_response = new AjaxResponse();


        $name = $form_state->getValue('name');
        $phone = $form_state->getValue('phone');
        $email = $this->test_input($form_state->getValue('email'));
        $company = $this->test_input($form_state->getValue('company'));
        $segment = $this->test_input($form_state->getValue('segment'));
        $acting = $this->test_input($form_state->getValue('acting'));
        $country = $form_state->getValue('country') != '' ? $this->getGeoNameDetail($form_state->getValue('country')) : '';
        $state = $form_state->getValue('state') != '' ? $this->getGeoNameDetail($form_state->getValue('state')) : '';
        $city = $form_state->getValue('city') != '' ? $this->getGeoNameDetail($form_state->getValue('city')) : '';
        $newsletter = $form_state->getValue('newsletter')!== null ? $form_state->getValue('newsletter') : 0;
        $download_name = $this->test_input($form_state->getValue('download_name'));
        $download_type = $this->test_input($form_state->getValue('download_type'));
        $download_link = $this->test_input($form_state->getValue('download_link'));

        $errorCount = 0;

        if($name == '' || strlen($name) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-name','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-name-error', 'O campo Nome é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-name','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-name-error', ''));
        }

        if($phone == '' || strlen(str_replace(['(',')','-'],'',$phone)) < 14) {
            $ajax_response->addCommand(new InvokeCommand('#edit-phone','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-phone-error', 'O campo Telefone é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-phone','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-phone-error', ''));
        }

        if($email == '' || strlen($email) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $ajax_response->addCommand(new InvokeCommand('#edit-email','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-email-error', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-email','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-email-error', ''));
        }

        if($company == '' || strlen($company) < 3 ) {
            $ajax_response->addCommand(new InvokeCommand('#edit-company','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-company-error', 'O campo E-mail é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-company','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-company-error', ''));
        }

        if($country == '' || strlen($country) < 3) {
            $ajax_response->addCommand(new InvokeCommand('#edit-country','addClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-country-error', 'O campo País é obrigatório'));
            $errorCount++;
        } else {
            $ajax_response->addCommand(new InvokeCommand('#edit-country','removeClass', ['is-invalid']));
            $ajax_response->addCommand(new HtmlCommand('#edit-country-error', ''));
        }

        if($state == '' || strlen($state) < 3 || $state == null) {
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



        if($errorCount > 0) {
          $ajax_response->addCommand(new HtmlCommand('.success', t('Existem erros no preenchimento dos campos')));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
        }


        try {

          $this->messenger()->deleteByType('error');

          $uid = \Drupal::currentUser()->id();

          $nid = $form_state->getValue('nid');

          $current_time = \Drupal::time()->getRequestTime();

          $query = \Drupal::database()->insert('pam_download');

          $query->fields([
              'uid','nid','name','phone','email','company','segment','acting','country','state', 'city','newsletter', 'download_name', 'download_type','created'
          ]);

          $query->values([
              $uid, $nid, $name, $phone, $email, $company, $segment, $acting, $country, $state, $city, $newsletter, $download_name, $download_type, $current_time
          ]);

          $query->execute();

          $form['segment']['#value'] = '';
          $form['acting']['#value'] = '';

         $content = "<a  href='".$download_link."'download>Clique Aqui</a>";

          $form_state->setRebuild(TRUE);
          // $ajax_response->addCommand(new ReplaceCommand('.form-item-segment', $form['segment']));
          // $ajax_response->addCommand(new ReplaceCommand('.form-item-acting', $form['acting']));
          // $ajax_response->addCommand(new InvokeCommand('#pam-academy-form','trigger', ['reset']));

          $ajax_response->addCommand(new HtmlCommand('.success', t('Obrigado @entry por se inscrever, seu arquivo esta disponível abaixo', ['@entry' => $name])));
          $ajax_response->addCommand(new HtmlCommand('.downloadFormSuccess', $content));

          $to = \Drupal::config('system.site')->get('mail');

          $newsletter = $newsletter ? 'Sim' : 'Não';

          $emailMessage = "
            Dados Enviados do formulário de Download<br/>
            Nome Completo: {$name}<br/>
            Nome da Empresa: {$company}<br/>
            Telefone: {$phone}<br/>
            E-mail: {$email}<br/>
            Segmentação: {$segment}<br/>
            Atuação: {$acting}<br/>
            País: {$country}<br/>
            Estado: {$state}<br/>
            Cidade: {$city}<br/>
            Arquivo Baixado: {$download_name}<br/>
            Tipo de Arquivo: {$download_type}<br/>
            Newsletter: {$newsletter}<br/>
          ";

          $this->sendEmail($to, $emailMessage);

          return $ajax_response;

        } catch (\Exception $e) {
             $ajax_response->addCommand(new HtmlCommand('.success', 'Falha ao realizar a inscrição!'));
            return $ajax_response;
        }


    }


    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'pam_download';
      $key = 'pam_academy_form_submission';
      $params['message'] = $message;
      $langcode = \Drupal::currentUser()->getPreferredLangcode();
      $send = TRUE;

      // Get the mail manager service.
      $mailManager = \Drupal::service('plugin.manager.mail');

      // Send the email.
      $result = $mailManager->mail($module, $key, $to, $langcode, $params, NULL, $send);

      return $result['result'];
    }

     /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state)
    {
    }
}
