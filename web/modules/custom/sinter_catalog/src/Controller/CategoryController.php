<?php

declare(strict_types=1);

namespace Drupal\sinter_catalog\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\sinter_catalog\Catalog;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Renders the category landing pages via the sh-category-page SDC.
 */
final class CategoryController extends ControllerBase {

  /**
   * Picks the active category (by slug) and the full catalogue.
   */
  private function resolve(string $slug): array {
    $cats = Catalog::categories();
    if (!$cats) {
      throw new NotFoundHttpException();
    }
    $active = $cats[0];
    foreach ($cats as $c) {
      if ($c['slug'] === $slug) {
        $active = $c;
        break;
      }
    }
    return [$cats, $active];
  }

  /**
   * Page title.
   */
  public function title(string $slug = ''): string {
    [, $active] = $this->resolve($slug);
    return $active['name'] . ' Press';
  }

  /**
   * Builds the category landing page render array.
   */
  public function page(string $slug = '') {
    [$cats, $active] = $this->resolve($slug);
    $url = \Drupal::service('file_url_generator');

    $sidebar = [];
    foreach ($cats as $i => $c) {
      $sidebar[] = [
        'num' => $i + 1,
        'slug' => $c['slug'],
        'name' => $c['name'],
        'thumb' => $c['thumb'],
        'count' => $c['count'],
        'url' => '/categories/' . $c['slug'],
        'active' => $c['slug'] === $active['slug'],
      ];
    }

    // No per-product photos available → reuse the category thumbnail.
    $products = [];
    foreach ($active['products'] as $p) {
      $products[] = ['ton' => $p['ton'], 'name' => $p['name'], 'thumb' => $active['thumb']];
    }

    $props = [
      'banner' => [
        'title' => $active['name'],
        'blurb' => $active['blurb'],
        'image' => $url->generateString('public://sinter/c/factory-aerial.jpg'),
      ],
      'sidebar' => $sidebar,
      'active' => [
        'name' => $active['name'],
        'short' => $active['short'],
        'blurb' => $active['blurb'],
        'lo' => $active['lo'],
        'hi' => $active['hi'],
        'count' => $active['count'],
        'products' => $products,
      ],
      'cta' => [
        'title' => "Tell us about your part. We'll engineer the press.",
        'buttons' => [
          ['label' => 'Request a Quote', 'url' => '#', 'style' => 'light'],
          ['label' => 'Download Catalogue', 'url' => '#', 'style' => 'line'],
        ],
      ],
    ];

    return [
      '#type' => 'component',
      '#component' => 'youngglobes_d:sh-category-page',
      '#props' => $props,
      '#attached' => ['library' => ['youngglobes_d/category']],
      '#cache' => ['contexts' => ['url'], 'tags' => ['node_list:page']],
    ];
  }

}
