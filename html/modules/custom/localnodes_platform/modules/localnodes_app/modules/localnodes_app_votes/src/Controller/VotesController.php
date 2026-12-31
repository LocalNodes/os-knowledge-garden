<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_votes\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Controller\AnswersApps;
use Drupal\localnodes_app_votes\Votes;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Shows the apps a group's votes. Nothing here casts or changes one.
 */
final class VotesController extends ControllerBase {

  use AnswersApps;

  public function __construct(
    private readonly AppViews $views,
    private readonly Votes $votes,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_app.views'), $container->get('localnodes_app_votes.votes'));
  }

  /**
   * The open votes in all of the person's groups.
   */
  public function openVotes(): JsonResponse {
    return $this->signedIn(fn (): array => $this->votes->open($this->views->groupsOf($this->currentUser()), $this->currentUser()));
  }

  public function groupVotes(string $uuid, Request $request): JsonResponse {
    return $this->signedIn(function () use ($uuid, $request): ?array {
      $group = Uuid::isValid($uuid) ? $this->views->findGroup($uuid, $this->currentUser()) : NULL;
      return $group ? $this->votes->ofGroup($group, $this->currentUser(), $this->given($request, 'after')) : NULL;
    });
  }

  public function vote(string $uuid): JsonResponse {
    return $this->signedIn(function () use ($uuid): ?array {
      $found = Uuid::isValid($uuid) ? $this->votes->find($uuid, $this->currentUser()) : NULL;
      if (!$found) {
        return NULL;
      }
      [$groups, $proposal] = $found;
      foreach ($groups as $group) {
        $vote = $this->views->mayView($group, $this->currentUser()) ? $this->votes->vote($group, $proposal, $this->currentUser()) : NULL;
        if ($vote) {
          return $vote;
        }
      }
      return NULL;
    });
  }

}
