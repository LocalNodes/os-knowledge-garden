<?php

declare(strict_types=1);

namespace Drupal\localnodes_messages;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Database\Query\SelectInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Keeps private messages to the people in each conversation.
 *
 * A refusal from an access hook outranks any permission, including the ones
 * an administrator role holds automatically, so nobody outside a
 * conversation reads it through the site's pages, forms or AJAX calls.
 */
final class MessageAccess {

  /**
   * Refuses everyone who is not in the conversation.
   */
  public static function thread(EntityInterface $thread, AccountInterface $account): AccessResultInterface {
    $member = method_exists($thread, 'isMember') && $account->isAuthenticated() && $thread->isMember($account->id());
    return AccessResult::forbiddenIf(!$member, 'Only the people in a conversation may open it.')
      ->addCacheableDependency($thread)
      ->cachePerUser();
  }

  /**
   * Refuses a message to everyone outside its conversation.
   *
   * The writer of a message not yet in a conversation is left to the
   * module's own rules; anyone else is refused.
   */
  public static function message(EntityInterface $message, AccountInterface $account): AccessResultInterface {
    $thread = NULL;
    if (\Drupal::hasService('private_message.service')) {
      $thread = \Drupal::service('private_message.service')->getThreadFromMessage($message);
    }
    if ($thread) {
      return self::thread($thread, $account)->addCacheableDependency($message);
    }
    $own = method_exists($message, 'getOwnerId') && $account->isAuthenticated() && (int) $message->getOwnerId() === (int) $account->id();
    return AccessResult::forbiddenIf(!$own, 'Only the people in a conversation may open it.')
      ->addCacheableDependency($message)
      ->cachePerUser();
  }

  /**
   * Entity types that are a conversation or a message in one.
   */
  private const PRIVATE_TYPES = ['private_message', 'private_message_thread'];

  /**
   * The fields by which a notice ("message" entity) can name a conversation:
   * field name => the type it always points to, or NULL when each value
   * names its own type. Open Social uses the first; the base module's own
   * notices use the other two.
   */
  private const NOTICE_FIELDS = [
    'field_message_related_object' => NULL,
    'field_message_private_message' => 'private_message',
    'field_message_pm_thread' => 'private_message_thread',
  ];

  /**
   * Refuses an activity about a conversation to everyone outside it.
   *
   * Open Social records a notice of each message as an activity, holding
   * the sender, the recipient and a link to the conversation. Activities
   * about anything else are left to their own rules.
   */
  public static function activity(EntityInterface $activity, AccountInterface $account): AccessResultInterface {
    $related = self::conversationOf($activity, 'field_activity_entity');
    if ($related === NULL && $activity->hasField('field_activity_message') && ($message = $activity->get('field_activity_message')->entity)) {
      $related = self::noticeConversation($message);
    }
    return self::refuseOutsiders($related, $activity, $account);
  }

  /**
   * Refuses a "message" entity (an activity's source) about a conversation
   * to everyone outside it.
   */
  public static function notice(EntityInterface $message, AccountInterface $account): AccessResultInterface {
    return self::refuseOutsiders(self::noticeConversation($message), $message, $account);
  }

  /**
   * The conversation a notice names, by any of its fields.
   *
   * @return array{0: string, 1: int}|null
   */
  private static function noticeConversation(EntityInterface $message): ?array {
    foreach (self::NOTICE_FIELDS as $field => $type) {
      if ($related = self::conversationOf($message, $field, $type)) {
        return $related;
      }
    }
    return NULL;
  }

  /**
   * Leaves activities about other people's conversations out of listings.
   *
   * Added to every activity query that checks access and to every activity
   * view: the admin list, the streams and the notification views. An
   * activity is about a conversation when its related entity is one, or
   * when the notice it was made from names one.
   */
  public static function alterActivityQuery(SelectInterface $query): void {
    $alias = self::baseAlias($query, ['activity', 'activity_field_data']);
    if ($alias === NULL) {
      return;
    }
    $refs = self::accountRefs($query);
    $database = \Drupal::database();
    if ($database->schema()->tableExists('activity__field_activity_entity')) {
      $query->condition("$alias.id", self::outside('activity__field_activity_entity', 'field_activity_entity', NULL, $refs), 'NOT IN');
    }
    if ($database->schema()->tableExists('activity__field_activity_message')) {
      $from_notice = $database->select('activity__field_activity_message', 'lm_a')->fields('lm_a', ['entity_id'])
        ->condition('lm_a.field_activity_message_target_id', self::outsideNotices($refs), 'IN');
      $query->condition("$alias.id", $from_notice, 'NOT IN');
    }
  }

  /**
   * Leaves "message" entities about other people's conversations out of
   * listings, the admin message overview included.
   */
  public static function alterNoticeQuery(SelectInterface $query): void {
    $alias = self::baseAlias($query, ['message', 'message_field_data']);
    if ($alias !== NULL) {
      $query->condition("$alias.mid", self::outsideNotices(self::accountRefs($query)), 'NOT IN');
    }
  }

  /**
   * The conversation (or a message in one) an entity's reference field
   * points to.
   *
   * @return array{0: string, 1: int}|null
   *   The entity type and id, or NULL when the field points elsewhere.
   */
  private static function conversationOf(EntityInterface $entity, string $field, ?string $type = NULL): ?array {
    if (!method_exists($entity, 'hasField') || !$entity->hasField($field)) {
      return NULL;
    }
    foreach ($entity->get($field)->getValue() as $item) {
      $item_type = $type ?? ($item['target_type'] ?? NULL);
      if (isset($item['target_id']) && in_array($item_type, self::PRIVATE_TYPES, TRUE)) {
        return [$item_type, (int) $item['target_id']];
      }
    }
    return NULL;
  }

