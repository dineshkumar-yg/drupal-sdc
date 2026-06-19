<?php

/**
 * @file
 * Build the full Sinter home page: managed image files + all section
 * paragraphs (with nested items) on the Home node (nid 2). Re-running
 * replaces the page builder field contents. Idempotent for files.
 *
 * Run: ddev drush php:script scripts/build_sinter_home.php
 */

use Drupal\node\Entity\Node;
use Drupal\file\Entity\File;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\field\Entity\FieldConfig;

$node = Node::load(2);
if (!$node) { echo "Home node (nid 2) not found.\n"; return; }

/* ----- managed file helper (idempotent by uri) ----- */
$fileStorage = \Drupal::entityTypeManager()->getStorage('file');
$file = function (string $rel) use ($fileStorage) {
  $uri = 'public://sinter/' . $rel;
  $existing = $fileStorage->loadByProperties(['uri' => $uri]);
  if ($existing) { return reset($existing); }
  $f = File::create(['uri' => $uri, 'status' => 1]);
  $f->save();
  return $f;
};
$img = function (string $rel, string $alt = '') use ($file) {
  return ['target_id' => $file($rel)->id(), 'alt' => $alt];
};
$mk = function (string $bundle, array $values) {
  $p = Paragraph::create(['type' => $bundle] + $values);
  $p->save();
  return $p;
};
$btn = fn(string $label, string $path, string $style) => $mk('button', [
  'field_label' => $label, 'field_url' => ['uri' => 'internal:' . $path], 'field_style' => $style,
]);
$stat = fn(string $num, string $accent, string $label) => $mk('stat', [
  'field_number' => $num, 'field_accent' => $accent, 'field_label' => $label,
]);
$iconstat = fn(string $icon, string $big, string $small) => $mk('icon_stat', [
  'field_icon' => $icon, 'field_number' => $big, 'field_label' => $small,
]);
$flag = fn(string $code, string $name) => $mk('flag', ['field_code' => $code, 'field_label' => $name]);

$sections = [];

/* ============================================================== HERO */
$sections[] = $mk('sh_hero', [
  'field_eyebrow' => 'Hydraulic Press Machines · Made in India',
  'field_title' => 'Hydraulic Presses Engineered for Demanding',
  'field_title_accent' => 'Production Environments',
  'field_description' => "Backed by 32 years of industrial manufacturing experience, Sinter Hydraulics builds high-tonnage press systems - 100T to 3000T for the world's most demanding production environments.",
  'field_image' => $img('home-banner.png', 'Sinter manufacturing facility'),
  'field_buttons' => [$btn('Explore Machines', '/machines', 'primary'), $btn('Request a Quote', '/contact', 'ghost')],
  'field_stats' => [$stat('32', '+', 'Years of engineering'), $stat('100–3000', 'T', 'Press capacity range'), $stat('16', '', 'Press application lines')],
]);

/* ============================================================== TRUST */
$sections[] = $mk('sh_trust', [
  'field_items' => [
    $iconstat('calendar', '32+ Years', 'Manufacturing experience'),
    $iconstat('globe', '22 Countries', 'Export installations'),
    $iconstat('layers', '16 Categories', 'Press application lines'),
    $iconstat('gauge', '100–3000T', 'Capacity range'),
  ],
]);

/* ============================================================== FLAGS */
$countries = [
  ['in', 'India'], ['au', 'Australia'], ['nl', 'Netherlands'], ['fr', 'France'], ['ca', 'Canada'],
  ['za', 'South Africa'], ['am', 'Armenia'], ['dz', 'Algeria'], ['id', 'Indonesia'], ['tl', 'Timor-Leste'],
  ['np', 'Nepal'], ['ug', 'Uganda'], ['sn', 'Senegal'], ['et', 'Ethiopia'], ['bb', 'Barbados'],
  ['sr', 'Suriname'], ['bq', 'Bonaire'], ['cw', 'Curaçao'], ['gy', 'Guyana'], ['zw', 'Zimbabwe'],
];
$flagItems = array_map(fn($c) => $flag($c[0], $c[1]), $countries);
$sections[] = $mk('sh_flags', [
  'field_title' => 'Trusted by manufacturers across',
  'field_title_accent' => '22 countries',
  'field_description' => 'Sinter Hydraulics press machines are operating across advanced and emerging industrial markets worldwide.',
  'field_items' => $flagItems,
]);

