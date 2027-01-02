<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_hub\Kernel;

use Drupal\Core\Config\FileStorage;
use Drupal\KernelTests\KernelTestBase;
use Drupal\localnodes_hub\HubClient;
use Drupal\localnodes_hub\HubReader;
use Drupal\localnodes_hub\HubSearch;
use Drupal\search_api\Entity\Index;
use Drupal\search_api\Entity\Server;
use Symfony\Component\HttpFoundation\Request;

/**
 * The hub holds exactly what communities list, and names each in its answers.
 *
 * @group localnodes_platform
 */
final class HubTest extends KernelTestBase {

  // phpcs:ignore DrupalPractice.Objects.StrictSchemaDisabled.StrictConfigSchema
  protected $strictConfigSchema = FALSE;

  protected static $modules = ['system', 'user', 'search_api', 'search_api_db', 'localnodes_hub'];

  /**
   * What other sites answer, by address. Anything else is no answer.
   */
  private array $web = [];

  /**
   * The addresses that were asked.
   */
  private array $asked = [];

  protected function setUp(): void {
    // The importer is only needed for its fetcher, which is replaced here.
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('localnodes_hub_page');
    $this->installEntitySchema('search_api_task');
    $this->installSchema('search_api', ['search_api_item']);
    $this->installConfig(['system', 'search_api']);
    $source = new FileStorage($this->container->get('extension.list.module')->getPath('localnodes_hub') . '/config/install');
    $this->config('localnodes_hub.settings')->setData($source->read('localnodes_hub.settings'))->save();
    Server::create(['id' => 'social_solr', 'name' => 'Database', 'backend' => 'search_api_db', 'backend_config' => ['database' => 'default:default', 'min_chars' => 3]])->save();
    Index::create($source->read('search_api.index.localnodes_hub_pages'))->save();
  }

  /**
   * {@inheritdoc}
   */
  public function register(\Drupal\Core\DependencyInjection\ContainerBuilder $container): void {
    parent::register($container);
    $container->register('localnodes_import.safe_fetcher', \stdClass::class);
    $web = &$this->web;
    $asked = &$this->asked;
    $container->removeDefinition('localnodes_hub.client');
    $container->register('localnodes_hub.client', HubClient::class)->setSynthetic(TRUE)->setPublic(TRUE);
    $container->set('localnodes_hub.client', new class($web, $asked) extends HubClient {

      // phpcs:ignore
      public function __construct(private array &$web, private array &$asked) {}

      public function get(string $url): array|false|null {
        $this->asked[] = $url;
        return $this->web[$url] ?? NULL;
      }

    });
  }

  /**
   * Two communities are read, and a search names each page's own.
   */
  public function testReadAndSearch(): void {
    $this->communities(['river.example.net' => 'Riverside', 'row.example.net' => 'Lantern Row']);
    $this->shares('river.example.net', [1 => ['Tool library', "We began in May.\nThe tool library lends drills for a week at a time."]]);
    $this->shares('row.example.net', [2 => ['Kitchen', 'Lock the kitchen at ten.'], 3 => ['Repairs', 'Ask before you borrow a drill.']]);
    $this->cron();

    $found = $this->search('How do other places run a tool library?');
    $this->assertSame(['Riverside'], array_column($found, 'community'));
    $this->assertSame('https://river.example.net/node/1', $found[0]['url']);
    $this->assertSame('The tool library lends drills for a week at a time.', $found[0]['passage']);
    $this->assertSame(['Lantern Row'], array_column($this->search('kitchen'), 'community'));
    $this->assertSame([], $this->search('how do we do it'), 'Words every page has find nothing.');
  }

