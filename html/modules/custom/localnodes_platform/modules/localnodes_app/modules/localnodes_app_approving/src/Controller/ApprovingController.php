<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_approving\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Controller\AnswersApps;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app_approving\Approval;
use Drupal\localnodes_app_payments\Payments;
use Drupal\localnodes_app_voting\Refused;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Approving a payment from the phone app: get it, send it back signed.
 *
 * A refusal is {"error": "refused", "reason": …}; see the README.
 */
final class ApprovingController extends ControllerBase {

  use AnswersApps;

  public function __construct(
    private readonly AppViews $views,
    private readonly Payments $payments,
    private readonly Approval $approval,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('localnodes_app.views'),
      $container->get('localnodes_app_payments.payments'),
      Approval::create($container),
    );
  }

  public function approval(string $uuid): JsonResponse {
    return $this->orRefused(function () use ($uuid): ?array {
      $found = $this->findPayment($uuid);
      return $found ? $this->approval->give(...$found) : NULL;
    });
  }

  public function approve(string $uuid, Request $request): JsonResponse {
    return $this->orRefused(function () use ($uuid, $request): ?array {
      $found = $this->findPayment($uuid);
      if (!$found) {
        return NULL;
      }
      $sent = json_decode((string) $request->getContent(), TRUE);
      $signature = is_array($sent) ? $sent['signature'] ?? NULL : NULL;
      if (!is_string($signature)) {
        throw new InvalidInput('signature', 'This has to be text.');
      }
      $group = $this->approval->take($found[0], $found[1], $signature);
      if (!$group) {
        return NULL;
      }
      $payment = $this->entityTypeManager()->getStorage('safe_transaction')->load($found[1]->id());
      $shown = $this->payments->payment($group, $payment, $this->currentUser());
      return ['approvals' => $shown['approvals'], 'needed' => $shown['needed'], 'payment' => $shown];
    });
  }

  private function orRefused(callable $answer): JsonResponse {
    try {
      return $this->signedIn($answer);
    }
    catch (Refused $refused) {
      return $this->json(['error' => 'refused', 'reason' => $refused->reason] + ($refused->reason === 'public-notice' ? ['group' => $refused->group] : []), $refused->status);
    }
  }

  /**
   * A payment and those of its groups that the person may see.
   *
   * @return array{0: \Drupal\group\Entity\GroupInterface[], 1: \Drupal\safe_smart_accounts\Entity\SafeTransactionInterface}|null
   *   NULL when there is no such payment.
   */
  private function findPayment(string $uuid): ?array {
    $found = Uuid::isValid($uuid) ? $this->payments->find($uuid, $this->currentUser()) : NULL;
    return $found ? [array_filter($found[0], fn (GroupInterface $group): bool => $this->views->mayView($group, $this->currentUser())), $found[1]] : NULL;
  }

}
