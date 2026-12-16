<?php

declare(strict_types=1);

namespace Drupal\Tests\group_agreements\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\group\Entity\Group;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_agreements\Access\GroupRulesScope;
use Drupal\group_agreements\Entity\GroupRules;
use Drupal\group_agreements\Entity\RulesAcceptance;
use Drupal\social_group_default_route\EventSubscriber\RedirectSubscriber as DefaultRouteRedirectSubscriber;
use Drupal\social_group_flexible_group\EventSubscriber\RedirectSubscriber as FlexibleGroupRedirectSubscriber;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Drupal\user\UserInterface;
use Symfony\Component\HttpFoundation\InputBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Route;

/**
 * Who reads, publishes and lists a group's rules, in every kind of group.
 *
 * Three groups (public, community and members-only) each have an organiser, a
 * plain member, published rules and the member's acceptance. Every viewer is
 * asked the same four questions of each group, before and after the platform
 * empties the site-role group roles: may they read the rules, publish, open
 * the list of acceptances, and view the member's acceptance. A members-only
 * group's rules are for its members only: no site role and not account 1 stand
 * in for membership.
 *
 * @group group_agreements
 */
final class RulesAccessMatrixTest extends GroupAccessKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['block', 'localnodes_platform', 'group_agreements'];

  /**
   * The three kinds of group, by the visibility they are made with.
   */
  private const KINDS = [
    'public' => 'public',
    'community' => 'community',
    'members-only' => 'members',
  ];

  /**
   * Per kind of group: the group, its organiser, its member and its records.
   *
   * @var array<string, array{group: \Drupal\group\Entity\GroupInterface, organiser: \Drupal\user\UserInterface, member: \Drupal\user\UserInterface, rules: \Drupal\group_agreements\Entity\GroupRules, acceptance: \Drupal\group_agreements\Entity\RulesAcceptance}>
   */
  private array $fixtures = [];

  /**
   * The organiser of a fourth group, who is in none of the three.
   */
  private UserInterface $elsewhereOrganiser;

  /**
   * A signed-in person who is in none of the groups.
   */
  private UserInterface $signedIn;

  /**
   * A site manager who is in none of the groups.
   */
  private UserInterface $siteManager;

  /**
   * A content manager who is in none of the groups.
   */
  private UserInterface $contentManager;

  /**
   * An administrator who is in none of the groups.
   */
  private UserInterface $administrator;

  /**
   * A site manager who is made a plain member of every group later.
   */
  private UserInterface $siteManagerMember;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('group_agreements_rules');
    $this->installEntitySchema('group_agreements_acceptance');
    foreach (['sitemanager', 'contentmanager'] as $role) {
      // Fresh Open Social feature-install grants, absent from the role YAML.
      user_role_grant_permissions($role, [
        'bypass node access', 'administer nodes', 'manage all groups',
        'view public flexible_group group', 'view community flexible_group group',
        'view members flexible_group group',
      ]);
    }
    $handler = $this->container->get('module_handler');
    $handler->loadInclude('localnodes_platform', 'install');
    $handler->loadInclude('group_agreements', 'install');
    group_agreements_install(FALSE);

    $this->signedIn = $this->person('matrix_signed_in', ['verified']);
    $this->siteManager = $this->person('matrix_site_manager', ['verified', 'sitemanager']);
    $this->contentManager = $this->person('matrix_content_manager', ['verified', 'contentmanager']);
    $this->administrator = $this->person('matrix_administrator', ['verified', 'administrator']);
    $this->siteManagerMember = $this->person('matrix_site_manager_member', ['verified', 'sitemanager']);
    $this->elsewhereOrganiser = $this->person('matrix_elsewhere_organiser', ['verified']);
    $elsewhere = $this->makeGroup('Elsewhere circle', 'public', $this->elsewhereOrganiser);
    $this->assertNotNull($elsewhere->id());

    foreach (self::KINDS as $kind => $visibility) {
      $organiser = $this->person('matrix_organiser_' . $visibility, ['verified']);
      $member = $this->person('matrix_member_' . $visibility, ['verified']);
      $group = $this->makeGroup(ucfirst($kind) . ' circle', $visibility, $organiser);
      $group->addMember($member);
      $repository = $this->container->get('group_agreements.repository');
      $rules = $repository->publish($group, $organiser, ucfirst($kind) . ' circle rules', "Take turns.\n\nAsk first.", 'Agreed at the first meetup.');
      $acceptance = $repository->accept($rules, $member);
      $this->fixtures[$kind] = [
        'group' => $group,
        'organiser' => $organiser,
        'member' => $member,
        'rules' => $rules,
        'acceptance' => $acceptance,
      ];
    }
  }

  /**
   * Makes a person with the given site roles.
   *
   * @param string $name
   *   The account name.
   * @param string[] $roles
   *   The site roles.
   */
  private function person(string $name, array $roles): UserInterface {
    return $this->createUser([], $name, FALSE, ['roles' => $roles]);
  }

  /**
   * Makes a flexible group with the given account as its organiser.
   */
  private function makeGroup(string $label, string $visibility, UserInterface $organiser): GroupInterface {
    $group = Group::create([
      'type' => 'flexible_group',
      'label' => $label,
      'uid' => $organiser->id(),
      'field_flexible_group_visibility' => $visibility,
    ]);
    $group->save();
    if ($group->getMember($organiser) === FALSE) {
      $group->addMember($organiser, ['group_roles' => ['flexible_group-group_manager']]);
    }
    return $group;
  }

  /**
   * Forgets every cached access answer, as a new request would.
   */
  private function resetAccessCaches(): void {
    $entities = $this->container->get('entity_type.manager');
    foreach (['group', 'group_content', 'group_agreements_rules', 'group_agreements_acceptance'] as $type) {
      $entities->getAccessControlHandler($type)->resetCache();
      $entities->getStorage($type)->resetCache();
    }
    drupal_static_reset();
  }

  /**
   * The scope service under test.
   */
  private function scope(): GroupRulesScope {
    return $this->container->get('group_agreements.scope');
  }

  /**
   * The viewers who are not members of a group, by name, for that group.
   *
   * @return array<string, \Drupal\Core\Session\AccountInterface>
   *   The accounts.
   */
  private function outsiders(): array {
    return [
      'a signed-out visitor' => $this->anonymous(),
      'a signed-in non-member' => $this->signedIn,
      'an organiser of another group' => $this->elsewhereOrganiser,
      'a site manager who is not a member' => $this->siteManager,
      'a content manager who is not a member' => $this->contentManager,
      'an administrator who is not a member' => $this->administrator,
      'account 1 who is not a member' => $this->siteOwner,
    ];
  }

  /**
   * The answers of one viewer on one group's rules, as asked.
   *
   * @return array{read: bool, publish: bool, list: bool, acceptance: bool}
   *   The four answers.
   */
  private function ask(string $kind, AccountInterface $viewer, ?RulesAcceptance $acceptance = NULL): array {
    $group = $this->fixtures[$kind]['group'];
    $acceptance ??= $this->fixtures[$kind]['acceptance'];
    return [
      'read' => $this->scope()->readAccess($group, $viewer)->isAllowed(),
      'publish' => $this->scope()->publishAccess($group, $viewer)->isAllowed(),
      'list' => $this->scope()->listAccess($group, $viewer)->isAllowed(),
      'acceptance' => $acceptance->access('view', $viewer),
    ];
  }

  /**
   * Checks every viewer's answers on every group.
   *
   * @param string $when
   *   Names the moment in the failure messages.
   * @param bool $withSiteManagerMember
   *   Whether the site manager who is a member is a row too.
   *
   * @return array<string, array<string, array<string, bool>>>
   *   The answers as given, by kind of group and viewer.
   */
  private function checkTable(string $when, bool $withSiteManagerMember): array {
    $this->resetAccessCaches();
    $given = [];
    foreach (array_keys(self::KINDS) as $kind) {
      $fixture = $this->fixtures[$kind];
      $group = $fixture['group'];
      $membersOnly = $kind === 'members-only';

      $viewers = [
        'the member' => $fixture['member'],
        'the organiser' => $fixture['organiser'],
      ] + $this->outsiders();
      if ($withSiteManagerMember) {
        $viewers['a site manager who is a plain member'] = $this->siteManagerMember;
      }

      foreach ($viewers as $who => $viewer) {
        $answers = $this->ask($kind, $viewer);
        $given[$kind][$who] = $answers;
        $isMember = $viewer === $fixture['member'] || $viewer === $fixture['organiser'] || $viewer === $this->siteManagerMember;
        $isOrganiser = $viewer === $fixture['organiser'];
        $isOwnerOfRecord = $viewer === $fixture['member'];

        if ($membersOnly || $isMember) {
          $expectedRead = $isMember;
        }
        else {
          $expectedRead = $group->access('view', $viewer);
        }
        $this->assertSame($expectedRead, $answers['read'], "$when, $kind group, $who: may read the rules.");
        $this->assertSame($isOrganiser, $answers['publish'], "$when, $kind group, $who: may publish.");
        $this->assertSame($isOrganiser, $answers['list'], "$when, $kind group, $who: may open the list of acceptances.");
        $this->assertSame($isOwnerOfRecord || $isOrganiser, $answers['acceptance'], "$when, $kind group, $who: may view the member's acceptance.");
      }
    }
    return $given;
  }

  /**
   * Every row holds before the platform's protect step and after it.
   */
  public function testEveryViewerGetsExactlyTheDrawnAccess(): void {
    // Before the protect step the site-manager group roles still carry every
    // permission. The control shows stock is permissive there, so a refusal
    // below comes from the module's own check and not from the setup.
    $membersOnly = $this->fixtures['members-only']['group'];
    $this->resetAccessCaches();
    $this->assertTrue(
      $membersOnly->access('view', $this->siteManager),
      'Before the protect step stock lets a site manager view a members-only group.',
    );
    $before = $this->checkTable('before the protect step', FALSE);

    _localnodes_platform_protect_private_groups();
    foreach (self::KINDS as $kind => $visibility) {
      $this->fixtures[$kind]['group']->addMember($this->siteManagerMember);
    }
    $this->resetAccessCaches();
    $this->assertFalse(
      $membersOnly->access('view', $this->siteManager),
      'After the protect step stock no longer lets a site manager view a members-only group they are not in.',
    );
    $after = $this->checkTable('after the protect step', TRUE);

    // The non-member rows are the same before and after.
    foreach ($before as $kind => $rows) {
      foreach ($rows as $who => $answers) {
        $this->assertSame($answers, $after[$kind][$who], "$kind group, $who: the same answers before and after the protect step.");
      }
    }
  }

  /**
   * Account 1 and the administrator are refused on a members-only group.
   *
   * Spelled out apart from the table, because it is the point of the rule: no
   * exception for account 1 or any site role, before or after the protect
   * step.
   */
  public function testAccountOneAndAdministratorAreNotLetIntoMembersOnlyGroup(): void {
    $group = $this->fixtures['members-only']['group'];
    foreach (['before' => FALSE, 'after' => TRUE] as $when => $protect) {
      if ($protect) {
        _localnodes_platform_protect_private_groups();
      }
      $this->resetAccessCaches();
      foreach (['account 1' => $this->siteOwner, 'an administrator' => $this->administrator] as $who => $viewer) {
        $this->assertFalse($this->scope()->canRead($group, $viewer), "$who may not read a members-only group's rules, $when the protect step.");
        $this->assertFalse($this->scope()->readAccess($group, $viewer)->isAllowed(), "$who gets no read access, $when the protect step.");
        $this->assertFalse($this->scope()->publishAccess($group, $viewer)->isAllowed(), "$who may not publish, $when the protect step.");
        $this->assertFalse($this->scope()->listAccess($group, $viewer)->isAllowed(), "$who may not open the list, $when the protect step.");
      }
    }
  }

  /**
   * A site manager who is a member reads as any member does, and no more.
   */
  public function testSiteManagerWhoIsMemberReadsAsMemberDoes(): void {
    _localnodes_platform_protect_private_groups();
    $fixture = $this->fixtures['members-only'];
    $group = $fixture['group'];
    $group->addMember($this->siteManagerMember);
    $repository = $this->container->get('group_agreements.repository');
    $own = $repository->accept($fixture['rules'], $this->siteManagerMember);
    $this->resetAccessCaches();

    $this->assertTrue($this->scope()->readAccess($group, $this->siteManagerMember)->isAllowed(), 'The rules are read as any member reads them.');
    $this->assertFalse($this->scope()->publishAccess($group, $this->siteManagerMember)->isAllowed(), 'Publishing is refused: not the group organiser.');
    $this->assertFalse($this->scope()->listAccess($group, $this->siteManagerMember)->isAllowed(), 'The list is refused: not the group organiser.');
    $this->assertTrue($own->access('view', $this->siteManagerMember), 'Their own acceptance is theirs to read.');
    $this->assertFalse($fixture['acceptance']->access('view', $this->siteManagerMember), 'Another member\'s acceptance is not theirs to read.');
    $this->assertTrue($own->access('view', $fixture['organiser']), 'The organiser reads it.');
    $this->assertFalse($own->access('view', $fixture['member']), 'Another member does not.');
    $this->assertFalse($own->access('view', $this->siteManager), 'A site manager outside the group does not.');
    $this->assertInstanceOf(GroupRules::class, $fixture['rules']);
  }

  /**
   * Builds an exception event for a request to a route of a group.
   */
  private function exceptionEvent(string $routeName, GroupInterface $group, \Throwable $throwable, AccountInterface $viewer): ExceptionEvent {
    $request = Request::create('/group/' . $group->id() . '/rules');
    $request->attributes->set('_route', $routeName);
    $request->attributes->set('_route_object', new Route('/group/{group}/rules'));
    $request->attributes->set('_raw_variables', new InputBag(['group' => (string) $group->id()]));
    $request->attributes->set('group', $group);
    $this->container->get('request_stack')->push($request);
    $this->container->get('current_user')->setAccount($viewer);
    return new ExceptionEvent($this->container->get('http_kernel'), $request, HttpKernelInterface::MAIN_REQUEST, $throwable);
  }

  /**
   * Runs the subscriber on one answer and says what it came out as.
   */
  private function answerAfterSubscriber(string $routeName, GroupInterface $group, \Throwable $throwable, AccountInterface $viewer): \Throwable {
    $event = $this->exceptionEvent($routeName, $group, $throwable, $viewer);
    $this->container->get('group_agreements.hidden_group_not_found')->onException($event);
    $this->container->get('request_stack')->pop();
    return $event->getThrowable();
  }

  /**
   * A refusal on the module's routes becomes "not found" for outsiders only.
   *
   * Account 1 and the administrator are outsiders too, before the protect step
   * as well as after it. Another route, an open or community group, a member
   * and every answer that is not a refusal keep the answer they had.
   */
  public function testRefusalBecomesNotFoundForOutsidersOfMembersOnlyGroup(): void {
    $routes = ['group_agreements.rules', 'group_agreements.publish', 'group_agreements.acceptances'];
    $membersOnly = $this->fixtures['members-only']['group'];
    foreach (['before' => FALSE, 'after' => TRUE] as $when => $protect) {
      if ($protect) {
        _localnodes_platform_protect_private_groups();
        $membersOnly->addMember($this->siteManagerMember);
      }
      $this->resetAccessCaches();
      foreach ($routes as $route) {
        foreach ($this->outsiders() as $who => $viewer) {
          $refusal = new AccessDeniedHttpException();
          $answer = $this->answerAfterSubscriber($route, $membersOnly, $refusal, $viewer);
          $this->assertInstanceOf(NotFoundHttpException::class, $answer, "$when the protect step, $route, $who: a refusal becomes not found.");
        }
        $members = [
          'the member' => $this->fixtures['members-only']['member'],
          'the organiser' => $this->fixtures['members-only']['organiser'],
        ];
        if ($protect) {
          $members['a site manager who is a plain member'] = $this->siteManagerMember;
        }
        foreach ($members as $who => $viewer) {
          $refusal = new AccessDeniedHttpException();
          $this->assertSame($refusal, $this->answerAfterSubscriber($route, $membersOnly, $refusal, $viewer), "$when the protect step, $route, $who: a member's refusal is left as it was.");
        }
      }
    }

    $refusal = new AccessDeniedHttpException();
    $this->assertSame($refusal, $this->answerAfterSubscriber('entity.group.canonical', $membersOnly, $refusal, $this->signedIn), 'A refusal on another route is left as it was.');
    $this->assertSame($refusal, $this->answerAfterSubscriber('group_agreements', $membersOnly, $refusal, $this->signedIn), 'A route name that only resembles the module is left as it was.');
    foreach (['public', 'community'] as $kind) {
      $group = $this->fixtures[$kind]['group'];
      foreach ($routes as $route) {
        foreach ($this->outsiders() as $who => $viewer) {
          $refusal = new AccessDeniedHttpException();
          $this->assertSame($refusal, $this->answerAfterSubscriber($route, $group, $refusal, $viewer), "The $kind group, $route, $who: a refusal is left as it was.");
        }
      }
    }
    foreach ([new NotFoundHttpException(), new \RuntimeException('Something else.')] as $other) {
      foreach ($this->outsiders() as $who => $viewer) {
        $this->assertSame($other, $this->answerAfterSubscriber('group_agreements.rules', $membersOnly, $other, $viewer), "$who: an answer that is not a refusal is left as it was.");
      }
    }
  }

  /**
   * Runs both of the module's subscribers, in the order the dispatcher gives.
   *
   * The one with the higher priority goes first, as in a real request.
   */
  private function answerAfterBothSubscribers(string $routeName, GroupInterface $group, \Throwable $throwable, AccountInterface $viewer): \Throwable {
    $event = $this->exceptionEvent($routeName, $group, $throwable, $viewer);
    $dispatcher = $this->container->get('event_dispatcher');
    $services = [];
    foreach (['group_agreements.hidden_group_not_found', 'group_agreements.rules_page_refusal'] as $id) {
      $service = $this->container->get($id);
      $services[$dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$service, 'onException'])][] = $service;
    }
    krsort($services);
    foreach ($services as $same) {
      foreach ($same as $service) {
        $service->onException($event);
      }
    }
    $this->container->get('request_stack')->pop();
    return $event->getThrowable();
  }

  /**
   * A refusal on the module's routes stays on the address as a plain 403.
   *
   * Everyone who can see the group but may not use the page ends with an
   * exception that is not the access-denied class, so Open Social's move to
   * the About page does not match it. Outsiders of a members-only group still
   * end with "not found". Other routes and other answers are left alone.
   */
  public function testRefusalStaysOnTheAddressForViewersOfTheGroup(): void {
    $routes = ['group_agreements.publish', 'group_agreements.acceptances'];
    foreach (['public', 'community'] as $kind) {
      $group = $this->fixtures[$kind]['group'];
      $viewers = ['the member' => $this->fixtures[$kind]['member']] + $this->outsiders();
      foreach ($routes as $route) {
        foreach ($viewers as $who => $viewer) {
          $answer = $this->answerAfterBothSubscribers($route, $group, new AccessDeniedHttpException(), $viewer);
          $this->assertNotInstanceOf(AccessDeniedHttpException::class, $answer, "The $kind group, $route, $who: the refusal is no longer the access-denied class.");
          $this->assertInstanceOf(HttpExceptionInterface::class, $answer, "The $kind group, $route, $who: the answer is still an HTTP answer.");
          $this->assertSame(403, $answer->getStatusCode(), "The $kind group, $route, $who: the status is 403.");
        }
      }
    }

    $membersOnly = $this->fixtures['members-only']['group'];
    foreach (['group_agreements.rules', 'group_agreements.publish', 'group_agreements.acceptances'] as $route) {
      foreach ($this->outsiders() as $who => $viewer) {
        $answer = $this->answerAfterBothSubscribers($route, $membersOnly, new AccessDeniedHttpException(), $viewer);
        $this->assertInstanceOf(NotFoundHttpException::class, $answer, "Members-only group, $route, $who: still not found.");
      }
    }
    foreach ($routes as $route) {
      $answer = $this->answerAfterBothSubscribers($route, $membersOnly, new AccessDeniedHttpException(), $this->fixtures['members-only']['member']);
      $this->assertNotInstanceOf(AccessDeniedHttpException::class, $answer, "Members-only group, $route, the member: not the access-denied class.");
      $this->assertSame(403, $answer->getStatusCode(), "Members-only group, $route, the member: the status is 403.");
    }

    $refusal = new AccessDeniedHttpException();
    $this->assertSame($refusal, $this->answerAfterBothSubscribers('entity.group.canonical', $this->fixtures['public']['group'], $refusal, $this->signedIn), 'A refusal on another route is left as the same object.');
    $this->assertSame($refusal, $this->answerAfterBothSubscribers('group_agreements', $this->fixtures['public']['group'], $refusal, $this->signedIn), 'A route name that only resembles the module is left as the same object.');
    foreach ([new NotFoundHttpException(), new \RuntimeException('Something else.')] as $other) {
      $this->assertSame($other, $this->answerAfterBothSubscribers('group_agreements.publish', $this->fixtures['public']['group'], $other, $this->signedIn), 'An answer that is not a refusal is left as the same object.');
    }
  }

  /**
   * The subscribers run ahead of the stock redirects and sign-in.
   */
  public function testSubscriberRunsAheadOfTheStockRedirect(): void {
    $dispatcher = $this->container->get('event_dispatcher');
    $service = $this->container->get('group_agreements.hidden_group_not_found');
    $this->assertSame(150, $dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$service, 'onException']));
    $refusal = $this->container->get('group_agreements.rules_page_refusal');
    $this->assertSame(120, $dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$refusal, 'onException']));
    $redirect = $this->container->get('social_group_flexible_group.redirect_subscriber');
    $this->assertSame(100, $dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$redirect, 'onKernelException']));

    // Both stock redirects, read from their own declarations.
    $default = DefaultRouteRedirectSubscriber::getSubscribedEvents();
    $flexible = FlexibleGroupRedirectSubscriber::getSubscribedEvents();
    $defaultPriority = $default[KernelEvents::EXCEPTION][0][1];
    $flexiblePriority = $flexible[KernelEvents::EXCEPTION][0][1];
    $notFoundPriority = $dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$service, 'onException']);
    $refusalPriority = $dispatcher->getListenerPriority(KernelEvents::EXCEPTION, [$refusal, 'onException']);
    $this->assertSame(101, $defaultPriority);
    $this->assertSame(100, $flexiblePriority);
    $this->assertGreaterThan($refusalPriority, $notFoundPriority, 'Not found first, then the plain refusal.');
    $this->assertGreaterThan($defaultPriority, $refusalPriority, 'The plain refusal runs before the default-route redirect.');
    $this->assertGreaterThan($flexiblePriority, $defaultPriority);
  }

}
