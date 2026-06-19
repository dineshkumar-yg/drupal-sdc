<?php

/**
 * @file
 * Idempotent setup: button/stat/value_prop paragraph types + fields + displays,
 * wires them onto the page builder field, and builds the Home page.
 *
 * Run: ddev drush php:script scripts/setup_value_prop.php
 */

use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\paragraphs\Entity\Paragraph;

$display_repository = \Drupal::service('entity_display.repository');

/* ----------------------------------------------------------------- helpers */

$ensure_type = function (string $id, string $label, string $desc = '') {
  if (!ParagraphsType::load($id)) {
    ParagraphsType::create(['id' => $id, 'label' => $label, 'description' => $desc])->save();
    echo "  + paragraph type: $id\n";
  }
  else {
    echo "  = paragraph type exists: $id\n";
  }
};

$ensure_storage = function (string $field, string $type, array $settings = [], int $cardinality = 1) {
  if (!FieldStorageConfig::loadByName('paragraph', $field)) {
    FieldStorageConfig::create([
      'field_name' => $field,
      'entity_type' => 'paragraph',
      'type' => $type,
      'cardinality' => $cardinality,
      'settings' => $settings,
    ])->save();
    echo "  + storage: $field ($type)\n";
  }
};

$ensure_field = function (string $bundle, string $field, string $label, bool $required = FALSE, array $settings = []) {
  if (!FieldConfig::loadByName('paragraph', $bundle, $field)) {
    FieldConfig::create([
      'field_name' => $field,
      'entity_type' => 'paragraph',
      'bundle' => $bundle,
      'label' => $label,
      'required' => $required,
      'settings' => $settings,
    ])->save();
    echo "  + field: $bundle.$field\n";
  }
};

/* --------------------------------------------------- shared field storages */

echo "Field storages...\n";
$ensure_storage('field_label', 'string');
$ensure_storage('field_url', 'link');
$ensure_storage('field_style', 'list_string', ['allowed_values' => ['primary' => 'Primary', 'ghost' => 'Ghost']]);
$ensure_storage('field_number', 'string');
$ensure_storage('field_accent', 'string');
// value_prop scalar fields.
$ensure_storage('field_vp_title', 'string');
$ensure_storage('field_vp_title_accent', 'string');
$ensure_storage('field_vp_description', 'string_long');
$ensure_storage('field_vp_trust_title', 'string');
$ensure_storage('field_vp_trust_accent', 'string');
$ensure_storage('field_vp_trust_description', 'string_long');
// Nested reference fields (reused by hero_banner + value_prop).
$ensure_storage('field_buttons', 'entity_reference_revisions', ['target_type' => 'paragraph'], -1);
$ensure_storage('field_stats', 'entity_reference_revisions', ['target_type' => 'paragraph'], -1);

/* ----------------------------------------------------------- button + stat */

echo "Paragraph types...\n";
$ensure_type('button', 'Button', 'CTA button: label + url + style.');
$ensure_type('stat', 'Stat', 'Single stat: number + accent + label.');
$ensure_type('value_prop', 'Value Proposition', 'Light intro section: heading, description, CTAs, stats, trust line.');

echo "Fields...\n";
// button.
$ensure_field('button', 'field_label', 'Label', TRUE);
$ensure_field('button', 'field_url', 'URL');
$ensure_field('button', 'field_style', 'Style');
// stat.
$ensure_field('stat', 'field_number', 'Number', TRUE);
$ensure_field('stat', 'field_accent', 'Accent');
$ensure_field('stat', 'field_label', 'Label', TRUE);
// value_prop scalars.
$ensure_field('value_prop', 'field_vp_title', 'Title', TRUE);
$ensure_field('value_prop', 'field_vp_title_accent', 'Title accent');
$ensure_field('value_prop', 'field_vp_description', 'Description');
$ensure_field('value_prop', 'field_vp_trust_title', 'Trust title');
$ensure_field('value_prop', 'field_vp_trust_accent', 'Trust accent');
$ensure_field('value_prop', 'field_vp_trust_description', 'Trust description');
// value_prop nested refs.
$ensure_field('value_prop', 'field_buttons', 'Buttons', FALSE, [
  'handler' => 'default:paragraph',
  'handler_settings' => ['target_bundles' => ['button' => 'button'], 'negate' => 0],
]);
$ensure_field('value_prop', 'field_stats', 'Stats', FALSE, [
  'handler' => 'default:paragraph',
  'handler_settings' => ['target_bundles' => ['stat' => 'stat'], 'negate' => 0],
]);

