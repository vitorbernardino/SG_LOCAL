<?php declare(strict_types = 1);

namespace Drupal\key_value_field\Plugin\Field\FieldType;

use Drupal\Component\Utility\Random;
use Drupal\Core\Field\Attribute\FieldType;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\TypedData\DataDefinition;

#[FieldType(
  id: 'key_value_field',
  label: new TranslatableMarkup('Key Value Field'),
  category: 'General',
  default_widget: 'key_value_field',
  default_formatter: 'key_value_field_default',
)]
final class KeyValueFieldItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public function isEmpty(): bool {
    return $this->first_value === NULL && $this->second_value === NULL;
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition): array {

    $properties['first_value'] = DataDefinition::create('string')
      ->setLabel(t('First Value'));
    $properties['second_value'] = DataDefinition::create('string')
      ->setLabel(t('Second Value'));

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function getConstraints(): array {
    $constraints = parent::getConstraints();

    // @todo Add more constraints here.
    return $constraints;
  }

  /**
   * {@inheritdoc}
   */
  public static function schema(FieldStorageDefinitionInterface $field_definition): array {

    $columns = [
      'first_value' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'second_value' => [
        'type' => 'varchar',
        'length' => 255,
      ],
    ];

    $schema = [
      'columns' => $columns,
      // @DCG Add indexes here if necessary.
    ];

    return $schema;
  }

  /**
   * {@inheritdoc}
   */
  public static function generateSampleValue(FieldDefinitionInterface $field_definition): array {

    $random = new Random();

    $values['first_value'] = $random->word(mt_rand(1, 255));

    $values['second_value'] = $random->word(mt_rand(1, 255));

    return $values;
  }

}
