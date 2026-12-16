<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Unit;

use Drupal\localnodes_platform\EventSubscriber\NewsletterStopSessionSubscriber;
use Drupal\localnodes_platform\Newsletter\NewsletterMailer;
use Drupal\Tests\UnitTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * The stop route drops the tempstore owner key only for a cookie-less visit.
 *
 * NewsletterStopLinkTest and NewsletterSendTest prove the cookie-less case
 * on a real request. This class covers the branches those leave out: a
 * visitor who came with a session cookie keeps the key (and so the session),
 * another route and a sub-request are left alone.
 *
 * @group localnodes_platform
 * @coversDefaultClass \Drupal\localnodes_platform\EventSubscriber\NewsletterStopSessionSubscriber
 */
final class NewsletterStopSessionSubscriberTest extends UnitTestCase {

  /**
   * The key core's private tempstore keeps an anonymous owner in.
   */
  private const OWNER_KEY = 'core.tempstore.private.owner';

  /**
   * A cookie-less request to the stop route loses the owner key.
   */
  public function testCookielessStopRequestDropsTheOwnerKey(): void {
    $request = $this->request(NewsletterMailer::STOP_ROUTE, FALSE);
    $this->respond($request);
    $this->assertFalse($request->getSession()->has(self::OWNER_KEY));
    $this->assertTrue($request->getSession()->has('other'), 'Nothing else is taken out.');
  }

  /**
   * A visitor who came with a session cookie keeps the key and the session.
   */
  public function testRequestWithASessionCookieKeepsTheOwnerKey(): void {
    $request = $this->request(NewsletterMailer::STOP_ROUTE, TRUE);
    $this->respond($request);
    $this->assertTrue($request->getSession()->has(self::OWNER_KEY));
  }

  /**
   * Any other route keeps the key, cookie or not.
   */
  public function testOtherRouteKeepsTheOwnerKey(): void {
    $request = $this->request('localnodes_platform.guide', FALSE);
    $this->respond($request);
    $this->assertTrue($request->getSession()->has(self::OWNER_KEY));
  }

  /**
   * A sub-request to the stop route is left alone.
   */
  public function testSubRequestKeepsTheOwnerKey(): void {
    $request = $this->request(NewsletterMailer::STOP_ROUTE, FALSE);
    $this->respond($request, HttpKernelInterface::SUB_REQUEST);
    $this->assertTrue($request->getSession()->has(self::OWNER_KEY));
  }

  /**
   * A request on the given route whose session holds the owner key.
   */
  private function request(string $route, bool $with_cookie): Request {
    $session = new Session(new MockArraySessionStorage());
    $session->set(self::OWNER_KEY, 'owner-key');
    $session->set('other', 'kept');
    $request = Request::create('/newsletters/stop/2/abc', 'POST');
    $request->setSession($session);
    $request->attributes->set('_route', $route);
    if ($with_cookie) {
      $request->cookies->set($session->getName(), 'existing-session-id');
    }
    return $request;
  }

  /**
   * Runs the subscriber on a response to the request.
   */
  private function respond(Request $request, int $type = HttpKernelInterface::MAIN_REQUEST): void {
    $event = new ResponseEvent($this->createMock(HttpKernelInterface::class), $request, $type, new Response());
    (new NewsletterStopSessionSubscriber())->onResponse($event);
  }

}
