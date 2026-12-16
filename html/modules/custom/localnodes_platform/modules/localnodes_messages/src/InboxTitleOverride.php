<?php

declare(strict_types=1);

namespace Drupal\localnodes_messages;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryOverrideInterface;
use Drupal\Core\Config\StorageInterface;

/**
 * Titles the inbox page "Messages".
 *
 * The inbox page's title is stored in Open Social's view settings rather
 * than passed through the translation system, so the plain word set in
 * PlainWords does not reach it. This override changes only that title.
 */
final class InboxTitleOverride implements ConfigFactoryOverrideInterface {

  /**
   * {@inheritdoc}
   */
  public function loadOverrides($names) {
    if (!in_array('views.view.inbox', $names, TRUE)) {
      return [];
    }
    return [
      'views.view.inbox' => [
        'display' => [
          'default' => [
            'display_options' => [
              'title' => PlainWords::WORDS['Inbox'],
            ],
          ],
        ],
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheSuffix() {
    return 'localnodes_messages_inbox_title';
  }

  /**
   * {@inheritdoc}
   */
  public function createConfigObject($name, $collection = StorageInterface::DEFAULT_COLLECTION) {
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheableMetadata($name) {
    return new CacheableMetadata();
  }

}
