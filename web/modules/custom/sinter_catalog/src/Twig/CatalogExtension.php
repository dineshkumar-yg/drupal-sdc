<?php

declare(strict_types=1);

namespace Drupal\sinter_catalog\Twig;

use Drupal\sinter_catalog\Catalog;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig helper to build category landing-page URLs from a category name.
 */
final class CatalogExtension extends AbstractExtension {

  public function getFunctions(): array {
    return [
      new TwigFunction('sinter_category_url', [$this, 'categoryUrl']),
    ];
  }

  public function categoryUrl(?string $name): string {
    return $name ? '/categories/' . Catalog::slug($name) : '#';
  }

}
