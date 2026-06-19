<?php

/**
 * @file
 * Idempotent: create all Sinter home-page paragraph types (11 sections +
 * 7 nested item types), reusing existing button/stat types and field storages.
 *
 * Run: ddev drush php:script scripts/setup_sinter.php
 */

use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;

$display_repository = \Drupal::service('entity_display.repository');

$ensure_type = function (string $id, string $label, string $desc = '') {
  if (!ParagraphsType::load($id)) {
    ParagraphsType::create(['id' => $id, 'label' => $label, 'description' => $desc])->save();
    echo "  + type: $id\n";
  }
};

$ensure_storage = function (string $field, string $type, array $settings = [], int $card = 1) {
  if (!FieldStorageConfig::loadByName('paragraph', $field)) {
    FieldStorageConfig::create([
      'field_name' => $field, 'entity_type' => 'paragraph', 'type' => $type,
      'cardinality' => $card, 'settings' => $settings,
    ])->save();
    echo "  + storage: $field ($type)\n";
  }
};

$ensure_field = function (string $bundle, string $field, string $label, array $settings = [], bool $required = FALSE) {
  if (!FieldConfig::loadByName('paragraph', $bundle, $field)) {
    FieldConfig::create([
      'field_name' => $field, 'entity_type' => 'paragraph', 'bundle' => $bundle,
      'label' => $label, 'required' => $required, 'settings' => $settings,
    ])->save();
    echo "  + field: $bundle.$field\n";
  }
};

/* helper: build ERR handler settings for a target bundle */
$err = fn(string $target) => [
  'handler' => 'default:paragraph',
  'handler_settings' => ['target_bundles' => [$target => $target], 'negate' => 0],
];

/* ---------------------------------------------------------------- storages */
echo "Storages...\n";
$ensure_storage('field_eyebrow', 'string');
$ensure_storage('field_badge', 'string');
$ensure_storage('field_code', 'string');
$ensure_storage('field_stroke', 'string');
$ensure_storage('field_daylight', 'string');
$ensure_storage('field_bolster', 'string');
$ensure_storage('field_configs', 'integer');
$ensure_storage('field_more_count', 'integer');
$ensure_storage('field_featured', 'boolean');
$ensure_storage('field_items', 'entity_reference_revisions', ['target_type' => 'paragraph'], -1);
$ensure_storage('field_legend', 'entity_reference_revisions', ['target_type' => 'paragraph'], -1);
// Reused (already exist): field_title, field_description, field_image, field_icon,
// field_label, field_url, field_style, field_number, field_accent, field_title_accent,
// field_buttons, field_stats.

// Make sure cta button styles exist.
$style = FieldStorageConfig::loadByName('paragraph', 'field_style');
if ($style) {
  $style->setSetting('allowed_values', [
    'primary' => 'Primary', 'ghost' => 'Ghost', 'light' => 'Light', 'line' => 'Outline',
  ])->save();
  echo "  ~ field_style values updated\n";
}

/* ------------------------------------------------------------ nested types */
echo "Nested item types...\n";
$ensure_type('icon_stat', 'Icon Stat', 'Icon + big + small.');
$ensure_field('icon_stat', 'field_icon', 'Icon');
$ensure_field('icon_stat', 'field_number', 'Big');
$ensure_field('icon_stat', 'field_label', 'Small');

$ensure_type('flag', 'Country Flag', 'ISO code + name.');
$ensure_field('flag', 'field_code', 'ISO code');
$ensure_field('flag', 'field_label', 'Name');

$ensure_type('cat_card', 'Category Card', 'Product category card.');
$ensure_field('cat_card', 'field_title', 'Title');
$ensure_field('cat_card', 'field_image', 'Thumbnail');
$ensure_field('cat_card', 'field_description', 'Blurb');
$ensure_field('cat_card', 'field_badge', 'Badge (range)');
$ensure_field('cat_card', 'field_configs', 'Configurations');
$ensure_field('cat_card', 'field_featured', 'Featured');

$ensure_type('why_item', 'Why Item', 'Icon + title + description.');
$ensure_field('why_item', 'field_icon', 'Icon');
$ensure_field('why_item', 'field_title', 'Title');
$ensure_field('why_item', 'field_description', 'Description');

$ensure_type('range_item', 'Range Platform', 'Press platform + specs.');
$ensure_field('range_item', 'field_title', 'Model');
$ensure_field('range_item', 'field_number', 'Tons');
$ensure_field('range_item', 'field_stroke', 'Stroke');
$ensure_field('range_item', 'field_daylight', 'Daylight');
$ensure_field('range_item', 'field_bolster', 'Bolster');
$ensure_field('range_item', 'field_image', 'Photo');

