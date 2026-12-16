<?php

declare(strict_types=1);

namespace Drupal\localnodes_platform\EventSubscriber;

use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * The newsletter stop link answers a cookie-less visitor with no cookie.
 *
 * A mail client's one-click POST (RFC 8058) carries no cookie, and the answer
 * should start no session. On this site every anonymous page view puts a
 * private tempstore owner key into the session while the page renders. The
 * writer, traced in the code (not measured by a run): the AI assistant block
 * placed on every page (block.block.socialblue_aideepchatchatbot, plugin
 * ai_deepchat_block) checks access and builds through the AI module's
 * AiAssistantApiRunner::setAssistant(). Its generateUniqueKey() keeps the
 * visitor's one ongoing chat thread, because group_assistant's chat memory
 * (private_tempstore) has a persistent thread, and stores it with
 * setCurrentThreadsKey(): a private tempstore set(), which writes the owner
 * key for an anonymous visitor. That one key is enough for the session to be
 * saved and a session cookie sent. On the stop route only, and only for a
 * request that came without a session cookie, the key is taken out again
 * before the session is saved; with nothing left in it, no session is
 * written and no cookie goes out. A visitor who came with a session keeps it.
 *
 * Since round 1124 that block is not placed on the stop pages at all (its
 * request_path visibility leaves out /newsletters/stop/*), so its visibility
 * check fails before its access check runs. This subscriber stays as the
 * guard for any other writer of the key.
 */
final class NewsletterStopSessionSubscriber implements EventSubscriberInterface {

  /**
   * The session key core's private tempstore keeps an anonymous owner in.
   */
  private const OWNER_KEY = 'core.tempstore.private.owner';

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After every response subscriber that could read or write the session.
    return [KernelEvents::RESPONSE => ['onResponse', -1000]];
  }

  /**
   * Drops the owner key for a cookie-less request to the stop route.
   */
  public function onResponse(ResponseEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }
    $request = $event->getRequest();
    if ($request->attributes->get('_route') !== NewsletterMailer::STOP_ROUTE || !$request->hasSession()) {
      return;
    }
    $session = $request->getSession();
    if ($request->cookies->has($session->getName())) {
      return;
    }
    $session->remove(self::OWNER_KEY);
  }

}
