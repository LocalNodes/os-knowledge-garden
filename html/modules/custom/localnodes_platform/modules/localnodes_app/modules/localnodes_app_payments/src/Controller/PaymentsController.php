<?php

declare(strict_types=1);

namespace Drupal\localnodes_app_payments\Controller;

use Drupal\Component\Uuid\Uuid;
use Drupal\Core\Controller\ControllerBase;
use Drupal\localnodes_app\AppViews;
use Drupal\localnodes_app\Controller\AnswersApps;
use Drupal\localnodes_app_payments\Payments;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Shows the apps a group fund's payments. Nothing here approves or sends one.
 */
final class PaymentsController extends ControllerBase {

  use AnswersApps;

  public function __construct(
    private readonly AppViews $views,
    private readonly Payments $payments,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self {
    return new self($container->get('localnodes_app.views'), $container->get('localnodes_app_payments.payments'));
  }

  /**
   * The payments in the person's groups that wait for them.
   */
  public function waitingPayments(): JsonResponse {
    return $this->signedIn(fn (): array => $this->payments->waitingFor($this->views->groupsOf($this->currentUser()), $this->currentUser()));
  }

  public function groupPayments(string $uuid, Request $request): JsonResponse {
    return $this->signedIn(function () use ($uuid, $request): ?array {
      $group = Uuid::isValid($uuid) ? $this->views->findGroup($uuid, $this->currentUser()) : NULL;
      return $group ? $this->payments->ofGroup($group, $this->currentUser(), $this->given($request, 'after')) : NULL;
    });
  }

  public function payment(string $uuid): JsonResponse {
    return $this->signedIn(function () use ($uuid): ?array {
      $found = Uuid::isValid($uuid) ? $this->payments->find($uuid, $this->currentUser()) : NULL;
      if (!$found) {
        return NULL;
      }
      [$groups, $payment] = $found;
      foreach ($groups as $group) {
        $shown = $this->views->mayView($group, $this->currentUser()) ? $this->payments->payment($group, $payment, $this->currentUser()) : NULL;
        if ($shown) {
          return $shown;
        }
      }
      return NULL;
    });
  }

}
