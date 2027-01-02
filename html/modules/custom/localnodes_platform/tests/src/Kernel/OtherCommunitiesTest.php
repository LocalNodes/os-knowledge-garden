<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Session\AnonymousUserSession;
use Drupal\localnodes_platform\Controller\OtherCommunitiesController;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request as HubRequest;
use GuzzleHttp\Psr7\Response;

/**
 * The search page's "Other communities" tab, and what it tells the hub.
 *
 * @group localnodes_platform
 */
final class OtherCommunitiesTest extends GroupAccessKernelTestBase {

  protected static $modules = ['localnodes_platform'];

  /**
   * What was sent to the hub.
   */
  private array $sent = [];

  /**
   * Members only, and only where there is a hub.
   */
  public function testWhoSeesTheTab(): void {
    $member = $this->createPersona('member');
    $this->assertFalse($this->controller()->access($member)->isAllowed(), 'No hub yet.');
    $this->config('localnodes_platform.settings')->set('hub_url', 'https://hub.example.net/')->save();
    $this->assertTrue($this->controller()->access($member)->isAllowed());
    $this->assertFalse($this->controller()->access(new AnonymousUserSession())->isAllowed());
  }

  /**
   * The hub gets the words and nothing about the member or the site.
   */
  public function testOnlyTheWordsAreSent(): void {
    $this->hubAnswers(new Response(200, [], json_encode(['results' => [
      ['community' => 'Riverside', 'site' => 'river.example.net', 'title' => 'Tool library', 'url' => 'https://river.example.net/node/1', 'passage' => 'Lends <b>drills</b>.', 'source' => NULL],
      ['community' => 'Us', 'site' => 'localhost', 'title' => 'Ours', 'url' => 'http://localhost/node/1', 'passage' => 'Own page.', 'source' => NULL],
      ['community' => 'Bad', 'title' => 'Script', 'url' => 'javascript:alert(1)', 'passage' => 'No.'],
      ['community' => 'Half'],
    ]])));
    $member = $this->createPersona('pat_member');
    $this->setCurrentUser($member);
    $build = $this->controller()->page('tool library');
    $this->assertSame('found', $build['#state']);
    $this->assertSame(['Riverside'], array_column($build['#results'], 'community'));
    $html = (string) $this->container->get('renderer')->renderInIsolation($build);
    $this->assertStringContainsString('From Riverside', strip_tags($html));
    $this->assertStringContainsString('&lt;b&gt;drills', $html);

    $request = $this->sent[0]['request'];
    $this->assertSame('https://hub.example.net/api/hub/v1/search', (string) $request->getUri());
    $this->assertSame('{"q":"tool library"}', (string) $request->getBody());
    $this->assertSame([], array_diff(array_map('strtolower', array_keys($request->getHeaders())), ['content-length', 'host', 'content-type', 'user-agent']));
  }

  /**
   * No answer, an empty one and no words each say so; no words ask nothing.
   */
  public function testWithoutResults(): void {
    $this->hubAnswers(
      new ConnectException('down', new HubRequest('POST', 'https://hub.example.net')),
      new Response(200, [], 'not json'),
      new Response(200, [], '{"results":[]}'),
    );
    $this->setCurrentUser($this->createPersona('member'));
    $state = fn (string $words): string => $this->controller()->page($words)['#state'];
    $this->assertSame(['unavailable', 'unavailable', 'nothing', 'empty', 'empty'], [$state('bread'), $state('bread'), $state('bread'), $state(''), $state('a')]);
    $this->assertCount(3, $this->sent);
  }

  private function controller(): OtherCommunitiesController {
    return OtherCommunitiesController::create($this->container);
  }

  private function hubAnswers(mixed ...$answers): void {
    $this->config('localnodes_platform.settings')->set('hub_url', 'https://hub.example.net/')->save();
    $stack = HandlerStack::create(new MockHandler($answers));
    $stack->push(Middleware::history($this->sent));
    $this->container->set('http_client', new Client(['handler' => $stack]));
  }

}
