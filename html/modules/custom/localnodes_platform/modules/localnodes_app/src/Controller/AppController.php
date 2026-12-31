<?php

declare(strict_types=1);

namespace Drupal\localnodes_app\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Event\EventSignup;
use Drupal\localnodes_app\Event\SignupConflict;
use Drupal\social_event\Entity\Node\EventInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Answers the website and the phone app.
 *
 * 401 signed out, 404 not there or not theirs to know about, 409 the event
 * changed. frontend/shared/src/errors.ts turns these into words for people.
 */
final class AppController extends ControllerBase {

  public function __construct(
    private readonly AppViews $views,
    private readonly EventSignup $signup,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_app.views'), $container->get('localnodes_app.event_signup'));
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

  private function signedIn(callable $answer): JsonResponse {
    if ($this->currentUser()->isAnonymous()) {
      return $this->json(['error' => 'signed-out'], 401);
    }
    try {
      $data = $answer();
    }
    catch (SignupConflict) {
      return $this->json(['error' => 'conflict'], 409);
    }
    return $data === NULL ? $this->json(['error' => 'not-found'], 404) : $this->json($data);
  }

  private function json(array $data, int $status = 200): JsonResponse {
    return new JsonResponse($data, $status, ['Cache-Control' => 'private, no-store']);
  }

}