/* ============================================================== CATEGORIES */
$cats = [
  ['Recycled Plastics Sand Composite', '01-decking.jpg', '100–630T', 16, TRUE,  'High-precision presses for recycled plastic sand composite for value-added construction products.'],
  ['SMC / BMC / FRP Composite',         '02-smc.jpg',     '200–2000T', 21, FALSE, 'Compression moulding presses for fibre-reinforced composite components.'],
  ['TPE & Rubber Pads and Mats',        '03-tpe.jpg',     '200–2000T', 9,  FALSE, 'Moulding presses for TPE, rubber and NVH automotive components.'],
  ['Recycled Plastic Pallets & Basin',  '04-pallet.jpg',  '315–1600T', 5,  FALSE, 'Presses for recycled plastic pallets and industrial basin tubs.'],
  ['Cattle Salt Blocks',                '05-cattle.jpg',  '315–1000T', 7,  FALSE, 'Compaction presses for mineral and nutritional livestock salt blocks.'],
  ['Powder Metallurgy',                 'gears.jpg',      '200–1600T', 27, TRUE,  'Precision compaction presses for sintered gears, bushings, bearings and structural metal parts.'],
  ['Deep Drawing & Metal Stamping',     '07-deepdraw.jpg','100–1250T', 21, TRUE,  'Deep-draw and stamping presses for cookware, automotive panels, tanks and sheet-metal forming.'],
  ['Punching, Trimming & Cutting',      '08-punch.jpg',   '100–1000T', 9,  FALSE, 'Trimming and blanking presses for forged, cast and moulded parts.'],
  ['Hot & Cold Forging',                '09-forging.jpg', '315–1600T', 13, FALSE, 'Forging presses for high-strength automotive and aerospace parts.'],
  ['Wood Chip & Plant Fiber Pallet',    '10-wood.jpg',    '1000–1600T', 7, FALSE, 'Moulding presses for wood-chip and plant-fibre pallets and boards.'],
  ['Metal Colour Roof Tiles',           '11-rooftile.jpg','315T',      1,  FALSE, 'Forming presses for stone-coated metal roof tiles.'],
  ['SS Water Tank Stamping',            '12-watertank.jpg','800T',     1,  FALSE, 'Stamping presses for stainless steel sectional water-tank plates.'],
  ['Wheel Trolley & Wheelbarrow',       '13-trolley.jpg', '200–400T',  2,  FALSE, 'Forming and edge-cutting presses for trolley and wheelbarrow trays.'],
  ['Metal Steel Doors',                 '14-doors.jpg',   '3000T',     1,  FALSE, '3000-tonne embossing presses for steel security and entry doors.'],
  ['Interior Ceiling Tiles & Dry Walls','15-ceiling.jpg', '315–1600T', 8,  FALSE, 'Presses for acoustic ceiling tiles, gypsum panels and partition boards.'],
  ['EV Battery Housing & Enclosures',   '16-ev.jpg',      '400–800T',  2,  FALSE, 'Forming presses for EV battery housings and underbody shields.'],
];
$catItems = [];
foreach ($cats as [$name, $thumb, $badge, $configs, $featured, $blurb]) {
  $catItems[] = $mk('cat_card', [
    'field_title' => $name,
    'field_image' => $img('c/' . $thumb, $name),
    'field_description' => $blurb,
    'field_badge' => $badge,
    'field_configs' => $configs,
    'field_featured' => $featured ? 1 : 0,
  ]);
}
$sections[] = $mk('sh_cats', [
  'field_eyebrow' => 'Press Systems',
  'field_title' => 'One Versatile Solution. Multiple application.',
  'field_description' => 'From recycled composites to powder metallurgy, our hydraulic presses are engineered around your product and production goals.',
  'field_items' => $catItems,
]);

