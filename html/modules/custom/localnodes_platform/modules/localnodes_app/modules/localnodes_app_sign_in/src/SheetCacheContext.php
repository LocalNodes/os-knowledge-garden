<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_sign_in;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Cache\Context\CacheContextInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Whether a page is shown in the app's sign-in sheet.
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
    return t('In the phone app’s sign-in sheet');
  }

  /**
   * {@inheritdoc}
   */
  public function getContext() {
    $request = $this->requestStack->getCurrentRequest();
    return $request !== NULL && $this->wayBack->isUnderWay($request) ? '1' : '0';
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheableMetadata() {
    return new CacheableMetadata();
  }

}
