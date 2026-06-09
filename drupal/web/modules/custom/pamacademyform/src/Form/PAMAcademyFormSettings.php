<?php

/**
 * @file
 * A form to collect subscriptions to pam academy
 */

 namespace Drupal\pamacademyform\Form;

 use Drupal\Core\Form\ConfigFormBase;
 use Drupal\Core\Form\FormStateInterface;

 class PAMAcademyFormSettings extends ConfigFormBase {

    /**
     * {@inheritdoc}
     */
     public function getFormId()
     {
        return 'pam_academy_form_settings';
     }

    /**
     * {@inheritdoc}
     */
     protected function getEditableConfigNames()
     {
        return [
            'pamacademyform.settings'
        ];
     }

    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state)
    {
        $types = node_type_get_names();
        $config = $this->config('pamacademyform.settings');
        $form['pamacademyform_types'] = [
            '#type' => 'checkboxes',
            '#title' => $this->t('The content types to enable PAM Academy Form for'),
            '#default_value' => $config->get('allowed_types'),
            '#options' => $types,
            '#description' => $this->t('On the specified node types, a PAM Academy option will be available and can ben enabled while the node is being editing.')
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state)
    {
        $selected_allowed_types = array_filter($form_state->getValue('pamacademyform_types'));
        sort($selected_allowed_types);

        $this->config('pamacademyform.settings')
            ->set('allowed_types', $selected_allowed_types)
            ->save();
        
        parent::submitForm($form, $form_state);
    }
 }