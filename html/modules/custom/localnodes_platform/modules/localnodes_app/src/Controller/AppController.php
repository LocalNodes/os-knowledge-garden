<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Browse;
use Drupal\localnodes_app\Conflict;
use Drupal\localnodes_app\Create;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app\Membership;
use Drupal\social_event\Entity\Node\EventInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Answers the website and the phone app.
 *
 * 401 signed out, 404 not there or not theirs to know about, 409 the site
 * no longer allows it, 422 something sent can't be used.
 * frontend/shared/src/errors.ts turns these into words for people.
 */
final class AppController extends ControllerBase {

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
    return $this->withGroup($uuid, fn (GroupInterface $group): array => $this->views->group($group, $this->currentUser()));
  }

  public function groupEvents(string $uuid): JsonResponse {
    return $this->withGroup($uuid, fn (GroupInterface $group): array => $this->views->groupEvents($group, $this->currentUser()));
  }

  public function event(string $uuid): JsonResponse {
    return $this->withEvent($uuid, static function (): void {});
  }

  public function signUp(string $uuid): JsonResponse {
    return $this->withEvent($uuid, fn (EventInterface $event) => $this->signup->signUp($event, $this->currentUser()));
  }

  public function cancelSignUp(string $uuid): JsonResponse {
    return $this->withEvent($uuid, fn (EventInterface $event) => $this->signup->cancel($event, $this->currentUser()));
  }

  public function feed(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->browse->feed($this->currentUser(), $this->given($request, 'after')));
  }

  public function findGroups(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->browse->groups($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function findEvents(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->browse->findEvents($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function findTopics(Request $request): JsonResponse {
    return $this->signedIn(fn (): array => $this->browse->findTopics($this->currentUser(), $this->given($request, 'q'), $this->given($request, 'after')));
  }

  public function groupTopics(string $uuid, Request $request): JsonResponse {
    return $this->withGroup($uuid, fn (GroupInterface $group): array => $this->browse->findTopics($this->currentUser(), NULL, $this->given($request, 'after'), $group));
  }

  public function topic(string $uuid): JsonResponse {
    return $this->signedIn(function () use ($uuid): ?array {
      $topic = Uuid::isValid($uuid) ? $this->views->findTopic($uuid, $this->currentUser()) : NULL;
      return $topic ? $this->views->topic($topic, $this->currentUser()) : NULL;
    });
  }

  public function post(string $uuid): JsonResponse {
    return $this->signedIn(function () use ($uuid): ?array {
      $post = Uuid::isValid($uuid) ? $this->views->findPost($uuid, $this->currentUser()) : NULL;
      return $post ? $this->views->post($post, $this->currentUser()) : NULL;
    });
  }

  public function groupPosts(string $uuid, Request $request): JsonResponse {
    return $this->withGroup($uuid, fn (GroupInterface $group): array => $this->browse->groupPosts($this->currentUser(), $this->given($request, 'after'), $group));
  }

  public function comments(string $kind, string $uuid, Request $request): JsonResponse {
    return $this->withItem($kind, $uuid, fn (FieldableEntityInterface $item): array => $this->views->commentsOn($item, $this->currentUser(), $this->given($request, 'after')));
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

  /**
   * A word from the address, or NULL when it is missing or empty.
   */
  private function given(Request $request, string $name): ?string {
    $value = $request->query->all()[$name] ?? '';
    if (!is_string($value)) {
      throw new InvalidInput($name, 'This has to be text.');
    }
    return $value === '' ? NULL : $value;
  }

  /**
   * Answers about something that can have comments.
   */
  private function withItem(string $kind, string $uuid, callable $answer, int $status = 200): JsonResponse {
    return $this->signedIn(function () use ($kind, $uuid, $answer): ?array {
      $item = !Uuid::isValid($uuid) ? NULL : match ($kind) {
        'topics' => $this->views->findTopic($uuid, $this->currentUser()),
        'events' => $this->views->findEvent($uuid, $this->currentUser()),
        'posts' => $this->views->findPost($uuid, $this->currentUser()),
      };
      return $item ? $answer($item) : NULL;
    }, $status);
  }

  private function withGroup(string $uuid, callable $answer): JsonResponse {
    return $this->signedIn(function () use ($uuid, $answer): ?array {
      $group = Uuid::isValid($uuid) ? $this->views->findGroup($uuid, $this->currentUser()) : NULL;
      return $group ? $answer($group) : NULL;
    });
  }

  /**
   * Makes a change to an event, if any, and answers with the event.
   */
  private function withEvent(string $uuid, callable $change): JsonResponse {
    return $this->signedIn(function () use ($uuid, $change): ?array {
      $event = Uuid::isValid($uuid) ? $this->views->findEvent($uuid, $this->currentUser()) : NULL;
      if (!$event) {
        return NULL;
      }
      $change($event);
      return $this->views->event($event, $this->currentUser());
    });
  }

  private function signedIn(callable $answer, int $status = 200): JsonResponse {
    if ($this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'signed-out'], 401);
    }
    try {
      $data = $answer();
    }
    catch (Conflict) {
      return $this->json(['error' => 'conflict'], 409);
    }
    catch (InvalidInput $invalid) {
      return $this->json(['error' => 'invalid', 'field' => $invalid->field, 'message' => $invalid->getMessage()], 422);
    }
    return $data === NULL ? $this->json(['error' => 'not-found'], 404) : $this->json($data, $status);
  }

  private function json(array $data, int $status = 200): JsonResponse {
    return new JsonResponse($data, $status, ['Cache-Control' => 'private, no-store']);
  }

}
