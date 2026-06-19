<?php

/**
 * @file
 * Add a CMS-editable product list to category cards for the mega menu:
 * new `cat_product` paragraph type (ton + name) + `field_products` /
 * `field_short` on `cat_card`. Idempotent.
 *
 * Run: ddev drush php:script scripts/setup_mega_products.php
 */

use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;

$display_repository = \Drupal::service('entity_display.repository');

// Storages.
if (!FieldStorageConfig::loadByName('paragraph', 'field_products')) {
  FieldStorageConfig::create([
    'field_name' => 'field_products', 'entity_type' => 'paragraph',
    'type' => 'entity_reference_revisions', 'cardinality' => -1,
    'settings' => ['target_type' => 'paragraph'],
  ])->save();
  echo "+ storage field_products\n";
}
if (!FieldStorageConfig::loadByName('paragraph', 'field_short')) {
  FieldStorageConfig::create([
    'field_name' => 'field_short', 'entity_type' => 'paragraph', 'type' => 'string', 'cardinality' => 1,
  ])->save();
  echo "+ storage field_short\n";
}

// cat_product type (reuses field_number = ton, field_title = name).
if (!ParagraphsType::load('cat_product')) {
  ParagraphsType::create(['id' => 'cat_product', 'label' => 'Catalogue Product', 'description' => 'Tonnage + product name for the mega menu.'])->save();
  echo "+ type cat_product\n";
}
$ensure_field = function (string $bundle, string $field, string $label, array $settings = []) {
  if (!FieldConfig::loadByName('paragraph', $bundle, $field)) {
    FieldConfig::create([
      'field_name' => $field, 'entity_type' => 'paragraph', 'bundle' => $bundle,
      'label' => $label, 'settings' => $settings,
    ])->save();
    echo "  + field: $bundle.$field\n";
  }
};
$ensure_field('cat_product', 'field_number', 'Tonnage');
$ensure_field('cat_product', 'field_title', 'Product name');

// Extend cat_card.
$ensure_field('cat_card', 'field_short', 'Short label');
$ensure_field('cat_card', 'field_products', 'Products', [
  'handler' => 'default:paragraph',
  'handler_settings' => ['target_bundles' => ['cat_product' => 'cat_product'], 'negate' => 0],
]);

// Form displays.
$fd = $display_repository->getFormDisplay('paragraph', 'cat_product', 'default');
$fd->setComponent('field_number', ['type' => 'string_textfield', 'weight' => 0]);
$fd->setComponent('field_title', ['type' => 'string_textfield', 'weight' => 1]);
$fd->save();

$fd2 = $display_repository->getFormDisplay('paragraph', 'cat_card', 'default');
$fd2->setComponent('field_short', ['type' => 'string_textfield', 'weight' => 6]);
$fd2->setComponent('field_products', ['type' => 'paragraphs', 'weight' => 7]);
$fd2->save();

echo "Done.\n";
