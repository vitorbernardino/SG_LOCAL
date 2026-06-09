<?php declare(strict_types = 1);

namespace Drupal\key_value_field\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\Validator\ConstraintViolationInterface;

#[FieldWidget(
  id: 'key_value_field',
  label: new TranslatableMarkup('Key Value Field'),
  field_types: ['key_value_field'],
)]
final class KeyValueFieldWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {

    $element['first_value'] = [
      '#type' => 'textfield',
      '#title' => $this->t('First Value'),
      '#default_value' => $items[$delta]->first_value ?? NULL,
      '#size' => 20,
    ];

    $element['second_value'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Second Value'),
      '#default_value' => $items[$delta]->second_value ?? NULL,
      '#size' => 20,
    ];

    $element['#theme_wrappers'] = ['container', 'form_element'];
    $element['#attributes']['class'][] = 'container-inline';
    $element['#attributes']['class'][] = 'key-value-field-elements';
    $element['#attached']['library'][] = 'key_value_field/key_value_field';

    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function errorElement(array $element, ConstraintViolationInterface $error, array $form, FormStateInterface $form_state): array|bool {
    $element = parent::errorElement($element, $error, $form, $form_state);
    if ($element === FALSE) {
      return FALSE;
    }
    $error_property = explode('.', $error->getPropertyPath())[1];
    return $element[$error_property];
  }

  /**
   * {@inheritdoc}
   */
  public function massageFormValues(array $values, array $form, FormStateInterface $form_state): array {
    foreach ($values as $delta => $value) {
      if ($value['first_value'] === '') {
        $values[$delta]['first_value'] = NULL;
      }
      if ($value['second_value'] === '') {
        $values[$delta]['second_value'] = NULL;
      }
    }
    return $values;
  }

}
