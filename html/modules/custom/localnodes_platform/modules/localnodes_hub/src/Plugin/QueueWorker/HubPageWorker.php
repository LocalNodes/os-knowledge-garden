<?php

declare(strict_types=1);

namespace Drupal\localnodes_hub\Plugin\QueueWorker;

use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Queue\Attribute\QueueWorker;
use Drupal\Core\Queue\QueueWorkerBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\localnodes_hub\HubReader;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Reads the pages that are new or changed.
 */
#[QueueWorker(id: HubReader::QUEUE, title: new TranslatableMarkup('Pages communities share'), cron: ['time' => 60])]
final class HubPageWorker extends QueueWorkerBase implements ContainerFactoryPluginInterface {

  public function __construct(array $configuration, $plugin_id, $plugin_definition, private readonly HubReader $reader) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self($configuration, $plugin_id, $plugin_definition, $container->get('localnodes_hub.reader'));
  }

  /**
   * {@inheritdoc}
   */
  public function processItem($data): void {
    $this->reader->readPage($data);
  }

}
