<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_quick_poll\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\Core\Lock\DatabaseLockBackend;
use Drupal\KernelTests\KernelTestBase;
use Drupal\poll\Entity\Poll;
use Drupal\poll\Entity\PollChoice;
use Drupal\poll\PollInterface;
use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * A member's quick poll answer is saved once.
 *
 * Poll 2.0 keys its vote table by a vote id, so the table no longer refuses
 * a second answer from the same member; the save handler does. A form sent
 * again later finds the saved answer, and a form sent while another request
 * is saving the same member's answer finds the lock taken.
 *
 * @group localnodes_quick_poll
 */
final class QuickPollOneAnswerPerMemberTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'text',
    'options',
    // A quick poll's group field points at the group entity type.
    'entity',
    'flexible_permissions',
    'group',
    'poll',
    'localnodes_quick_poll',
  ];

  /**
   * The poll.
   */
  private PollInterface $poll;

  /**
   * The poll's first choice.
   */
  private int $choiceId;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    // Kernel tests register a lock backend that always grants the lock; the
    // save handler's lock is only tested with the site's database locks.
    $this->container->set('lock', new DatabaseLockBackend($this->container->get('database')));
    $this->installSchema('poll', ['poll_vote']);
    $this->installEntitySchema('user');
    $this->installEntitySchema('poll');
    $this->installEntitySchema('poll_choice');
    // Account 1 is not a member.
    $this->createUser();
    $this->setUpCurrentUser();

    $choice = PollChoice::create(['choice' => 'Fictional Tuesday']);
    $choice->save();
    $this->choiceId = (int) $choice->id();
    $this->poll = Poll::create([
      'question' => 'Which fictional evening suits you?',
      'choice' => [['target_id' => $this->choiceId]],
      'status' => 1,
    ]);
    $this->poll->save();
  }

  /**
   * A second form sent later adds no second answer.
   */
  public function testSecondFormLaterSavesNothing(): void {
    $this->answer();
    $this->answer();
    $this->assertSame(1, $this->answers());
  }

  /**
   * A form sent while another request saves the same answer saves nothing.
   */
  public function testFormSentWhileAnotherSavesSavesNothing(): void {
    // Another request, with its own lock backend, is saving this member's
    // answer for this poll.
    $other = new DatabaseLockBackend($this->container->get('database'));
    $name = 'localnodes_quick_poll:answer:' . $this->poll->id() . ':' . $this->container->get('current_user')->id();
    $this->assertTrue($other->acquire($name));

    $this->answer();
    $this->assertSame(0, $this->answers(), 'No answer while the other request holds the lock.');
    $messages = $this->container->get('messenger')->messagesByType('status');
    // Poll's message, in the quick poll's own words.
    $this->assertSame('You have already answered this question.', (string) end($messages));

    $other->release($name);
    $this->answer();
    $this->assertSame(1, $this->answers(), 'The answer is saved once the lock is free.');
  }

  /**
   * Sends the answer form's save for the current member.
   */
  private function answer(): void {
    $form = [];
    $form_state = (new FormState())->setValues([
      'poll' => $this->poll,
      'choice' => $this->choiceId,
    ]);
    _localnodes_quick_poll_save_answer($form, $form_state);
  }

  /**
   * How many answers the current member has for the poll.
   */
  private function answers(): int {
    return (int) $this->container->get('database')
      ->query('SELECT COUNT(*) FROM {poll_vote} WHERE pid = :pid AND uid = :uid', [
        ':pid' => $this->poll->id(),
        ':uid' => $this->container->get('current_user')->id(),
      ])->fetchField();
  }

}