  /**
   * Neutral when nothing points to a conversation; otherwise the
   * conversation's own answer, refused when it cannot be found.
   */
  private static function refuseOutsiders(?array $related, EntityInterface $entity, AccountInterface $account): AccessResultInterface {
    if ($related === NULL) {
      return AccessResult::neutral()->addCacheableDependency($entity);
    }
    [$type, $id] = $related;
    $target = \Drupal::entityTypeManager()->getStorage($type)->load($id);
    if ($target !== NULL) {
      $result = $type === 'private_message' ? self::message($target, $account) : self::thread($target, $account);
      return $result->addCacheableDependency($entity);
    }
    return AccessResult::forbidden('Only the people in a conversation may open it.')
      ->addCacheableDependency($entity)
      ->cachePerUser();
  }

  /**
   * The alias of the entity's base or data table in a query, if present.
   *
   * @param string[] $bases
   */
  private static function baseAlias(SelectInterface $query, array $bases): ?string {
    foreach ($query->getTables() as $table_alias => $info) {
      if (is_string($info['table'] ?? NULL) && in_array($info['table'], $bases, TRUE)) {
        return (string) $table_alias;
      }
    }
    return NULL;
  }

  /**
   * Builders for the querying account's conversations and the messages in
   * them. Each call gives a new subquery, so placeholders never clash.
   *
   * @return array{0: \Closure, 1: \Closure}
   */
  private static function accountRefs(SelectInterface $query): array {
    $account = $query->getMetaData('account') ?: \Drupal::currentUser();
    $uid = (int) $account->id();
    $database = \Drupal::database();
    $threads = fn () => $database->select('private_message_thread__members', 'lm_m')
      ->fields('lm_m', ['entity_id'])
      ->condition('lm_m.members_target_id', $uid);
    $messages = fn () => $database->select('private_message_thread__private_messages', 'lm_p')
      ->fields('lm_p', ['private_messages_target_id'])
      ->condition('lm_p.entity_id', $threads(), 'IN');
    return [$threads, $messages];
  }

  /**
   * The ids of entities whose reference field names a conversation (or a
   * message in one) the account is outside.
   *
   * @param string|null $type
   *   The type the field always points to, or NULL when each value names
   *   its own.
   */
  private static function outside(string $field_table, string $field, ?string $type, array $refs): SelectInterface {
    [$threads, $messages] = $refs;
    $outside = \Drupal::database()->select($field_table, 'lm_r')->fields('lm_r', ['entity_id']);
    if ($type !== NULL) {
      $outside->condition("lm_r.{$field}_target_id", $type === 'private_message' ? $messages() : $threads(), 'NOT IN');
      return $outside;
    }
    $outside->condition($outside->orConditionGroup()
      ->condition($outside->andConditionGroup()
        ->condition("lm_r.{$field}_target_type", 'private_message')
        ->condition("lm_r.{$field}_target_id", $messages(), 'NOT IN'))
      ->condition($outside->andConditionGroup()
        ->condition("lm_r.{$field}_target_type", 'private_message_thread')
        ->condition("lm_r.{$field}_target_id", $threads(), 'NOT IN')));
    return $outside;
  }

  /**
   * The ids of notices that name, by any of their fields, a conversation the
   * account is outside.
   */
  private static function outsideNotices(array $refs): SelectInterface {
    $database = \Drupal::database();
    $notices = $database->select('message_field_data', 'lm_n')->fields('lm_n', ['mid']);
    $any = $notices->orConditionGroup();
    foreach (self::NOTICE_FIELDS as $field => $type) {
      if ($database->schema()->tableExists("message__$field")) {
        $any->condition('lm_n.mid', self::outside("message__$field", $field, $type, $refs), 'IN');
      }
    }
    // No notice field at all: nothing can be about a conversation.
    $notices->condition($any->count() ? $any : $notices->andConditionGroup()->where('1 = 0'));
    return $notices;
  }

  /**
   * Form validator: no message goes either way between a person and someone
   * they have blocked.
   *
   * The people a message goes to are the existing conversation's members
   * on a reply, or the chosen members on a new message (the module puts
   * them on the form's thread entity while validating).
   */
  public static function validateNotBlocked(array &$form, FormStateInterface $form_state): void {
    $sender = (int) \Drupal::currentUser()->id();
    $recipients = [];
    foreach (['thread', 'pmt_entity'] as $key) {
      $thread = $form_state->get($key);
      if ($thread && method_exists($thread, 'getMembersId')) {
        $recipients = array_merge($recipients, array_map('intval', $thread->getMembersId()));
      }
    }
    $ban_manager = \Drupal::service('private_message.ban_manager');
    $blocked_by_sender = array_map('intval', $ban_manager->getBannedUsers($sender));
    foreach (array_unique($recipients) as $uid) {
      if ($uid === $sender) {
        continue;
      }
      if (in_array($sender, array_map('intval', $ban_manager->getBannedUsers($uid)), TRUE)) {
        $message = (string) \Drupal::config('private_message.settings')->get('ban_message');
        $form_state->setError($form, $message !== '' ? $message : t('This person is not taking messages from you.'));
        return;
      }
      // The module refuses replies to someone the sender blocked, but not a
      // new message chosen on the "write a message" form.
      if (in_array($uid, $blocked_by_sender, TRUE)) {
        $form_state->setError($form, t('You have blocked this person. Unblock them to write to them.'));
        return;
      }
    }
  }

}
