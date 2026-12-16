<?php

declare(strict_types=1);

namespace Drupal\group_agreements;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Database\IntegrityConstraintViolationException;
use Drupal\Core\Entity\EntityStorageException;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\Entity\RulesAcceptance;

/**
 * Reads and writes a group's rules revisions and their acceptances.
 */
final class RulesRepository {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly TimeInterface $time,
  ) {}

  /**
   * The group's current revision: the one with the highest id.
   */
  public function current(GroupInterface $group): ?GroupRules {
    $storage = $this->entityTypeManager->getStorage('group_agreements_rules');
    $ids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('gid', $group->id())
      ->sort('id', 'DESC')
      ->range(0, 1)
      ->execute();
    if ($ids === []) {
      return NULL;
    }
    $rules = $storage->load((int) reset($ids));
    return $rules instanceof GroupRules ? $rules : NULL;
  }

  /**
   * Whether the account is a member who has not accepted the current rules.
   *
   * FALSE for anyone who is not a member, for a group with no rules and for a
   * member who accepted the current revision.
   */
  public function needsAcceptance(GroupInterface $group, AccountInterface $account): bool {
    if (!$account->isAuthenticated() || $group->getMember($account) === FALSE) {
      return FALSE;
    }
    $current = $this->current($group);
    return $current !== NULL && $this->acceptanceOf($current, $account) === NULL;
  }

  /**
   * Whether the group already has a revision with this name.
   */
  public function nameIsTaken(GroupInterface $group, string $name): bool {
    $ids = $this->entityTypeManager->getStorage('group_agreements_rules')->getQuery()
      ->accessCheck(FALSE)
      ->condition('gid', $group->id())
      ->condition('name', trim($name))
      ->range(0, 1)
      ->execute();
    return $ids !== [];
  }

  /**
   * Publishes a new revision.
   *
   * @throws \InvalidArgumentException
   *   When the name, the text or the agreement line is empty, the group
   *   already has a revision with that name, or the group already has a
   *   revision and no line says what changed.
   */
  public function publish(GroupInterface $group, AccountInterface $publisher, string $name, string $body, string $agreementNote, ?string $changeSummary = NULL): GroupRules {
    $name = trim($name);
    $agreementNote = trim($agreementNote);
    if ($name === '') {
      throw new \InvalidArgumentException('The rules need a name.');
    }
    if (trim($body) === '') {
      throw new \InvalidArgumentException('The rules need some text.');
    }
    if ($agreementNote === '') {
      throw new \InvalidArgumentException('The rules need a line saying how the group agreed.');
    }
    if ($this->nameIsTaken($group, $name)) {
      throw new \InvalidArgumentException('This group already has rules with that name.');
    }
    $change = $changeSummary === NULL ? NULL : trim($changeSummary);
    if (($change === NULL || $change === '') && $this->current($group) !== NULL) {
      throw new \InvalidArgumentException('Say what changed, so members can see it.');
    }
    $rules = $this->entityTypeManager->getStorage('group_agreements_rules')->create([
      'gid' => $group->id(),
      'name' => $name,
      'body' => $body,
      'agreement_note' => $agreementNote,
      'change_summary' => $change === '' ? NULL : $change,
      'uid' => $publisher->id(),
      'created' => $this->time->getRequestTime(),
    ]);
    try {
      $rules->save();
    }
    catch (EntityStorageException $e) {
      // Another publish took the name between the check above and this save:
      // the table's key refused the row.
      if ($e->getPrevious() instanceof IntegrityConstraintViolationException) {
        throw new \InvalidArgumentException('This group already has rules with that name.', 0, $e);
      }
      throw $e;
    }
    return $rules;
  }

  /**
   * The member's acceptance of this revision, when there is one.
   */
  public function acceptanceOf(GroupRules $rules, AccountInterface $account): ?RulesAcceptance {
    $storage = $this->entityTypeManager->getStorage('group_agreements_acceptance');
    $ids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('rules', $rules->id())
      ->condition('uid', $account->id())
      ->sort('id')
      ->range(0, 1)
      ->execute();
    if ($ids === []) {
      return NULL;
    }
    $acceptance = $storage->load((int) reset($ids));
    return $acceptance instanceof RulesAcceptance ? $acceptance : NULL;
  }

  /**
   * The member's latest acceptance in this group, of any revision.
   *
   * The highest id wins: ids only grow, so it is the one made last.
   */
  public function latestAcceptance(GroupInterface $group, AccountInterface $account): ?RulesAcceptance {
    $storage = $this->entityTypeManager->getStorage('group_agreements_acceptance');
    $ids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('gid', $group->id())
      ->condition('uid', $account->id())
      ->sort('id', 'DESC')
      ->range(0, 1)
      ->execute();
    if ($ids === []) {
      return NULL;
    }
    $acceptance = $storage->load((int) reset($ids));
    return $acceptance instanceof RulesAcceptance ? $acceptance : NULL;
  }

  /**
   * The group's acceptances, newest first, for people still in the group.
   *
   * The stored rows of a member who left stay in the table; they are only
   * left out of this list.
   *
   * @return \Drupal\group_agreements\Entity\RulesAcceptance[]
   *   The acceptances.
   */
  public function acceptances(GroupInterface $group): array {
    $storage = $this->entityTypeManager->getStorage('group_agreements_acceptance');
    $ids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('gid', $group->id())
      ->sort('id', 'DESC')
      ->execute();
    $members = [];
    $listed = [];
    foreach ($storage->loadMultiple($ids) as $acceptance) {
      if (!$acceptance instanceof RulesAcceptance) {
        continue;
      }
      $uid = (int) $acceptance->getOwnerId();
      if (!array_key_exists($uid, $members)) {
        $user = $this->entityTypeManager->getStorage('user')->load($uid);
        $members[$uid] = $user !== NULL && $group->getMember($user) !== FALSE;
      }
      if ($members[$uid]) {
        $listed[] = $acceptance;
      }
    }
    return $listed;
  }

  /**
   * Records the account's acceptance of the revision.
   *
   * Only the member's own submit passes the account: nothing else calls this
   * for another person. Returns the row that is already there when the member
   * has accepted this revision before, including when a save at the same
   * moment got there first.
   *
   * @throws \InvalidArgumentException
   *   When the account is not a member of the revision's group, or the
   *   revision is not the group's current one.
   */
  public function accept(GroupRules $rules, AccountInterface $account): RulesAcceptance {
    $group = $this->entityTypeManager->getStorage('group')->load($rules->getGroupId());
    if (!$group instanceof GroupInterface) {
      throw new \InvalidArgumentException('The rules belong to a group that no longer exists.');
    }
    if (!$account->isAuthenticated() || $group->getMember($account) === FALSE) {
      throw new \InvalidArgumentException('Only a member of the group can accept its rules.');
    }
    $current = $this->current($group);
    if ($current === NULL || (int) $current->id() !== (int) $rules->id()) {
      throw new \InvalidArgumentException('These are no longer the current rules.');
    }
    $existing = $this->acceptanceOf($rules, $account);
    if ($existing !== NULL) {
      return $existing;
    }
    $acceptance = $this->entityTypeManager->getStorage('group_agreements_acceptance')->create([
      'gid' => $group->id(),
      'uid' => $account->id(),
      'rules' => $rules->id(),
      'created' => $this->time->getRequestTime(),
    ]);
    try {
      $acceptance->save();
    }
    catch (EntityStorageException $e) {
      // The same member saved the same revision at the same moment and the
      // table's key refused this row: the stored one is the answer. Anything
      // else goes up.
      $stored = $e->getPrevious() instanceof IntegrityConstraintViolationException
        ? $this->acceptanceOf($rules, $account)
        : NULL;
      if ($stored === NULL) {
        throw $e;
      }
      return $stored;
    }
    return $acceptance;
  }

}
