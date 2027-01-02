<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\localnodes_platform\Account\SiteJoin;

/**
 * The three choices about the whole site, asked at sign-up and editable later.
 *
 * - visibility: who can see it, "public" or "community". This is Open
 *   Social's own default visibility for new content, so each item can still
 *   be given another one.
 * - join: how people join, see SiteJoin.
 * - listed: whether the site is in the LocalNodes hub's public list.
 */
final class SiteSharing {

  public const VISIBILITIES = ['public', 'community'];

  /**
   * Constructs the service.
   */
  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly SiteJoin $siteJoin,
  ) {}

  /**
   * Whether these are three usable choices and nothing else.
   */
  public static function valid(mixed $choices): bool {
    return is_array($choices)
      && count($choices) === 3
      && in_array($choices['visibility'] ?? NULL, self::VISIBILITIES, TRUE)
      && is_string($choices['join'] ?? NULL) && isset(SiteJoin::labels()[$choices['join']])
      && is_bool($choices['listed'] ?? NULL);
  }

  /**
   * The choices now. A site is listed only when somebody said so.
   *
   * @return array{visibility: string, join: string, listed: bool}
   *   The three choices.
   */
  public function choices(): array {
    return [
      'visibility' => $this->configFactory->get('entity_access_by_field.settings')->get('default_visibility') === 'public' ? 'public' : 'community',
      'join' => $this->siteJoin->method(),
      'listed' => $this->configFactory->get('localnodes_platform.settings')->get('hub_listed') === TRUE,
    ];
  }

  /**
   * Saves the three choices.
   *
   * @param array{visibility: string, join: string, listed: bool} $choices
   *   Valid choices.
   */
  public function save(array $choices): void {
    if (!self::valid($choices)) {
      throw new \InvalidArgumentException('These are not the three choices about the site.');
    }
    $this->configFactory->getEditable('entity_access_by_field.settings')->set('default_visibility', $choices['visibility'])->save();
    $this->configFactory->getEditable('localnodes_platform.settings')
      ->set('join_method', $choices['join'])
      ->set('hub_listed', $choices['listed'])
      ->save();
  }

}
