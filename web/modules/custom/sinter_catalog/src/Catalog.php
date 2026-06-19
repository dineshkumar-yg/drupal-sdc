<?php

declare(strict_types=1);

namespace Drupal\sinter_catalog;

use Drupal\node\Entity\Node;

/**
 * Reads the press-category catalogue from the front page's sh_cats section.
 *
 * Single source of truth shared by the mega menu (theme) and the category
 * landing pages (route controller). Each category and its products are
 * cat_card / cat_product paragraphs, so editing the Home page edits both.
 */
final class Catalog {

  /**
   * Returns the catalogue as a list of category arrays.
   *
   * @return array
   *   [ ['name','short','blurb','thumb','slug','lo','hi','count','products'=>[['ton','name'],...]], ... ]
   */
  public static function categories(): array {
    $front = \Drupal::config('system.site')->get('page.front');
    if (!preg_match('#/node/(\d+)#', (string) $front, $m)) {
      return [];
    }
    $node = Node::load($m[1]);
    if (!$node || !$node->hasField('field_hero_section')) {
      return [];
    }

    $url = \Drupal::service('file_url_generator');
    $val = fn($e, $f) => $e->hasField($f) ? $e->get($f)->value : NULL;

    $out = [];
    foreach ($node->get('field_hero_section') as $secItem) {
      $sec = $secItem->entity;
      if (!$sec || $sec->bundle() !== 'sh_cats') {
        continue;
      }
      foreach ($sec->get('field_items') as $cardItem) {
        $card = $cardItem->entity;
        if (!$card || $card->bundle() !== 'cat_card') {
          continue;
        }
        $products = [];
        $tons = [];
        foreach ($card->get('field_products') as $pItem) {
          $p = $pItem->entity;
          if (!$p) {
            continue;
          }
          $ton = $val($p, 'field_number');
          $products[] = ['ton' => $ton, 'name' => $val($p, 'field_title')];
          if (is_numeric($ton)) {
            $tons[] = (int) $ton;
          }
        }
        $thumb = '';
        if ($card->hasField('field_image') && $card->get('field_image')->entity) {
          $thumb = $url->generateString($card->get('field_image')->entity->getFileUri());
        }
        $name = (string) $val($card, 'field_title');
        $out[] = [
          'name' => $name,
          'short' => $val($card, 'field_short') ?: $name,
          'blurb' => $val($card, 'field_description'),
          'thumb' => $thumb,
          'slug' => self::slug($name),
          'lo' => $tons ? min($tons) : '',
          'hi' => $tons ? max($tons) : '',
          'count' => count($products),
          'products' => $products,
        ];
      }
    }
    return $out;
  }

  /**
   * URL-safe slug from a category name (stable: links + routes must agree).
   */
  public static function slug(string $name): string {
    return trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/', '-', strtolower($name))), '-');
  }

}
