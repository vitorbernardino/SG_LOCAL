<?php declare(strict_types = 1);

namespace Drupal\key_value_field\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

#[FieldFormatter(
  id: 'key_value_field_default',
  label: new TranslatableMarkup('Default'),
  field_types: ['key_value_field'],
)]
final class KeyValueFieldDefaultFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    foreach ($items as $delta => $item) {

      if ($item->first_value) {
        $element[$delta]['first_value'] = [
          '#type' => 'item',
          '#title' => $this->t('First Value'),
          '#markup' => $item->first_value,
        ];
      }

      if ($item->second_value) {
        $element[$delta]['second_value'] = [
          '#type' => 'item',
          '#title' => $this->t('Second Value'),
          '#markup' => $item->second_value,
        ];
      }

    }

    return $element;
  }

}