/* --------------------------- fix hero_banner buttons/stats target bundles  */

foreach (['field_buttons' => 'button', 'field_stats' => 'stat'] as $f => $target) {
  $fc = FieldConfig::loadByName('paragraph', 'hero_banner', $f);
  if ($fc) {
    $s = $fc->getSettings();
    $s['handler'] = 'default:paragraph';
    $s['handler_settings']['target_bundles'] = [$target => $target];
    $s['handler_settings']['negate'] = 0;
    $fc->setSettings($s)->save();
    echo "  ~ hero_banner.$f now targets $target\n";
  }
}

/* ----------------------------------------------------- form + view display */

$form_components = [
  'button' => [
    'field_label' => ['type' => 'string_textfield', 'weight' => 0],
    'field_url' => ['type' => 'link_default', 'weight' => 1],
    'field_style' => ['type' => 'options_select', 'weight' => 2],
  ],
  'stat' => [
    'field_number' => ['type' => 'string_textfield', 'weight' => 0],
    'field_accent' => ['type' => 'string_textfield', 'weight' => 1],
    'field_label' => ['type' => 'string_textfield', 'weight' => 2],
  ],
  'value_prop' => [
    'field_vp_title' => ['type' => 'string_textfield', 'weight' => 0],
    'field_vp_title_accent' => ['type' => 'string_textfield', 'weight' => 1],
    'field_vp_description' => ['type' => 'string_textarea', 'weight' => 2],
    'field_buttons' => ['type' => 'paragraphs', 'weight' => 3],
    'field_stats' => ['type' => 'paragraphs', 'weight' => 4],
    'field_vp_trust_title' => ['type' => 'string_textfield', 'weight' => 5],
    'field_vp_trust_accent' => ['type' => 'string_textfield', 'weight' => 6],
    'field_vp_trust_description' => ['type' => 'string_textarea', 'weight' => 7],
  ],
];

// Scalars rendered through content.* in the template -> keep visible (label hidden).
// Nested refs read via paragraph.field_* in the template -> hide from view display.
$view_hidden = ['field_buttons', 'field_stats'];

foreach ($form_components as $bundle => $components) {
  $fd = $display_repository->getFormDisplay('paragraph', $bundle, 'default');
  $vd = $display_repository->getViewDisplay('paragraph', $bundle, 'default');
  $weight = 0;
  foreach ($components as $name => $cfg) {
    $fd->setComponent($name, $cfg);
    if (in_array($name, $view_hidden, TRUE)) {
      $vd->removeComponent($name);
    }
    else {
      $vd->setComponent($name, ['type' => strpos($name, 'description') ? 'basic_string' : 'string', 'label' => 'hidden', 'weight' => $weight++]);
    }
  }
  $fd->save();
  $vd->save();
  echo "  ~ displays saved: $bundle\n";
}

/* --------------------- enable bundles on the page builder field (Home) ---- */

$hero_field = FieldConfig::loadByName('node', 'page', 'field_hero_section');
if ($hero_field) {
  $s = $hero_field->getSettings();
  $s['handler_settings']['target_bundles'] = [
    'hero_banner' => 'hero_banner',
    'value_prop' => 'value_prop',
    'feature_card' => 'feature_card',
    'key_advantage' => 'key_advantage',
  ];
  foreach (['hero_banner', 'value_prop', 'feature_card', 'key_advantage'] as $i => $b) {
    $s['handler_settings']['target_bundles_drag_drop'][$b] = ['weight' => $i, 'enabled' => TRUE];
  }
  $hero_field->setSettings($s)->save();
  echo "  ~ node.page.field_hero_section now allows hero_banner, value_prop, feature_card, key_advantage\n";
}

echo "Structure done.\n";
