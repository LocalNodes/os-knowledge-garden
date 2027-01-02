<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Browse;
use Drupal\localnodes_app\Create;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app\Membership;
use Drupal\social_event\Entity\Node\EventInterface;
use Drupal\user\RoleInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Answers the website and the phone app.
 *
 * AnswersApps says what each status means.
 */
final class AppController extends ControllerBase {

  use AnswersApps;

  public function __construct(
    private readonly AppViews $views,
    private readonly EventSignup $signup,
    private readonly Browse $browse,
    private readonly Membership $membership,
    private readonly Create $create,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('localnodes_app.views'),
      $container->get('localnodes_app.event_signup'),
      $container->get('localnodes_app.browse'),
      $container->get('localnodes_app.membership'),
      $container->get('localnodes_app.create'),
    );
  }

  /**
   * What the app needs to know before anyone signs in.
   */
  public function community(): JsonResponse {
    return $this->json([
      'name' => (string) $this->config('system.site')->get('name'),
      'visitors' => (bool) $this->entityTypeManager()->getStorage('user_role')->load(RoleInterface::ANONYMOUS_ID)?->hasPermission('access content'),
    ]);
  }

  public function me(): JsonResponse {
    return $this->signedIn(function (): array {
      $user = $this->entityTypeManager()->getStorage('user')->load($this->currentUser()->id());
      return ['id' => $user->uuid(), 'name' => (string) $user->getDisplayName()];
    });
  }

  public function myGroups(): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->myGroups($this->currentUser()));
  }

  public function myEvents(): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->myEvents($this->currentUser()));
  }

  public function group(string $uuid): JsonResponse {
    return $this->anyone($this->aboutGroup($uuid, fn (GroupInterface $group): array => $this->views->group($group, $this->currentUser())));
  }

  public function groupEvents(string $uuid): JsonResponse {
    return $this->anyone($this->aboutGroup($uuid, fn (GroupInterface $group): array => $this->views->groupEvents($group, $this->currentUser())));
  }

  public function event(string $uuid): JsonResponse {
    return $this->anyone($this->aboutEvent($uuid, static function (): void {}));
  }

  public function signUp(string $uuid): JsonResponse {
    return $this->withEvent($uuid, fn (EventInterface $event) => $this->signup->signUp($event, $this->currentUser()));
  }

  public function cancelSignUp(string $uuid): JsonResponse {
    return $this->withEvent($uuid, fn (EventInterface $event) => $this->signup->cancel($event, $this->currentUser()));
  }

  public function feed(Request $request): JsonResponse {
    return $this->anyone(fn (): array => $this->browse->feed($this->currentUser(), $this->given($request, 'after')));
  }

  public function findGroups(Request $request): JsonResponse {
    return $this->anyone(fn (): array => $this->browse->groups($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function findEvents(Request $request): JsonResponse {
    return $this->anyone(fn (): array => $this->browse->findEvents($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function findTopics(Request $request): JsonResponse {
    return $this->anyone(fn (): array => $this->browse->findTopics($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function groupTopics(string $uuid, Request $request): JsonResponse {
    return $this->anyone($this->aboutGroup($uuid, fn (GroupInterface $group): array => $this->browse->findTopics($this->currentUser(), NULL, $this->given($request, 'after'), $group)));
  }

  public function topic(string $uuid): JsonResponse {
    return $this->anyone(function () use ($uuid): ?array {
      $topic = Uuid::isValid($uuid) ? $this->views->findTopic($uuid, $this->currentUser()) : NULL;
      return $topic ? $this->views->topic($topic, $this->currentUser()) : NULL;
    });
  }

  public function post(string $uuid): JsonResponse {
    return $this->anyone(function () use ($uuid): ?array {
      $post = Uuid::isValid($uuid) ? $this->views->findPost($uuid, $this->currentUser()) : NULL;
      return $post ? $this->views->post($post, $this->currentUser()) : NULL;
    });
  }

  public function groupPosts(string $uuid, Request $request): JsonResponse {
    return $this->anyone($this->aboutGroup($uuid, fn (GroupInterface $group): array => $this->browse->groupPosts($this->currentUser(), $this->given($request, 'after'), $group)));
  }

  public function comments(string $kind, string $uuid, Request $request): JsonResponse {
    return $this->anyone($this->aboutItem($kind, $uuid, fn (FieldableEntityInterface $item): array => $this->views->commentsOn($item, $this->currentUser(), $this->given($request, 'after'))));
  }

  public function createComment(string $kind, string $uuid, Request $request): JsonResponse {
    return $this->withItem($kind, $uuid, fn (FieldableEntityInterface $item): array => $this->views->comment($this->create->comment($item, $this->sent($request), $this->currentUser())), 201);
  }

  public function join(string $uuid): JsonResponse {
    return $this->withGroup($uuid, function (GroupInterface $group): array {
      $this->membership->join($group, $this->currentUser());
      return $this->views->group($group, $this->currentUser());
    });
  }

  /**
   * Leaves a group, and answers with it, or 404 if that hides it from them.
   */
  public function leave(string $uuid): JsonResponse {
    return $this->withGroup($uuid, function (GroupInterface $group) use ($uuid): ?array {
      $this->membership->leave($group, $this->currentUser());
      $this->entityTypeManager()->getAccessControlHandler('group')->resetCache();
      $left = $this->views->findGroup($uuid, $this->currentUser());
      return $left ? $this->views->group($left, $this->currentUser()) : NULL;
    });
  }

  public function createOptions(): JsonResponse {
    return $this->signedIn(fn (): array => $this->create->options($this->currentUser()));
  }

  public function createGroup(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->group($this->create->group($this->sent($request), $this->currentUser()), $this->currentUser()), 201);
  }

  public function createEvent(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->event($this->create->event($this->sent($request), $this->currentUser()), $this->currentUser()), 201);
  }

  public function createTopic(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->topic($this->create->topic($this->sent($request), $this->currentUser()), $this->currentUser()), 201);
  }

  public function createPost(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->views->post($this->create->post($this->sent($request), $this->currentUser()), $this->currentUser()), 201);
  }

  /**
   * What the app sent, as an array.
   */
  private function sent(Request $request): array {
    $sent = json_decode($request->getContent(), TRUE);
    return is_array($sent) ? $sent : throw new InvalidInput('', 'Send the new item as JSON.');
  }

  private function withItem(string $kind, string $uuid, callable $answer, int $status = 200): JsonResponse {
    return $this->signedIn($this->aboutItem($kind, $uuid, $answer), $status);
  }

  private function withGroup(string $uuid, callable $answer): JsonResponse {
    return $this->signedIn($this->aboutGroup($uuid, $answer));
  }

  private function withEvent(string $uuid, callable $change): JsonResponse {
    return $this->signedIn($this->aboutEvent($uuid, $change));
  }

  /**
   * An answer about something that can have comments.
   */
  private function aboutItem(string $kind, string $uuid, callable $answer): \Closure {
    return function () use ($kind, $uuid, $answer): ?array {
      $item = !Uuid::isValid($uuid) ? NULL : match ($kind) {
        'topics' => $this->views->findTopic($uuid, $this->currentUser()),
        'events' => $this->views->findEvent($uuid, $this->currentUser()),
        'posts' => $this->views->findPost($uuid, $this->currentUser()),
      };
      return $item ? $answer($item) : NULL;
    };
  }

  private function aboutGroup(string $uuid, callable $answer): \Closure {
    return function () use ($uuid, $answer): ?array {
      $group = Uuid::isValid($uuid) ? $this->views->findGroup($uuid, $this->currentUser()) : NULL;
      return $group ? $answer($group) : NULL;
    };
  }

  /**
   * Makes a change to an event, if any, and answers with the event.
   */
  private function aboutEvent(string $uuid, callable $change): \Closure {
    return function () use ($uuid, $change): ?array {
      $event = Uuid::isValid($uuid) ? $this->views->findEvent($uuid, $this->currentUser()) : NULL;
      if (!$event) {
        return NULL;
      }
      $change($event);
      return $this->views->event($event, $this->currentUser());
    };
  }

}
