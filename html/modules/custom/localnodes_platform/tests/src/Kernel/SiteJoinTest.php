<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Routing\RouteMatch;
use Drupal\Core\Routing\RouteObjectInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\ginvite\GroupInvitationLoaderInterface;
use Drupal\localnodes_platform\Account\JoinRefused;
use Drupal\localnodes_platform\Account\SiteJoin;
use Drupal\localnodes_platform\Form\SiteSharingForm;
use Drupal\symfony_mailer_test\MailerTestServiceInterface;
use Drupal\user\Entity\Role;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Routing\Route;

/**
 * How people join the whole site: every way of making an account obeys it.
 *
 * @group localnodes_platform
 */
final class SiteJoinTest extends LocalNodesEmailKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system', 'user', 'filter', 'field', 'block', 'symfony_mailer',
    'symfony_mailer_test', 'social_swiftmail', 'localnodes_platform',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installSchema('user', ['users_data']);
    $this->config('user.settings')->set('register', 'visitors')->save();
    User::create(['uid' => 1, 'name' => 'root-reserved', 'status' => 1])->save();
    Role::create(['id' => 'sitemanager', 'label' => 'Site manager'])->grantPermission('administer users')->save();
    User::create(['name' => 'Mo', 'mail' => 'mo@mail.localnodes.xyz', 'status' => 1, 'roles' => ['sitemanager']])->save();
    $this->container->get('router.builder')->rebuild();
  }

  /**
   * Sets how people join, who was invited, and puts the test on a page.
   */
  private function site(?string $method, array $invited = [], bool $page = TRUE): SiteJoin {
    $this->config('localnodes_platform.settings')->set('join_method', $method)->save();
    $loader = $this->createMock(GroupInvitationLoaderInterface::class);
    $loader->method('loadByProperties')->willReturnCallback(fn (array $filters): array => $filters['invitation_status'] === 0 && in_array($filters['invitee_mail'], $invited, TRUE) ? ['invitation'] : []);
    $join = new SiteJoin(
      $this->container->get('config.factory'),
      $this->container->get('entity_type.manager'),
      new RouteMatch($page ? 'siwe_login.verify' : NULL, new Route('/')),
      $this->container->get('flood'),
      $this->container->get('messenger'),
      $this->container->get('request_stack'),
      $this->container->get('logger.factory'),
      $this->container->get('email_factory'),
      $loader,
    );
    $this->container->set('localnodes_platform.site_join', $join);
    return $join;
  }

  /**
   * Saves an account the way wallet sign-in does: active, no form.
   */
  private function wallet(string $name, string $mail): User {
    $account = User::create(['name' => $name, 'mail' => $mail, 'status' => 1]);
    $account->save();
    return User::load($account->id());
  }

  /**
   * Submits the register form; returns its state.
   */
  private function signUp(string $name, string $mail): FormStateInterface {
    $form_object = $this->container->get('entity_type.manager')->getFormObject('user', 'register');
    $form_object->setEntity(User::create());
    $form_state = (new FormState())->setValues(['name' => $name, 'mail' => $mail, 'terms_consent' => 1, 'op' => 'Create new account']);
    $this->container->get('form_builder')->submitForm($form_object, $form_state);
    return $form_state;
  }

  /**
   * Whether an account of this name exists.
   */
  private function named(string $name): ?User {
    $found = $this->container->get('entity_type.manager')->getStorage('user')->loadByProperties(['name' => $name]);
    return $found ? reset($found) : NULL;
  }

  /**
   * The mails sent to site managers about requests so far.
   */
  private function requestMails(): array {
    $mails = $this->container->get('state')->get(MailerTestServiceInterface::STATE_KEY, []);
    return array_values(array_filter($mails, fn ($mail) => $mail->getType() === 'localnodes_join'));
  }

  /**
   * Open to join, and a site from before the setting, stay as they were.
   */
  public function testOpenSitesAreUnchanged(): void {
    foreach ([SiteJoin::DIRECT, NULL] as $i => $method) {
      $this->site($method);
      $this->assertTrue($this->wallet("wallet$i", "0x$i@ethereum.local")->isActive());
      $this->assertSame([], $this->signUp("form$i", "form$i@example.org")->getErrors());
      $this->assertTrue($this->named("form$i")->isActive());
    }
    $this->assertSame([], $this->requestMails());
  }

  /**
   * A value nobody chose closes the site rather than opening it.
   */
  public function testUnknownValueIsInviteOnly(): void {
    $this->assertSame(SiteJoin::ADDED, $this->site('opne')->method());
  }

  /**
   * Request to join: the account waits, and a site manager hears of it.
   */
  public function testRequestWaitsForApproval(): void {
    $this->site(SiteJoin::REQUEST, ['ann@example.org']);
    $this->assertFalse($this->wallet('wallet', '0x1@ethereum.local')->isActive());
    $this->assertSame([], $this->signUp('form', 'form@example.org')->getErrors());
    $this->assertFalse($this->named('form')->isActive());
    $this->assertTrue($this->wallet('ann', 'ann@example.org')->isActive(), 'An invited person does not wait.');

    $mails = $this->requestMails();
    $this->assertSame(['wallet asks to join Repair Collective', 'form asks to join Repair Collective'], array_map(fn ($mail) => $mail->getSubject(), $mails));
    $this->assertSame('mo@mail.localnodes.xyz', $mails[0]->getTo()[0]->getEmail());
    $this->assertStringContainsString('/admin/people', $mails[0]->getHtmlBody());

    $waiting = $this->named('form');
    $waiting->activate()->save();
    $this->assertTrue(User::load($waiting->id())->isActive(), 'An approval is kept.');
  }

  /**
   * Many requests do not fill the managers' inboxes.
   */
  public function testRequestMailsAreLimited(): void {
    $this->site(SiteJoin::REQUEST);
    for ($i = 0; $i < 13; $i++) {
      $this->wallet("w$i", "0x$i@ethereum.local");
    }
    $this->assertCount(10, $this->requestMails());
  }

  /**
   * Invite only: no account without an invitation, by any door.
   */
  public function testInviteOnlyRefusesTheUninvited(): void {
    $this->site(SiteJoin::ADDED, ['ann@example.org', 'bo@example.org']);
    try {
      $this->wallet('wallet', '0x1@ethereum.local');
      $this->fail('The account was made.');
    }
    catch (\Exception $e) {
      $this->assertNotNull(JoinRefused::in($e));
    }
    $this->assertNull($this->named('wallet'));

    $this->assertSame([(string) SiteJoin::refusal()], array_map('strval', array_values($this->signUp('form', 'form@example.org')->getErrors())));
    $this->assertNull($this->named('form'));

    $this->assertTrue($this->wallet('ann', 'ann@example.org')->isActive());
    $this->assertSame([], $this->signUp('bo', 'bo@example.org')->getErrors());
    $this->assertTrue($this->named('bo')->isActive());
  }

  /**
   * Site managers, drush and existing members are never stopped.
   */
  public function testOthersAreNotJoining(): void {
    $this->site(SiteJoin::ADDED, [], FALSE);
    $member = $this->wallet('from-drush', 'drush@example.org');
    $this->assertTrue($member->isActive());

    $this->site(SiteJoin::ADDED);
    $member->set('mail', 'new@example.org')->save();
    $this->assertSame('new@example.org', User::load($member->id())->getEmail());

    $this->container->get('current_user')->setAccount($this->named('Mo'));
    $this->assertTrue($this->wallet('added', 'added@example.org')->isActive());
  }

  /**
   * A waiting account gets no session that would open at its approval.
   */
  public function testWaitingAccountGetsNoSession(): void {
    $this->site(SiteJoin::REQUEST);
    $account = $this->wallet('wallet', '0x1@ethereum.local');
    $request = Request::create('/');
    $session = new Session(new MockArraySessionStorage());
    $request->setSession($session);
    $this->container->get('request_stack')->push($request);
    $this->container->set('session', $session);
    user_login_finalize($account);
    $this->assertNull($session->get('uid'));
    $this->assertTrue($this->container->get('current_user')->isAnonymous());
    $this->assertCount(1, $this->container->get('messenger')->messagesByType('status'));

    $account->activate()->save();
    user_login_finalize($account);
    $this->assertSame((int) $account->id(), (int) $session->get('uid'));
  }

  /**
   * A refusal no form caught is answered in words, as a page or as JSON.
   */
  public function testRefusalIsAnswered(): void {
    $subscriber = $this->container->get('localnodes_platform.join_refused_subscriber');
    $kernel = $this->createMock(HttpKernelInterface::class);
    $wrapped = new \RuntimeException('storage', 0, new JoinRefused('no'));

    $event = new ExceptionEvent($kernel, Request::create('/siwe/email'), HttpKernelInterface::MAIN_REQUEST, $wrapped);
    $subscriber->onException($event);
    $this->assertSame(303, $event->getResponse()?->getStatusCode());
    $this->assertCount(1, $this->container->get('messenger')->messagesByType('error'));

    $json = Request::create('/siwe/verify', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json']);
    $event = new ExceptionEvent($kernel, $json, HttpKernelInterface::MAIN_REQUEST, $wrapped);
    $subscriber->onException($event);
    $this->assertSame(403, $event->getResponse()?->getStatusCode());

    $event = new ExceptionEvent($kernel, $json, HttpKernelInterface::MAIN_REQUEST, new \RuntimeException('other'));
    $subscriber->onException($event);
    $this->assertNull($event->getResponse());
  }

  /**
   * The settings page shows the three choices and saves them.
   */
  public function testSettingsForm(): void {
    $this->site(NULL);
    $sharing = $this->container->get('localnodes_platform.site_sharing');
    $this->assertSame(['visibility' => 'community', 'join' => 'direct', 'listed' => FALSE], $sharing->choices());

    $form_state = (new FormState())->setValues(['visibility' => 'public', 'join' => SiteJoin::REQUEST, 'listed' => '1']);
    $this->container->get('form_builder')->submitForm(SiteSharingForm::class, $form_state);
    $this->assertSame([], $form_state->getErrors());
    $this->assertSame('public', $this->config('entity_access_by_field.settings')->get('default_visibility'));
    $this->assertSame(SiteJoin::REQUEST, $this->config('localnodes_platform.settings')->get('join_method'));
    $this->assertTrue($this->config('localnodes_platform.settings')->get('hub_listed'));

    $form_state = (new FormState())->setValues(['visibility' => 'community', 'join' => SiteJoin::ADDED, 'listed' => '0']);
    $this->container->get('form_builder')->submitForm(SiteSharingForm::class, $form_state);
    $this->assertSame(['visibility' => 'community', 'join' => 'added', 'listed' => FALSE], $sharing->choices());

    $this->assertSame(['direct' => 'Open to join', 'request' => 'Request to join', 'added' => 'Invite only'], array_map('strval', SiteJoin::labels()));
  }

  /**
   * Site managers and administrators open that page; visitors do not.
   */
  public function testSettingsPageAccess(): void {
    $access = $this->container->get('access_manager');
    foreach (['administer users', 'administer social site configuration'] as $permission) {
      $manager = $this->createMock(AccountInterface::class);
      $manager->method('hasPermission')->willReturnCallback(fn (string $asked): bool => $asked === $permission);
      $this->assertTrue($access->checkNamedRoute('localnodes_platform.site_sharing', [], $manager), $permission);
    }
    $this->assertFalse($access->checkNamedRoute('localnodes_platform.site_sharing', [], new AnonymousUserSession()));
  }

}
