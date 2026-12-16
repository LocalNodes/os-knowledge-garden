<?php

declare(strict_types=1);

namespace Drupal\localnodes_messages\DemoContent;

use Drupal\localnodes_events_calendar\DemoContent\DemoDate;
use Drupal\social_demo\DemoContent;

/**
 * Base for a demo module's private message threads.
 *
 * A demo module subclasses this with its own plugin id and source file
 * (entity_type private_message_thread). Each item: uuid, members (two or
 * more user uuids), messages (a list of {uuid, uid, created, message}).
 *
 * Every member is put in the thread itself, the path Open Social's own form
 * broke for new messages (patches/social-private-message-keep-recipients),
 * so the thread is in each member's "Messages". Only fictional demo people
 * are used; their reserved @*.example addresses get no mail
 * (ReservedRecipientFilter).
 */
abstract class PrivateMessageDemoContent extends DemoContent {

  /**
   * {@inheritdoc}
   */
  public function createContent($generate = FALSE, $max = NULL) {
    $message_storage = \Drupal::entityTypeManager()->getStorage('private_message');
    foreach ($this->fetchData() as $uuid => $item) {
      if ($uuid !== ($item['uuid'] ?? NULL)) {
        $this->loggerChannelFactory->get('social_demo')->error("private_message_thread with uuid: {$uuid} has a different uuid in content.");
        continue;
      }
      if ($this->entityStorage->loadByProperties(['uuid' => $uuid])) {
        $this->loggerChannelFactory->get('social_demo')->warning("private_message_thread with uuid: {$uuid} already exists.");
        continue;
      }
      $members = [];
      foreach ($item['members'] as $member_uuid) {
        if ($member = $this->loadByUuid('user', $member_uuid)) {
          $members[$member_uuid] = $member;
        }
      }
      if (count($members) < 2 || count($members) !== count($item['members'])) {
        $this->loggerChannelFactory->get('social_demo')->error("private_message_thread {$uuid}: a member is missing.");
        continue;
      }

      $messages = [];
      foreach ($item['messages'] as $entry) {
        if (!isset($members[$entry['uid']])) {
          $this->loggerChannelFactory->get('social_demo')->error("private_message_thread {$uuid}: a message's writer is not in the thread.");
          continue 2;
        }
        $message = $message_storage->loadByProperties(['uuid' => $entry['uuid']]);
        $message = $message ? reset($message) : $message_storage->create([
          'uuid' => $entry['uuid'],
          'owner' => $members[$entry['uid']]->id(),
          'message' => ['value' => $entry['message'], 'format' => 'basic_html'],
          'created' => DemoDate::timestamp($entry['created']),
        ]);
        $message->save();
        $messages[] = $message;
      }

      $thread = $this->entityStorage->create($this->getEntry($item) + [
        'members' => array_map(fn($m) => $m->id(), array_values($members)),
        'private_messages' => array_map(fn($m) => $m->id(), $messages),
      ]);
      $thread->save();
      $this->content[$thread->id()] = $thread;
    }
  }

  /**
   * {@inheritdoc}
   */
  protected function getEntry(array $item) {
    return ['uuid' => $item['uuid']];
  }

}
