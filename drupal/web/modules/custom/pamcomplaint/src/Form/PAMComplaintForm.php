<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

namespace Drupal\pamcomplaint\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Ajax\HtmlCommand;

class PAMComplaintForm extends FormBase {

    /**
     * {@inheritdoc}
     */
    public function getFormId()
    {
        return 'pam_complaint_form';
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
          'pamcomplaint/pamcomplaint'
      ];

      $form['element'] = [
          '#type' => 'markup',
          '#markup' => '<small class="fileUploadSuccess"></small>',
      ];

      $form['identify'] = [
          '#type' => 'checkbox',
          '#title' => t('<strong>Eu gostaria de me identificar.</strong> (opcional)'),
          '#title_display' => 'after',
          '#description' => t('Aceito receber newsletter e conteúdos.'),
          '#description_display' => 'invisible',
          '#required' => FALSE,
      ];

      $form['name'] = [
          '#type' => 'textfield',
          '#title' => t('Nome Completo'),
          '#title_display' => 'before',
          '#size' => 40,
          '#description' => t('Deixe seu nome completo'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Nome Completo'),
          '#states' => [
            'visible' => [
              ':input[name="identify"]' => ['checked' => TRUE],
            ],
          ],
      ];

      $form['segment'] = [
          '#type' => 'select',
          '#title' => t('Segmento'),
          '#title_display' => 'before',
          '#empty_value' => '',
          '#empty_option' => t('Selecione uma Opção'),
          '#options' => array(
              'Saneamento' => t('Saneamento'),
              'Irrigação' => t('Irrigação'),
              'Mineração' => t('Mineração'),
              'Indústria' => t('Indústria'),
              'Construção Civil' => t('Construção Civil'),
          ),
          '#description' => t('Segmento'),
          '#description_display' => 'invisible',
          '#states' => [
            'visible' => [
              ':input[name="identify"]' => ['checked' => TRUE],
            ],
          ],
      ];

      $form['email'] = [
          '#type' => 'email',
          '#title' => t('E-mail'),
          '#title_display' => 'before',
          '#size' => 40,
          '#description' => t('Deixe seu nome completo'),
          '#description_display' => 'invisible',
          '#placeholder' => t('E-mail'),
          '#states' => [
            'visible' => [
              ':input[name="identify"]' => ['checked' => TRUE],
            ],
          ],
      ];

      $form['office'] = [
          '#type' => 'select',
          '#title' => t('Cargo'),
          '#title_display' => 'before',
          '#empty_value' => '',
          '#empty_option' => t('Selecione uma Opção'),
          '#options' => array(
              'Cargo 1' => t('Cargo 1'),
              'Cargo 2' => t('Cargo 2'),
              'Cargo 3' => t('Cargo 3'),
              'Cargo 4' => t('Cargo 4'),
              'Cargo 5' => t('Cargo 5'),
          ),
          '#description' => t('Cargo'),
          '#description_display' => 'invisible',
          '#states' => [
            'visible' => [
              ':input[name="identify"]' => ['checked' => TRUE],
            ],
          ],
      ];

      $form['report'] = [
          '#type' => 'select',
          '#title' => t('Tipo de Relato'),
          '#title_display' => 'before',
          '#empty_value' => '',
          '#empty_option' => t('Selecione uma Opção'),
          '#options' => array(
              'Reclamação' => t('Reclamação'),
              'Acidente' => t('Acidente'),
          ),
          '#description' => t('Tipo de Relato'),
          '#description_display' => 'invisible',
          '#required' => TRUE,
      ];

      $form['place'] = [
          '#type' => 'textfield',
          '#title' => t('Local do Ocorrido'),
          '#title_display' => 'before',
          '#size' => 40,
          '#description' => t('Local do Ocorrido'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Local do Ocorrido'),
          '#required' => TRUE,
      ];

      $form['description'] = [
          '#type' => 'textarea',
          '#title' => t('Descrição'),
          '#title_display' => 'before',
          '#description' => t('Descrição'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Descrição'),
          '#required' => TRUE,
      ];

      $form['preview'] = [
          '#type' => 'radios',
          '#title' => t('Este relato está ligado a outro registro anterior?'),
          '#default_value' => 1,
          '#options' => [
            1 => t('Sim'),
            0 => t('Não'),
          ],
          '#title_display' => 'before',
          '#description' => t('Descrição'),
          '#description_display' => 'invisible',
          '#required' => TRUE,
      ];

      $form['protocol'] = [
          '#type' => 'textfield',
          '#title' => t('Insira o número do protocolo anterior'),
          '#title_display' => 'before',
          '#size' => 40,
          '#description' => t('Insira o número do protocolo anterior'),
          '#description_display' => 'invisible',
          '#placeholder' => t('Insira o número do protocolo anterior'),
          '#states' => [
            'visible' => [
              ':input[name="preview"]' => ['value' => 1],
            ],
          ],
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
          '#wrapper_attributes' => ['class' => ['my-custom-upload'], 'id' => ['complaint-form']],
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

      $form['#theme'] = 'pam_complaint_form';

      return $form;
    }

         /**
     * {@inheritdoc}
     */
    public function validateForm(array &$form, FormStateInterface $form_state)
    {
      if ($form_state->getValue('document')) {
        $destination = 'public://complaint_files';
        \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

        $form['document']['#upload_location'] = $destination;
        $saved_file = _file_save_upload_from_form($form['document'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
      }

    }

    public function submitFormData(array &$form, FormStateInterface $form_state)
    {

      $ajax_response = new AjaxResponse();

      $errorCount = 0;

      $uid = \Drupal::currentUser()->id();
      $nid = $form_state->getValue('nid');
      $name = $form_state->getValue('name');
      $segment = $form_state->getValue('segment');
      $email = $form_state->getValue('email');
      $office = $form_state->getValue('office');
      $type = $form_state->getValue('report');
      $location = $form_state->getValue('place');
      $description = $form_state->getValue('description');
      $protocol = $form_state->getValue('protocol');
      $identify = $form_state->getValue('identify');
      $preview = $form_state->getValue('preview');
      $current_time = \Drupal::time()->getRequestTime();
      $document = '';

      if($identify != 0 && ($name == '' || strlen($name) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('#edit-name','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-name-error', 'O campo Nome é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-name','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-name-error', ''));
      }

      if($identify != 0 && ($segment == '' || strlen($segment) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('#edit-segment','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-segment-error', 'O campo Segmento é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-segment','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-segment-error', ''));
      }

      if($identify != 0 && ($email == '' || strlen($email) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('#edit-email','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-email-error', 'O campo E-mail é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-email','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-email-error', ''));
      }

      if($identify != 0 && ($office == '' || strlen($office) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('#edit-office','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-office-error', 'O campo Cargo é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-office','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-office-error', ''));
      }

      if($type == '' || strlen($type) < 3) {
          $ajax_response->addCommand(new InvokeCommand('#edit-report','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-report-error', 'O campo Tipo Relato é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-report','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-report-error', ''));
      }

      if($location == '' || strlen($location) < 3) {
          $ajax_response->addCommand(new InvokeCommand('#edit-place','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-place-error', 'O campo Local do Ocorrido é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-place','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-place-error', ''));
      }

      if($description == '' || strlen($description) < 3) {
          $ajax_response->addCommand(new InvokeCommand('#edit-description','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-description-error', 'O campo Descrição é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-description','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-description-error', ''));
      }

      if($preview != 0 && ($protocol == '' || strlen($protocol) < 3)) {
          $ajax_response->addCommand(new InvokeCommand('#edit-protocol','addClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-protocol-error', 'O campo numero do protocolo é obrigatório'));
          $errorCount++;
      } else {
          $ajax_response->addCommand(new InvokeCommand('#edit-protocol','removeClass', ['is-invalid']));
          $ajax_response->addCommand(new HtmlCommand('#edit-protocol-error', ''));
      }

      if($errorCount > 0) {
        $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', t('Existem erros no preenchimento dos campos')));
        $this->messenger()->deleteByType('error');
        return $ajax_response;
      }

      try {

        if ($form_state->getValue('document')) {

          $destination = 'public://complaint_files';
          \Drupal::service('file_system')->prepareDirectory($destination, FileSystemInterface::CREATE_DIRECTORY);

          $form['document']['#upload_location'] = $destination;
          $saved_file = _file_save_upload_from_form($form['document'], $form_state, 0, FileSystemInterface::EXISTS_RENAME);
          if($saved_file) {
            $document = \Drupal::service('file_url_generator')->generateAbsoluteString($saved_file->getFileUri());
          }
        }

        $query = \Drupal::database()->insert('pamcomplaint');

        $query->fields([
            'uid','nid', 'name', 'segment', 'email', 'office', 'type', 'location', 'description', 'protocol', 'document_path', 'created'
        ]);

        $query->values([
            $uid, $nid, $name, $segment, $email, $office, $type, $location, $description, $protocol, $document, $current_time
        ]);

        $query->execute();

        $this->messenger()->deleteByType('error');

        $ajax_response->addCommand(new InvokeCommand('#pam-complaint-form','trigger', ['reset']));
        $ajax_response->addCommand(new InvokeCommand('.form-item-name','css', ['display', 'none']));
        $ajax_response->addCommand(new InvokeCommand('.form-item-segment','css', ['display', 'none']));
        $ajax_response->addCommand(new InvokeCommand('.form-item-email','css', ['display', 'none']));
        $ajax_response->addCommand(new InvokeCommand('.form-item-office','css', ['display', 'none']));
        $ajax_response->addCommand(new InvokeCommand('.form-item-protocol','css', ['display', 'block']));
        $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', 'Denúncia enviada com sucesso. Aguarde o nosso retorno por e-mail.'));

        $to = \Drupal::config('system.site')->get('mail');

        $identify = $identify ? 'Sim' : 'Não';
        $preview = $preview ? 'Sim' : 'Não';

        $emailMessage = "
          Dados Enviados do formulário de contato Dúvidas <br/>
          Identificado: {$identify}<br/>
          Nome Completo: {$name}<br/>
          Segmentação: {$segment}<br/>
          E-mail: {$email}<br/>
          Cargo: {$office}<br/>
          Dados Da Denúncia:<br/>
          Tipo de Relato: {$type}<br/>
          Local do Ocorrido: {$location}<br/>
          Descrição: {$description}<br/>
          Ligado a um relato anterior: {$preview}<br/>
          Protocolo anterior: {$protocol}<br/>
          Documento: {$document}<br/>
        ";

        $this->sendEmail($to, $emailMessage);


        return $ajax_response;

      } catch (\Exception $e) {
          $ajax_response = new AjaxResponse();
          $ajax_response->addCommand(new HtmlCommand('.fileUploadSuccess', 'Erro ao registrar denúncia, tente novamente mais tarde!'));
          $this->messenger()->deleteByType('error');
          return $ajax_response;
      }
    }

    /**
     * Custom method to send the email.
     */
    private function sendEmail($to, $message) {
      $module = 'pamcomplaint';
      $key = 'pam_complaint_form_submission';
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
