<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\EventSubscriber;

use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Drupal\localnodes_platform\Account\JoinRefused;
use Drupal\localnodes_platform\Account\SiteJoin;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Answers a refused account in words, where no form could catch it.
 */
final class JoinRefusedSubscriber implements EventSubscriberInterface {

  public function __construct(private readonly MessengerInterface $messenger) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // Before core logs the exception as an error and shows its error page.
    return [KernelEvents::EXCEPTION => ['onException', 100]];
  }

  /**
   * Sends the visitor to the front page with the reason, or answers JSON.
   */
  public function onException(ExceptionEvent $event): void {
    if (JoinRefused::in($event->getThrowable()) === NULL) {
      return;
    }
    if ($event->getRequest()->getRequestFormat() === 'json' || $event->getRequest()->getContentTypeFormat() === 'json') {
      $event->setResponse(new JsonResponse(['error' => (string) SiteJoin::refusal()], 403));
    }
    else {
      $this->messenger->addError(SiteJoin::refusal());
      $event->setResponse(new RedirectResponse(Url::fromRoute('<front>')->toString(), 303));
    }
    $event->allowCustomResponseCode();
  }

}
