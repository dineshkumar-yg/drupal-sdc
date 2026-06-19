<?php

/**
 * @file
 * Populate `field_short` + `field_products` (cat_product paragraphs) on the
 * 16 cat_card paragraphs of the Home page cats section. Matched by title.
 * Idempotent: replaces products each run. Modifies via the node so paragraph
 * revision pointers update correctly.
 *
 * Run: ddev drush php:script scripts/build_mega_products.php
 */

use Drupal\node\Entity\Node;
use Drupal\paragraphs\Entity\Paragraph;

/** [title => [short, [[ton,name],...]]] (ported from demo categories.js) */
$catalog = [
  'Recycled Plastics Sand Composite' => ['Plastics Sand Composite', [[200, 'Roof Tiles'], [250, 'Snow-Melting Floor Slabs'], [315, 'Floor Slabs'], [200, 'Floor Slabs'], [100, 'Grass Paver'], [100, 'Kerbstone'], [100, 'Paver Blocks'], [400, 'Decking Planks'], [315, 'Park Bench Planks'], [315, 'Interior Ceiling Tiles'], [200, 'Wall Construction Bricks'], [100, 'Wall Cladding Tiles'], [400, 'Fence Poles'], [630, 'Road Humps'], [400, 'Beach Bench Planks'], [315, 'Drainage Channels']]],
  'SMC / BMC / FRP Composite' => ['SMC / BMC / FRP Composite', [[800, 'Cable Tray'], [315, 'IR Toe Caps'], [315, 'Drone Propeller Blades'], [400, 'Anti-Glare Panel'], [400, 'Manhole Covers'], [500, 'Composite Products'], [1250, 'Cable Tray'], [630, 'Plastic Water Tank'], [1250, 'Cable Bridges'], [800, 'Water Tank Panel'], [630, 'Water Tank Panel'], [1000, 'Water Tank Panel'], [2000, 'FRP Doors'], [500, 'Battery Box'], [315, 'Junction Box'], [500, 'Insulation Sheets'], [200, 'Switchgear Components'], [1250, 'Automotive Panels'], [400, 'Manhole Covers'], [630, 'Electrical Enclosures'], [800, 'Composite Housings']]],
  'TPE & Rubber Pads and Mats' => ['TPE & Rubber Pads / Mats', [[400, 'Rubber Saddle Pads'], [200, 'TPE Floor Mats'], [400, 'Truck Bed Mat'], [1600, 'Instrument Panels'], [2000, 'Automotive Door Panels'], [1000, 'Automotive Hood Liners'], [800, 'Automotive Headliners'], [1250, 'Automotive Firewalls'], [630, 'Automotive NVH Parts']]],
  'Recycled Plastic Pallets & Basin' => ['Plastic Pallets & Basin', [[800, 'Nonagonal Plastic Pallets'], [1600, 'Nine-Corner Plastic Pallets'], [800, 'Recycled Plastic Pallet'], [315, 'Industrial Basin Tubs'], [500, 'Plastic Basin Tubs']]],
  'Cattle Salt Blocks' => ['Cattle Salt Blocks', [[630, 'Cattle Salt Blocks'], [315, 'Animal Husbandry Salt Blocks'], [315, 'Nutritional Slat Bricks'], [630, '2-Cavity Cattle Salt Blocks'], [500, 'Sheep Lick Blocks'], [1000, 'Cattle Salt Blocks'], [315, 'Cattle Salt Blocks']]],
  'Powder Metallurgy' => ['Powder Metallurgy', [[400, 'Small Gears & Sprockets'], [630, 'Medium Automotive Gears'], [1250, 'Industrial Gears & Sprockets'], [200, 'Small Bushings & Bearings'], [315, 'Medium Bushings & Bearings'], [630, 'Large Bushings & Bearings'], [800, 'Automotive Connecting Rods'], [400, 'Industrial Connecting Rods'], [500, 'Medium Brackets & Housings'], [800, 'Large Brackets & Housings'], [200, 'Small Valve Seats & Guides'], [630, 'Heavy-Duty Valve Seats & Guides'], [1000, 'Heavy-Duty Camshaft Lobes'], [1000, 'Automotive Clutch Plates'], [1250, 'Brake Pads & Clutch Plates'], [630, 'Small Rotors & Stators'], [800, 'Large Rotors & Stators'], [1600, 'Inserts & Tooling'], [1600, 'Large Dies & Punches'], [1000, 'Rollers & Sleeves'], [400, 'Magnetic Cores'], [315, 'Filter Elements'], [630, 'Aerospace Fittings'], [800, 'Aerospace Fasteners'], [200, 'Dental Screws'], [315, 'Orthopaedic Plates & Rods'], [400, 'Orthopaedic Fittings']]],
  'Deep Drawing & Metal Stamping' => ['Deep Drawing & Stamping', [[200, 'Automotive AC Components'], [400, 'Automotive Brake System'], [315, 'Welding Wire Production'], [400, 'Ro-Ro Ship Lashing Bowls'], [1000, 'Train Door Panels'], [100, 'Household Pots & Pans'], [1000, 'Cookware Impact Bonding'], [800, 'SS Kitchen Sink'], [1250, 'Gas Cylinders'], [315, 'AC Outdoor Panels'], [500, 'SS Food Containers'], [1250, 'Automotive Body Panels'], [630, 'Rotovator Chain Cover'], [800, 'Fuel Tanks'], [315, 'Sheet Metal Components'], [315, 'Electrical Housings'], [800, 'Aerospace Components'], [315, 'Shovels & Implements'], [200, 'Automotive Filter Housing'], [1250, 'Stainless Steel Basin'], [200, 'Aluminium Pot']]],
  'Punching, Trimming & Cutting' => ['Punching / Trimming / Cutting', [[200, 'Punching & Cutting'], [200, 'Trimming Forged & Cast Parts'], [800, 'Punching Lightweight Alloys'], [1000, 'Trimming Turbine Blades'], [630, 'Punching & Cutting'], [315, 'Pressing Cookware Pots & Pans'], [500, 'Cutting Appliance Housings'], [200, 'Trimming Automotive Gaskets'], [100, 'Cutting Slipper & Shoe Soles']]],
  'Hot & Cold Forging' => ['Hot & Cold Forging', [[1600, 'Rolled Rings & Connecting Rods'], [800, 'Bearing Case & Titanium Fasteners'], [1250, 'Crankshafts & Connecting Rods'], [1600, 'Aerospace Turbine Components'], [1250, 'Industrial Rollers'], [1600, 'Power Plant Turbine Shafts'], [800, 'Wrenches, Hammers & Pliers'], [630, 'Precision Fasteners'], [800, 'High-Strength Pins & Couplings'], [315, 'Precision Bushings & Small Gears'], [400, 'Precision Electrical Connectors'], [1250, 'Precision Sleeve Drivers'], [400, 'Precision Aluminium Heat Sink']]],
  'Wood Chip & Plant Fiber Pallet' => ['Wood Chip & Fiber Pallet', [[1250, 'Wood Chips Pallet'], [1600, 'Plant Fiber Trays'], [1600, 'Bamboo Pallets'], [1250, 'Bagasse Pallets'], [1000, 'Coconut Shell Powder Pallet'], [1600, 'Sawdust Pallet'], [1250, 'Plywood Boards']]],
  'Metal Colour Roof Tiles' => ['Metal Colour Roof Tiles', [[315, 'Metal Colour Stone Roof Tiles']]],
  'SS Water Tank Stamping' => ['SS Water Tank Stamping', [[800, 'SS Water Tank Plates']]],
  'Wheel Trolley & Wheelbarrow' => ['Trolley & Wheelbarrow', [[400, 'Trolley Wheelbarrow'], [200, 'Metal Edge Cutting']]],
  'Metal Steel Doors' => ['Metal Steel Doors', [[3000, 'Metal Steel Doors']]],
  'Interior Ceiling Tiles & Dry Walls' => ['Ceiling Tiles & Dry Walls', [[315, 'GRG Ceiling Tiles'], [400, 'Acoustic Wall & Ceiling Panels'], [315, 'Mineral Fiber Ceiling Tiles'], [500, 'Fiber Ceiling Tiles'], [400, 'Ceiling Boards & Tiles'], [630, 'Wall Panels & Partition Boards'], [1600, 'Roofing Sheets'], [1250, 'RAF Gypsum Core Panels']]],
  'EV Battery Housing & Enclosures' => ['EV Battery Housing', [[400, 'EV Battery Housing & Enclosures'], [800, 'Structural Underbody Shields']]],
];

