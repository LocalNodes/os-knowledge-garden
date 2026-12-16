<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\Plugin\QueueWorker;

use Drupal\Core\Entity\EntityStorageException;
use Drupal\Core\Queue\Attribute\QueueWorker;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\social_user\Plugin\QueueWorker\UserMailQueueProcessor;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Sends the organizers' newsletter from the localnodes_newsletter queue.
 *
 * Open Social's user mail worker, with two changes: each member's mail is sent
 * by NewsletterMailer (footer, stop link and the one-click headers), and the
 * "last item" count looks at this queue, so the queue storage entity is still
 * marked finished. The newsletter never carries raw addresses, so that branch
 * of the parent is not run.
 */
#[QueueWorker(
  id: 'localnodes_newsletter',
  title: new TranslatableMarkup('Newsletter mail'),
  cron: ['time' => 60],
)]
class NewsletterQueueWorker extends UserMailQueueProcessor {

  /**
   * The newsletter mail service.
   */
  protected NewsletterMailer $newsletterMailer;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $instance->newsletterMailer = $container->get('localnodes_platform.newsletter_mailer');
    return $instance;
  }

  /**
   * {@inheritdoc}
   */
  public function processItem($data) {
    if (!is_array($data) || !isset($data['mail']) || !isset($data['users'])) {
      return;
    }
    /** @var \Drupal\social_queue_storage\Entity\QueueStorageEntity|null $queue_storage */
    $queue_storage = $this->storage->getStorage('queue_storage_entity')->load($data['mail']);
    if ($queue_storage === NULL || $queue_storage->bundle() !== 'email') {
      return;
    }

    $subject = (string) $queue_storage->get('field_subject')->value;
    $body = (string) $queue_storage->get('field_message')->value;
    $reply_to = $queue_storage->get('field_reply_to')->value;
    if (!empty($data['users'])) {
      foreach ($this->storage->getStorage('user')->loadMultiple($data['users']) as $user) {
        $this->newsletterMailer->send($user, $subject, $body, $reply_to ?: NULL);
      }
    }

    if ($this->lastItem($data['mail'])) {
      $queue_storage->setFinished(TRUE);
      try {
        $queue_storage->save();
      }
      catch (EntityStorageException $e) {
        $this->getLogger(NewsletterMailer::QUEUE)->error($e->getMessage());
      }
    }
  }

  /**
   * {@inheritdoc}
   *
   * The parent's query with this queue's name.
   */
  protected function lastItem($mail_id) {
    $query = $this->connection->select('queue', 'q');
    $query->fields('q', ['data', 'name']);
    $query->condition('q.name', NewsletterMailer::QUEUE);
    $query->condition('q.data', '%' . $this->connection->escapeLike('mail') . '%', 'LIKE');
    $query->condition('q.data', '%' . $this->connection->escapeLike((string) $mail_id) . '%', 'LIKE');
    return (int) $query->countQuery()->execute()->fetchField() === 1;
  }

}
