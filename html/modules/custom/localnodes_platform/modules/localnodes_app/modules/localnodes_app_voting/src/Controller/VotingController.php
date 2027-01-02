<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_voting\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\group\Entity\GroupInterface;
use Drupal\group_treasury\Service\PublicNotice;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Controller\AnswersApps;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app_votes\Votes;
use Drupal\localnodes_app_voting\Ballot;
use Drupal\localnodes_app_voting\Refused;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Voting from the phone app: read the notice, get the vote, send it signed.
 *
 * A refusal is {"error": "refused", "reason": …}; see the README.
 */
final class VotingController extends ControllerBase {

  use AnswersApps;

  public function __construct(
    private readonly AppViews $views,
    private readonly Votes $votes,
    private readonly Ballot $ballot,
    private readonly PublicNotice $publicNotice,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('localnodes_app.views'),
      $container->get('localnodes_app_votes.votes'),
      Ballot::create($container),
      $container->get('group_treasury.public_notice'),
    );
  }

  public function notice(string $uuid): JsonResponse {
    return $this->orRefused(fn (): ?array => ($group = $this->findGroup($uuid)) ? $this->noticeFor($group) : NULL);
  }

  /**
   * The person ticked the notice they were shown.
   */
  public function readNotice(string $uuid, Request $request): JsonResponse {
    return $this->orRefused(function () use ($uuid, $request): ?array {
      $group = $this->findGroup($uuid);
      if (!$group) {
        return NULL;
      }
      $sent = json_decode((string) $request->getContent(), TRUE);
      $version = is_array($sent) ? $sent['version'] ?? NULL : NULL;
      if (!is_string($version)) {
        throw new InvalidInput('version', 'This has to be text.');
      }
      if (!$this->publicNotice->acknowledge($this->currentUser(), $group, $version)) {
        throw new Refused('notice-changed');
      }
      return $this->noticeFor($group);
    });
  }

  public function ballot(string $uuid, Request $request): JsonResponse {
    return $this->orRefused(function () use ($uuid, $request): ?array {
      $choice = $this->given($request, 'choice');
      if (!in_array($choice, Votes::CHOICES, TRUE)) {
        throw new InvalidInput('choice', 'Choose for, against or abstain.');
      }
      $found = $this->findVote($uuid);
      return $found ? $this->ballot->give($found[0], $found[1], $choice) : NULL;
    });
  }

  public function cast(string $uuid, Request $request): JsonResponse {
    return $this->orRefused(function () use ($uuid, $request): ?array {
      $found = $this->findVote($uuid);
      $taken = $found ? $this->ballot->take($found[0], $found[1], $request) : NULL;
      return $taken ? [
        'choice' => $taken['choice'],
        'vote' => $this->votes->vote($taken['group'], $found[1], $this->currentUser()),
      ] : NULL;
    });
  }

  private function orRefused(callable $answer): JsonResponse {
    try {
      return $this->signedIn($answer);
    }
    catch (Refused $refused) {
      return $this->json(['error' => 'refused', 'reason' => $refused->reason], $refused->status);
    }
  }

  private function noticeFor(GroupInterface $group): array {
    return [
      'needed' => !$this->publicNotice->isAcknowledged($this->currentUser(), $group),
      'version' => $this->publicNotice->currentHash(),
    ] + $this->publicNotice->texts();
  }

  private function findGroup(string $uuid): ?GroupInterface {
    return Uuid::isValid($uuid) ? $this->views->findGroup($uuid, $this->currentUser()) : NULL;
  }

  /**
   * A vote and those of its groups that the person may see.
   *
   * @return array{0: \Drupal\group\Entity\GroupInterface[], 1: \Drupal\safe_governance\Entity\GovernanceProposalInterface}|null
   *   NULL when there is no such vote.
   */
  private function findVote(string $uuid): ?array {
    $found = Uuid::isValid($uuid) ? $this->votes->find($uuid, $this->currentUser()) : NULL;
    return $found ? [array_filter($found[0], fn (GroupInterface $group): bool => $this->views->mayView($group, $this->currentUser())), $found[1]] : NULL;
  }

}