  /**
   * What is taken back is gone at the next reading.
   */
  public function testTakenBack(): void {
    $this->communities(['river.example.net' => 'Riverside']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.'], 2 => ['Garden', 'Beds.']]);
    $this->cron();
    $this->assertSame(2, $this->held());

    $this->shares('river.example.net', [2 => ['Garden', 'Beds.']]);
    $this->cron();
    $this->assertSame(2, $this->held(), 'Not asked again within the hour.');
    $this->hourLater();
    $this->cron();
    $this->assertSame(1, $this->held());
    $this->assertSame([], $this->search('drills'));

    // Not listed any more: the community's own site says not found.
    $this->web['https://river.example.net/api/shared/v1/pages'] = FALSE;
    $this->hourLater();
    $this->cron();
    $this->assertSame(0, $this->held());
  }

  /**
   * A community taken out of the list of communities is forgotten at once.
   */
  public function testCommunityRemoved(): void {
    $this->communities(['river.example.net' => 'Riverside']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.']]);
    $this->cron();
    $this->communities(['row.example.net' => 'Lantern Row']);
    $this->cron();
    $this->assertSame(0, $this->held());
  }

  /**
   * A site that doesn't answer keeps its pages for a while, then loses them.
   */
  public function testNoAnswer(): void {
    $this->communities(['river.example.net' => 'Riverside']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.']]);
    $this->cron();
    $this->web['https://river.example.net/api/shared/v1/pages'] = NULL;
    $this->hourLater();
    $this->cron();
    $this->assertSame(1, $this->held());
    $this->hourLater(80);
    $this->cron();
    $this->assertSame(0, $this->held());

    // No list of communities is not an empty one.
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.']]);
    $this->hourLater();
    $this->cron();
    $this->assertSame(1, $this->held());
    $this->web['https://localnodes.xyz/communities.json'] = NULL;
    $this->cron();
    $this->assertSame(1, $this->held());
  }

  /**
   * Half a list deletes nothing, and a changed page is read again.
   */
  public function testBatchesAndChanges(): void {
    $this->communities(['river.example.net' => 'Riverside']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.'], 2 => ['Garden', 'Beds.']]);
    $base = 'https://river.example.net/api/shared/v1/pages';
    [$one, $two] = $this->web[$base]['pages'];
    $this->web[$base] = ['pages' => [$one], 'next' => 1];
    $this->web["$base?after=1"] = ['pages' => [$two], 'next' => NULL];
    $this->cron();
    $this->assertSame(2, $this->held());

    $this->web["$base?after=1"] = NULL;
    $this->hourLater();
    $this->cron();
    $this->assertSame(2, $this->held());

    $two['version'] = '2-changed';
    $this->web["$base?after=1"] = ['pages' => [$two], 'next' => NULL];
    $this->web[$base . '/' . $two['id']] = ['text' => 'Raised beds by the fence.'] + $two;
    $this->hourLater();
    $this->asked = [];
    $this->cron();
    $this->assertSame([$base . '/' . $two['id']], array_values(array_filter($this->asked, static fn (string $url): bool => str_contains($url, '/pages/'))), 'Only the changed page.');
    $this->assertSame('Raised beds by the fence.', $this->search('garden')[0]['passage']);
  }

  /**
   * A site cannot list pages that are somewhere else.
   */
  public function testAnotherSitesPageIsRefused(): void {
    $this->communities(['river.example.net' => 'Riverside', 'not a host' => 'Nobody', 'river.example.net/x' => 'Nobody']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.']]);
    $this->web['https://river.example.net/api/shared/v1/pages']['pages'][0]['url'] = 'https://bad.example.com/node/1';
    $this->cron();
    $this->assertSame(0, $this->held());
    $this->assertCount(2, $this->asked);
  }

  /**
   * The address other sites ask.
   */
  public function testEndpoint(): void {
    $this->communities(['river.example.net' => 'Riverside']);
    $this->shares('river.example.net', [1 => ['Tool library', 'Drills.']]);
    $this->cron();
    $ask = function (string $body): array {
      $response = $this->container->get('http_kernel')->handle(Request::create('/api/hub/v1/search', 'POST', server: ['CONTENT_TYPE' => 'application/json'], content: $body));
      $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
      return [$response->getStatusCode(), json_decode((string) $response->getContent(), TRUE)];
    };
    [$status, $data] = $ask('{"q":"tool library"}');
    $this->assertSame(200, $status);
    $this->assertSame(['community', 'site', 'title', 'url', 'passage', 'source'], array_keys($data['results'][0]));
    foreach (['', '{"q":"a"}', '{"q":["x"]}', '{"q":"' . str_repeat('x', 301) . '"}'] as $bad) {
      $this->assertSame(400, $ask($bad)[0]);
    }
  }

  /**
   * A passage is never longer than it says.
   */
  public function testPassage(): void {
    $this->assertSame(HubSearch::PASSAGE, mb_strlen(HubSearch::passage(str_repeat('é word ', 400), ['word'])));
    $this->assertSame('', HubSearch::passage('', ['word']));
  }

  private function communities(array $names): void {
    $list = [];
    foreach ($names as $site => $name) {
      $list[] = ['site' => $site, 'name' => $name, 'about' => ''];
    }
    $this->web['https://localnodes.xyz/communities.json'] = ['communities' => $list];
  }

  private function shares(string $site, array $pages): void {
    $list = [];
    foreach ($pages as $n => [$title, $text]) {
      $id = sprintf('00000000-0000-4000-8000-%012d', $n);
      $list[] = $page = ['id' => $id, 'kind' => 'topic', 'title' => $title, 'url' => "https://$site/node/$n", 'version' => "$n-1", 'changed' => '2027-01-02T00:00:00Z'];
      $this->web["https://$site/api/shared/v1/pages/$id"] = $page + ['text' => $text];
    }
    $this->web["https://$site/api/shared/v1/pages"] = ['name' => 'x', 'pages' => $list, 'next' => NULL];
  }

  /**
   * One cron run: the lists, the pages, the index.
   */
  private function cron(): void {
    $reader = $this->container->get('localnodes_hub.reader');
    $reader->read();
    $queue = $this->container->get('queue')->get(HubReader::QUEUE);
    $worker = $this->container->get('plugin.manager.queue_worker')->createInstance(HubReader::QUEUE);
    while ($item = $queue->claimItem()) {
      $worker->processItem($item->data);
      $queue->deleteItem($item);
    }
    Index::load('localnodes_hub_pages')->indexItems();
  }

  /**
   * Makes every reading look that much older.
   */
  private function hourLater(int $hours = 1): void {
    $read = $this->container->get('state')->get('localnodes_hub.read');
    foreach ($read as &$times) {
      $times['asked'] -= $hours * 3600;
      $times['answered'] -= $hours * 3600;
    }
    $this->container->get('state')->set('localnodes_hub.read', $read);
  }

  private function search(string $words): array {
    return $this->container->get('localnodes_hub.search')->search($words);
  }

  private function held(): int {
    return (int) $this->container->get('entity_type.manager')->getStorage('localnodes_hub_page')->getQuery()->accessCheck(FALSE)->count()->execute();
  }

}