$node = Node::load(2);
if (!$node) { echo "Home node not found.\n"; return; }

$ref = fn($e) => ['target_id' => $e->id(), 'target_revision_id' => $e->getRevisionId()];

$total = 0;
$cards = 0;
$section_refs = [];

// Bottom-up: save cat_products → cat_card (new rev) → sh_cats (new rev) → node.
// ERR fields pin target_revision_id, so each level must be re-saved and the
// parent re-pointed at the new revision.
foreach ($node->get('field_hero_section') as $secItem) {
  $sec = $secItem->entity;
  if (!$sec) { continue; }

  if ($sec->bundle() === 'sh_cats') {
    $card_refs = [];
    foreach ($sec->get('field_items') as $cardItem) {
      $card = $cardItem->entity;
      if ($card && $card->bundle() === 'cat_card') {
        $title = $card->get('field_title')->value;
        if (isset($catalog[$title])) {
          [$short, $products] = $catalog[$title];
          $prod_refs = [];
          foreach ($products as [$ton, $name]) {
            $p = Paragraph::create(['type' => 'cat_product', 'field_number' => (string) $ton, 'field_title' => $name]);
            $p->save();
            $prod_refs[] = $ref($p);
            $total++;
          }
          $card->set('field_short', $short);
          $card->set('field_products', $prod_refs);
          $card->save();
          $cards++;
        }
      }
      $card_refs[] = $ref($card);
    }
    $sec->set('field_items', $card_refs);
    $sec->save();
  }
  $section_refs[] = $ref($sec);
}

$node->set('field_hero_section', $section_refs);
$node->save();
echo "Populated $total products across $cards category cards.\n";
