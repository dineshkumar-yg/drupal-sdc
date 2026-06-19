<?php

/**
 * @file
 * Build the Drupal 'main' menu to match the Sinter design (editable in admin:
 * Structure → Menus → Main navigation). Idempotent: wipes & recreates.
 *
 * Run: ddev drush php:script scripts/build_menu.php
 */

use Drupal\menu_link_content\Entity\MenuLinkContent;

$storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');

// Remove existing main-menu custom links for a clean rebuild.
$existing = $storage->loadByProperties(['menu_name' => 'main']);
foreach ($existing as $link) { $link->delete(); }
echo "cleared " . count($existing) . " existing main-menu links\n";

$mk = function (string $title, string $uri, int $weight, ?string $parent = NULL, bool $expanded = FALSE) use ($storage) {
  $link = MenuLinkContent::create([
    'title' => $title,
    'link' => ['uri' => $uri],
    'menu_name' => 'main',
    'weight' => $weight,
    'expanded' => $expanded,
    'parent' => $parent,
  ]);
  $link->save();
  return 'menu_link_content:' . $link->uuid();
};

// Placeholder route for non-navigating / not-yet-built links (renders as href="#").
$NO = 'route:<nolink>';

// 'Home' is already provided by the standard profile's `standard.front_page`
// menu link, so we start at weight 1 and do not add our own Home.
$w = 1;

$machines = $mk('Machines', $NO, $w++, NULL, TRUE);
$cats = [
  'Recycled Plastics Sand Composite', 'SMC / BMC / FRP Composite', 'TPE & Rubber Pads and Mats',
  'Recycled Plastic Pallets & Basin', 'Cattle Salt Blocks', 'Powder Metallurgy',
  'Deep Drawing & Metal Stamping', 'Punching, Trimming & Cutting', 'Hot & Cold Forging',
  'Wood Chip & Plant Fiber Pallet', 'Metal Colour Roof Tiles', 'SS Water Tank Stamping',
  'Wheel Trolley & Wheelbarrow', 'Metal Steel Doors', 'Interior Ceiling Tiles & Dry Walls',
  'EV Battery Housing & Enclosures',
];
$cw = 0;
foreach ($cats as $c) { $mk($c, $NO, $cw++, $machines); }

// Press Range is a parent only; its dropdown is built from the sh_range
// section content in _youngglobes_d_range_links() (single source of truth).
$mk('Press Range', $NO, $w++, NULL, TRUE);

$mk('Blog', $NO, $w++);

$company = $mk('Company', $NO, $w++, NULL, TRUE);
$cz = 0;
foreach (['About Us', 'Manufacturing Facility', 'Certifications', 'Global Presence', 'News & Events', 'Careers'] as $l) {
  $mk($l, $NO, $cz++, $company);
}

$mk('Contact', $NO, $w++);

echo "Main menu rebuilt: Machines(16), Press Range (parent; dropdown from sh_range content), Blog, Company(6), Contact (Home = standard.front_page).\n";