/* ============================================================== WHY */
$why = [
  ['target', 'Precision Engineering', 'Industrial-grade components and tight tolerances for repeatable, accurate forming.'],
  ['shield', 'Robust Construction', 'Heavy-duty welded frames built to withstand continuous, high-tonnage production.'],
  ['cpu', 'Automation Ready', 'PLC, HMI, IOT and Industry 4.0 integration options for smarter, safer operation.'],
  ['globe', 'Global Standards', 'Engineered to international quality and safety standards for export markets.'],
];
$whyItems = array_map(fn($w) => $mk('why_item', [
  'field_icon' => $w[0], 'field_title' => $w[1], 'field_description' => $w[2],
]), $why);
$sections[] = $mk('sh_why', [
  'field_eyebrow' => 'Why Sinter Hydraulics',
  'field_title' => 'Engineering excellence in every machine.',
  'field_description' => 'Each press is built with structural stability, process discipline and practical industrial functionality — designed to perform reliably under intensive working conditions.',
  'field_image' => $img('why-sinter.png', 'Sinter Hydraulics manufacturing facility'),
  'field_items' => $whyItems,
]);

/* ============================================================== RANGE */
$models = [
  ['SM 100 HP', '100', '300', '500', '600 × 600'],
  ['SM 200 HP', '200', '350', '580', '750 × 750'],
  ['SM 315 HP', '315', '400', '650', '900 × 900'],
  ['SM 400 HP', '400', '430', '700', '1000 × 1000'],
  ['SM 500 HP', '500', '460', '750', '1100 × 1100'],
  ['SM 630 HP', '630', '500', '800', '1200 × 1200'],
  ['SM 800 HP', '800', '530', '850', '1300 × 1300'],
  ['SM 1000 HP', '1000', '560', '920', '1450 × 1450'],
  ['SM 1250 HP', '1250', '600', '1000', '1600 × 1600'],
  ['SM 1600 HP', '1600', '640', '1100', '1800 × 1800'],
  ['SM 2000 HP', '2000', '700', '1200', '2000 × 2000'],
  ['SM 3000 HP', '3000', '800', '1400', '2500 × 2500'],
];
$rangeItems = array_map(fn($m) => $mk('range_item', [
  'field_title' => $m[0], 'field_number' => $m[1], 'field_stroke' => $m[2],
  'field_daylight' => $m[3], 'field_bolster' => $m[4],
]), $models);
$sections[] = $mk('sh_range', [
  'field_eyebrow' => 'The Range',
  'field_title' => 'Proven press platforms, 100T to 3000T.',
  'field_items' => $rangeItems,
]);

/* ============================================================== INDUSTRIES */
$inds = [
  ['01-automotive.png', 'Automotive'], ['02-aerospace.png', 'Aerospace'], ['03-emobility.png', 'E-Mobility'],
  ['04-agriculture.png', 'Agriculture'], ['05-railway.png', 'Railway'], ['06-appliance.png', 'Home Appliance'],
  ['07-hvac.png', 'HVAC'], ['08-construction.png', 'Construction'], ['09-medical.png', 'Medical'],
  ['10-defence.png', 'Defence'], ['11-forging.png', 'Forging'], ['12-sintered.png', 'Sintered Parts'],
];
$indItems = array_map(fn($i) => $mk('industry', [
  'field_title' => $i[1], 'field_image' => $img('ind/' . $i[0], $i[1]),
]), $inds);
$sections[] = $mk('sh_industries', [
  'field_eyebrow' => 'Sectors & Industries We Serve',
  'field_title' => 'Powering production across every sector.',
  'field_description' => 'From automotive and aerospace to forging and sintered parts, our presses run wherever precision forming matters.',
  'field_items' => $indItems,
]);

