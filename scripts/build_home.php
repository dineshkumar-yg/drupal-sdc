<?php

/**
 * @file
 * Idempotent: build a Value Proposition paragraph (with nested Button/Stat),
 * attach it to the Home node (nid 2) after the hero, and set the site front page.
 *
 * Run: ddev drush php:script scripts/build_home.php
 */

use Drupal\node\Entity\Node;
use Drupal\paragraphs\Entity\Paragraph;

$node = Node::load(2);
if (!$node) {
  echo "Home node (nid 2) not found.\n";
  return;
}

// Skip if a value_prop is already attached (idempotent).
foreach ($node->get('field_hero_section') as $item) {
  if ($item->entity && $item->entity->bundle() === 'value_prop') {
    echo "= value_prop already attached to Home node — nothing to do.\n";
    return;
  }
}

$mk = function (string $bundle, array $values) {
  $p = Paragraph::create(['type' => $bundle] + $values);
  $p->save();
  return $p;
};

// Nested buttons.
$btn1 = $mk('button', [
  'field_label' => 'Explore Machines',
  'field_url' => ['uri' => 'internal:/hydraulic-press-machines'],
  'field_style' => 'primary',
]);
$btn2 = $mk('button', [
  'field_label' => 'Request a Quote',
  'field_url' => ['uri' => 'internal:/contact'],
  'field_style' => 'ghost',
]);

// Nested stats.
$stat1 = $mk('stat', ['field_number' => '32', 'field_accent' => '+', 'field_label' => 'Years of engineering']);
$stat2 = $mk('stat', ['field_number' => '100–3000', 'field_accent' => 'T', 'field_label' => 'Press capacity range']);
$stat3 = $mk('stat', ['field_number' => '16', 'field_accent' => '', 'field_label' => 'Press application lines']);

// The value_prop wrapper.
$vp = $mk('value_prop', [
  'field_vp_title' => 'Hydraulic Presses Engineered for Demanding',
  'field_vp_title_accent' => 'Production Environments',
  'field_vp_description' => "Backed by 32 years of industrial manufacturing experience, Sinter Hydraulics builds high-tonnage press systems — 100T to 3000T for the world's most demanding production environments.",
  'field_buttons' => [$btn1, $btn2],
  'field_stats' => [$stat1, $stat2, $stat3],
  'field_vp_trust_title' => 'Trusted by manufacturers across',
  'field_vp_trust_accent' => '22 countries',
  'field_vp_trust_description' => 'Sinter Hydraulics press machines are operating across advanced and emerging industrial markets worldwide.',
]);

// Append after the existing hero.
$node->get('field_hero_section')->appendItem($vp);
$node->save();
echo "+ value_prop paragraph attached to Home node (nid 2).\n";

// Set the site front page to the Home node.
\Drupal::configFactory()->getEditable('system.site')->set('page.front', '/node/2')->save();
echo "~ front page set to /node/2.\n";
