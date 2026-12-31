<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Cache\Context\CacheContextInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * What the app's sheet is open for on a page, if it is shown there.
 *
 * Signing in to the app, to vote and for a payment say different things.
 */
final class SheetCacheContext implements CacheContextInterface {

  public function __construct(
    private readonly WayBack $wayBack,
    private readonly RequestStack $requestStack,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getLabel() {
    return t('In the phone app’s sheet');
  }

  /**
   * {@inheritdoc}
   */
  public function getContext() {
    $request = $this->requestStack->getCurrentRequest();
    return ($request ? $this->wayBack->sheet($request) : NULL) ?? 'none';
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheableMetadata() {
    return new CacheableMetadata();
  }

}