/* ============================================================== ABOUT */
$sections[] = $mk('sh_about', [
  'field_eyebrow' => 'Designed. Manufactured. Supported.',
  'field_title' => '32 years of manufacturing excellence,',
  'field_title_accent' => 'built into every press',
  'field_description' => 'From our green-field facility in India, Sinter Hydraulics delivers high-performance hydraulic press solutions engineered for structural stability, operational efficiency and consistent production capability across diverse industrial applications.',
  'field_image' => $img('designed-manufactured.jpg', 'Sinter Hydraulics facility'),
  'field_stats' => [$stat('22', '', 'Export countries'), $stat('150', '', 'Press configurations'), $stat('24/7', '', 'Technical support')],
  'field_buttons' => [$btn('Talk to our experts', '/contact', 'primary')],
]);

/* ============================================================== CERTS */
$certs = [
  ['cert-ce.jpg', 'CE'], ['cert-csa.jpg', 'CSA'], ['cert-sgs.jpg', 'SGS'],
  ['cert-bureau-veritas.jpg', 'Bureau Veritas'], ['cert-standards-australia.jpg', 'Standards Australia'], ['cert-zed.jpg', 'MSME ZED'],
];
$certItems = array_map(fn($c) => $mk('cert', [
  'field_image' => $img('c/' . $c[0], $c[1]), 'field_label' => $c[1],
]), $certs);
$sections[] = $mk('sh_certs', [
  'field_eyebrow' => 'Certified & Compliant',
  'field_title' => 'Built to international standards.',
  'field_description' => 'Sinter Hydraulics presses are manufactured to recognised global quality, safety and conformity standards.',
  'field_items' => $certItems,
]);

/* ============================================================== GLOBAL */
$legendItems = array_map(fn($c) => $flag($c[0], $c[1]), array_slice($countries, 0, 12));
$sections[] = $mk('sh_global', [
  'field_eyebrow' => 'Global Presence',
  'field_title' => 'Delivering performance',
  'field_title_accent' => 'around the world',
  'field_description' => 'From advanced manufacturing economies to fast-growing industrial markets, Sinter presses are at work on every populated continent.',
  'field_image' => $img('world-map-dark.png', 'Global presence map'),
  'field_items' => [
    $iconstat('globe', '22', 'Countries served'),
    $iconstat('pin', '6', 'Continents'),
    $iconstat('layers', '150+', 'Press applications'),
  ],
  'field_legend' => $legendItems,
  'field_more_count' => 8,
]);

/* ============================================================== CTA */
$sections[] = $mk('sh_cta', [
  'field_title' => "Tell us your need, we'll engineer the press.",
  'field_buttons' => [$btn('Request a Quote', '/contact', 'light'), $btn('Download Catalogue', '/catalogs', 'line')],
]);

/* -------- allow these bundles on the page builder field -------- */
$hero_field = FieldConfig::loadByName('node', 'page', 'field_hero_section');
if ($hero_field) {
  $s = $hero_field->getSettings();
  $bundles = ['sh_hero', 'sh_trust', 'sh_flags', 'sh_cats', 'sh_why', 'sh_range', 'sh_industries', 'sh_about', 'sh_certs', 'sh_global', 'sh_cta'];
  $tb = [];
  foreach ($bundles as $i => $b) {
    $tb[$b] = $b;
    $s['handler_settings']['target_bundles_drag_drop'][$b] = ['weight' => $i, 'enabled' => TRUE];
  }
  $s['handler_settings']['target_bundles'] = $tb;
  $hero_field->setSettings($s)->save();
  echo "  ~ page builder field now allows all sh_* sections\n";
}

/* -------- replace Home node sections -------- */
$node->set('field_hero_section', $sections);
$node->setTitle('Home');
$node->save();
\Drupal::configFactory()->getEditable('system.site')->set('page.front', '/node/2')->save();

echo "Built " . count($sections) . " sections on Home node. Front page = /node/2.\n";