$ensure_type('industry', 'Industry', 'Image + title.');
$ensure_field('industry', 'field_title', 'Title');
$ensure_field('industry', 'field_image', 'Image');

$ensure_type('cert', 'Certification', 'Logo image.');
$ensure_field('cert', 'field_image', 'Logo');
$ensure_field('cert', 'field_label', 'Alt');

/* ----------------------------------------------------------- section types */
echo "Section types...\n";
$sections = [
  'sh_hero' => ['SH Hero', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_title_accent' => 'Title accent', 'field_description' => 'Sub', 'field_image' => 'Background']],
  'sh_trust' => ['SH Trust Bar', []],
  'sh_flags' => ['SH Flags', ['field_title' => 'Title', 'field_title_accent' => 'Title accent', 'field_description' => 'Description']],
  'sh_cats' => ['SH Product Categories', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_description' => 'Intro']],
  'sh_why' => ['SH Why Choose', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_description' => 'Description', 'field_image' => 'Image']],
  'sh_range' => ['SH Press Range', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title']],
  'sh_industries' => ['SH Industries', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_description' => 'Intro']],
  'sh_about' => ['SH About', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_title_accent' => 'Title accent', 'field_description' => 'Description', 'field_image' => 'Image']],
  'sh_certs' => ['SH Certifications', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_description' => 'Intro']],
  'sh_global' => ['SH Global Presence', ['field_eyebrow' => 'Eyebrow', 'field_title' => 'Title', 'field_title_accent' => 'Title accent', 'field_description' => 'Description', 'field_image' => 'Map', 'field_more_count' => 'Legend +N']],
  'sh_cta' => ['SH CTA Strip', ['field_title' => 'Title']],
];
foreach ($sections as $id => [$label, $fields]) {
  $ensure_type($id, $label);
  foreach ($fields as $f => $l) {
    $ensure_field($id, $f, $l);
  }
}

// ERR child fields per section.
$ensure_field('sh_hero', 'field_buttons', 'Buttons', $err('button'));
$ensure_field('sh_hero', 'field_stats', 'Specs', $err('stat'));
$ensure_field('sh_trust', 'field_items', 'Items', $err('icon_stat'));
$ensure_field('sh_flags', 'field_items', 'Flags', $err('flag'));
$ensure_field('sh_cats', 'field_items', 'Cards', $err('cat_card'));
$ensure_field('sh_why', 'field_items', 'Items', $err('why_item'));
$ensure_field('sh_range', 'field_items', 'Platforms', $err('range_item'));
$ensure_field('sh_industries', 'field_items', 'Industries', $err('industry'));
$ensure_field('sh_about', 'field_stats', 'Stats', $err('stat'));
$ensure_field('sh_about', 'field_buttons', 'Buttons', $err('button'));
$ensure_field('sh_certs', 'field_items', 'Certs', $err('cert'));
$ensure_field('sh_global', 'field_items', 'Map stats', $err('icon_stat'));
$ensure_field('sh_global', 'field_legend', 'Legend', $err('flag'));
$ensure_field('sh_cta', 'field_buttons', 'Buttons', $err('button'));

/* --------------------------------------------- minimal form displays (edit) */
echo "Form displays...\n";
$widget = function (string $type) {
  return match (TRUE) {
    str_contains($type, 'string_long') => 'string_textarea',
    default => 'string_textfield',
  };
};
$all_bundles = array_merge(array_keys($sections), [
  'icon_stat', 'flag', 'cat_card', 'why_item', 'range_item', 'industry', 'cert',
]);
foreach ($all_bundles as $bundle) {
  $fd = $display_repository->getFormDisplay('paragraph', $bundle, 'default');
  $defs = \Drupal::service('entity_field.manager')->getFieldDefinitions('paragraph', $bundle);
  $w = 0;
  foreach ($defs as $name => $def) {
    if (!$def instanceof FieldConfig) { continue; }
    $type = $def->getType();
    $cfg = match ($type) {
      'image' => ['type' => 'image_image', 'weight' => $w],
      'link' => ['type' => 'link_default', 'weight' => $w],
      'boolean' => ['type' => 'boolean_checkbox', 'weight' => $w],
      'integer' => ['type' => 'number', 'weight' => $w],
      'list_string' => ['type' => 'options_select', 'weight' => $w],
      'string_long' => ['type' => 'string_textarea', 'weight' => $w],
      'entity_reference_revisions' => ['type' => 'paragraphs', 'weight' => $w],
      default => ['type' => 'string_textfield', 'weight' => $w],
    };
    $fd->setComponent($name, $cfg);
    $w++;
  }
  $fd->save();
}
echo "Done.\n";
