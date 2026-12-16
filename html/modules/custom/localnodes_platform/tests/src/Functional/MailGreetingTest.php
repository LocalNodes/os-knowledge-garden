<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Functional;

use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupRelationship;
use Drupal\search_api\Entity\Server;
use Drupal\symfony_mailer\EmailInterface;
use Drupal\symfony_mailer_test\MailerTestServiceInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;

/**
 * Every account mail and group invitation greets its reader exactly once.
 *
 * The mail wrapper opens with "Hi <name>," unless the mail's key is on Open
 * Social's list of mails without that greeting (social_swiftmail's
 * disabled_user_greeting_keys, which its install fills). Our sign-in link
 * mails start without a greeting of their own, so their four keys come off
 * that list. Open Social's invitation to someone who already has an account
 * starts with "Hi," under the wrapper's greeting, so that "Hi," comes out.
 * An invitation to a new address has no account to name: the wrapper does
 * not greet it, and its own "Hi," stays.
 *
 * Why Functional: the greeting list is written by social_swiftmail's install
 * and the invitation texts by social_group_invite's, so only the full social
 * profile, with localnodes_platform installed after it as on a real site,
 * has the values a member's mail is built from. symfony_mailer_test keeps
 * sent mail in state behind a null transport; no real mail leaves.
 *
 * @group localnodes_platform
 * @group phase22_functional
 */
final class MailGreetingTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $profile = 'social';

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'socialblue';

  /**
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    // The install's final cron run can reach search_api_solr_cron(), whose
    // request to the DDEV Solr prints its response (as in ActivateRouteTest).
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }

    // Keep the fixture out of the lane's one Solr core.
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }

    $this->container->get('module_installer')->install(['localnodes_platform', 'symfony_mailer_test']);
    $this->rebuildAll();
    $this->config('system.site')->set('name', 'Riverside Neighbors')->save();
  }

  /**
   * The four sign-in link mails, the invitations, and the texts behind them.
   */
  public function testEveryMailGreetsOnce(): void {
    $member = $this->account('robin', 'robin.example@mail.localnodes.xyz');
    $name = $member->getDisplayName();
    $this->assertNotSame('', $name);

    // Our four sign-in link mails, and the account mails whose core bodies
    // greet the member themselves, which stay off the wrapper's greeting.
    $skipped = array_filter(explode(PHP_EOL, (string) $this->config('social_swiftmail.settings')->get('disabled_user_greeting_keys')));
    foreach (['password_reset', 'register_admin_created', 'register_no_approval_required', 'status_activated'] as $op) {
      $this->assertNotContains($op, $skipped, "The wrapper greets the $op mail.");
    }
    foreach (['register_pending_approval', 'status_blocked', 'cancel_confirm', 'status_canceled'] as $op) {
      $this->assertContains($op, $skipped, "The $op mail keeps core's own greeting only.");
    }

    $this->sentMails();
    foreach (['password_reset', 'register_admin_created', 'register_no_approval_required', 'status_activated'] as $op) {
      $this->container->get('plugin.manager.mail')->mail('user', $op, $member->getEmail(), 'en', ['account' => $member], NULL);
      $mails = $this->sentMails();
      $this->assertCount(1, $mails, "One $op mail.");
      $this->assertGreetsOnce($mails[0], 'Hi ' . $name . ',', $op);
    }

    // An organizer invites the member, who already has an account, to a
    // group.
    $organizer = $this->account('olive', 'olive.organizer@mail.localnodes.xyz');
    $organizer->addRole('sitemanager');
    $organizer->save();
    $this->container->get('account_switcher')->switchTo($organizer);
    $group = Group::create(['type' => 'flexible_group', 'label' => 'Repair café', 'uid' => $organizer->id()]);
    $group->save();
    $this->sentMails();
    GroupRelationship::create([
      'type' => 'flexible_group-group_invitation',
      'gid' => $group->id(),
      'entity_id' => $member->id(),
      'invitee_mail' => $member->getEmail(),
      'invitation_status' => 0,
      'uid' => $organizer->id(),
    ])->save();
    $mails = $this->sentMails();
    $this->assertCount(1, $mails, 'One invitation to the member.');
    $this->assertGreetsOnce($mails[0], 'Hi ' . $name . ',', 'existing-member invitation');
    $this->assertStringContainsString('I would like to invite you to join my group Repair café', $this->htmlText($mails[0]));

    // An invitation to an address without an account: Open Social's own
    // "Hi," is its one greeting.
    GroupRelationship::create([
      'type' => 'flexible_group-group_invitation',
      'gid' => $group->id(),
      'entity_id' => 0,
      'invitee_mail' => 'new.neighbor@mail.localnodes.xyz',
      'invitation_status' => 0,
      'uid' => $organizer->id(),
    ])->save();
    $mails = $this->sentMails();
    $this->assertCount(1, $mails, 'One invitation to the new address.');
    $this->assertGreetsOnce($mails[0], 'Hi,', 'new-person invitation');
    $this->container->get('account_switcher')->switchBack();

    // The invitation notice's email text, sent if a site adds email to its
    // notifications-only destinations, starts without "Hi," as well.
    $texts = $this->config('message.template.invited_to_join_group')->get('text');
    $this->assertArrayHasKey(2, $texts);
    $this->assertStringStartsWith('<p>I would like to invite you to my group [message:gtitle]', ltrim($texts[2]['value']));
  }

  /**
   * The mail greets with $greeting, and with no other "Hi", in both parts.
   */
  private function assertGreetsOnce(EmailInterface $email, string $greeting, string $label): void {
    $parts = [
      'HTML part' => $this->htmlText($email),
      'text part' => trim((string) preg_replace('/\s+/u', ' ', (string) $email->getTextBody())),
    ];
    foreach ($parts as $part => $text) {
      $this->assertStringContainsString($greeting, $text, "The $label $part greets the reader.");
      $this->assertSame(1, preg_match_all('/\bHi\b/u', $text), "The $label $part greets once.");
    }
  }

  /**
   * The HTML part as one line of plain text, without its style sheet.
   */
  private function htmlText(EmailInterface $email): string {
    return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) preg_replace('#<style\b.*?</style>#is', '', (string) $email->getHtmlBody())), ENT_QUOTES)));
  }

  /**
   * An account on a real-looking domain.
   */
  private function account(string $name, string $mail): UserInterface {
    $account = $this->drupalCreateUser([], $name, FALSE, ['mail' => $mail]);
    $this->assertInstanceOf(UserInterface::class, $account);
    return $account;
  }

  /**
   * The mail sent so far, as captured by the mailer's test module; clears it.
   *
   * Mail this test process sent is kept in the test process's own capture
   * service, which writes its whole list to state on each send; both are
   * emptied, so no mail is counted twice.
   *
   * @return \Drupal\symfony_mailer\EmailInterface[]
   *   The sent mails.
   */
  private function sentMails(): array {
    $state = $this->container->get('state');
    $state->resetCache();
    $mails = $state->get(MailerTestServiceInterface::STATE_KEY, []);
    $state->delete(MailerTestServiceInterface::STATE_KEY);
    if ($this->container->has('symfony_mailer.test')) {
      $this->container->get('symfony_mailer.test')->getEmails();
    }
    return array_values($mails);
  }

}
