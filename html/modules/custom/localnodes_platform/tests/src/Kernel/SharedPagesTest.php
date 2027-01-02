<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_platform\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\filter\Entity\FilterFormat;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_platform\SharedLibrary;
use Drupal\localnodes_platform\SharedPages;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\Tests\social_ai_indexing\Kernel\GroupAccessKernelTestBase;
use Symfony\Component\HttpFoundation\Request;

/**
 * What a listed community shares with the hub, and what it never does.
 *
 * @group localnodes_platform
 */
final class SharedPagesTest extends GroupAccessKernelTestBase {

  protected static $modules = ['localnodes_platform'];

  protected function setUp(): void {
    parent::setUp();
    FilterFormat::create(['format' => 'rich', 'name' => 'Rich'])->save();
    $this->config('system.site')->set('name', 'Riverside')->set('slogan', 'Neighbors by the river')->save();
  }

  /**
   * A community that is not listed shares nothing, whatever is public.
   */
  public function testNotListedSharesNothing(): void {
    $this->choose('public', FALSE);
    $topic = $this->topic('Public page', 'public');
    $this->assertSame(404, $this->get('/api/shared/v1/pages')[0]);
    $this->assertSame(404, $this->get('/api/shared/v1/pages/' . $topic->uuid())[0]);
  }

  /**
   * A public community shares what a visitor can read, and only that.
   */
  public function testPublicCommunitySharesItsPublicPages(): void {
    $this->choose('public', TRUE);
    $open = $this->createFlexibleGroup('Open group', 'public');
    $shared = [
      $this->topic('On its own', 'public')->uuid(),
      $this->topic('In an open group', 'public', $open)->uuid(),
    ];
    $both = $this->topic('In an open and a closed group', 'public', $open);
    $this->createFlexibleGroup('House', 'members')->addRelationship($both, 'group_node:topic');
    $kept = [
      $both,
      $this->topic('For members', 'community'),
      $this->topic('For the group', 'group', $open),
      $this->topic('In a community group', 'public', $this->createFlexibleGroup('Community group', 'community')),
      $this->topic('In a closed group', 'public', $this->createFlexibleGroup('Closed group', 'members')),
      $this->topic('A draft', 'public', NULL, FALSE),
    ];

    [$status, $list] = $this->get('/api/shared/v1/pages');
    $this->assertSame(200, $status);
    $this->assertSame(['Riverside', 'Neighbors by the river', 'public', 'direct', NULL], [$list['name'], $list['about'], $list['visibility'], $list['join'], $list['next']]);
    $this->assertSame($shared, array_column($list['pages'], 'id'));
    $this->assertSame(['id', 'kind', 'title', 'url', 'version', 'changed'], array_keys($list['pages'][0]), 'No author, and no group.');
    foreach ($kept as $node) {
      $this->assertSame(404, $this->get('/api/shared/v1/pages/' . $node->uuid())[0], $node->label());
    }
    // The same to somebody who can read more.
    $this->setCurrentUser($this->siteOwner);
    $this->assertSame($shared, array_column($this->get('/api/shared/v1/pages')[1]['pages'], 'id'));
  }

  /**
   * A page that is closed, or whose group is, leaves the list at once.
   */
  public function testWhatIsClosedIsGone(): void {
    $this->choose('public', TRUE);
    $group = $this->createFlexibleGroup('Open group', 'public');
    $one = $this->topic('One', 'public', $group);
    $two = $this->topic('Two', 'public');
    $this->assertCount(2, $this->get('/api/shared/v1/pages')[1]['pages']);
    $group->set('field_flexible_group_visibility', 'members')->save();
    $this->assertSame([$two->uuid()], array_column($this->get('/api/shared/v1/pages')[1]['pages'], 'id'));
    $two->set('field_content_visibility', 'community')->save();
    $this->assertSame([], $this->get('/api/shared/v1/pages')[1]['pages']);
    $this->assertSame(404, $this->get('/api/shared/v1/pages/' . $one->uuid())[0]);
  }

  /**
   * The text comes without markup and without the people it mentions.
   */
  public function testTextNamesNoMember(): void {
    $this->choose('public', TRUE);
    $topic = $this->topic('Bread', 'public', NULL, TRUE, '<h2>How</h2><p>Ask [~12] about the <em>oven</em> &amp; flour.</p><p>Then bake.</p>');
    [, $page] = $this->get('/api/shared/v1/pages/' . $topic->uuid());
    $this->assertStringNotContainsString('~12', $page['text']);
    $this->assertStringContainsString('oven', $page['text']);
    $this->assertStringContainsString('& flour', $page['text']);
    $this->assertStringNotContainsString($this->siteOwner->getAccountName(), json_encode($page));
  }

  /**
   * A long list comes in batches that leave nothing out.
   */
  public function testBatches(): void {
    $this->choose('public', TRUE);
    for ($i = 0; $i <= SharedPages::BATCH; $i++) {
      $ids[] = $this->topic("Page $i", 'public')->uuid();
    }
    $first = $this->get('/api/shared/v1/pages')[1];
    $this->assertCount(SharedPages::BATCH, $first['pages']);
    $second = $this->get('/api/shared/v1/pages?after=' . $first['next'])[1];
    $this->assertNull($second['next']);
    $this->assertSame($ids, array_merge(array_column($first['pages'], 'id'), array_column($second['pages'], 'id')));
  }

  /**
   * A members' community shares only the copies in its library.
   */
  public function testMembersCommunitySharesOnlyItsLibrary(): void {
    $library = $this->library();
    $this->choose('community', TRUE);
    $this->assertSame([], $this->get('/api/shared/v1/pages')[1]['pages']);
    $manager = $this->createPersona('manager');
    $library->ensure($manager);
    $library->ensure($this->siteOwner);
    $group = $library->group();
    $this->assertSame('public', $group->get('field_flexible_group_visibility')->value);
    $this->assertSame((int) $manager->id(), (int) $group->getOwnerId(), 'A second time makes nothing.');
    $this->topic('Public, outside the library', 'public');

    $house = $this->createFlexibleGroup('House', 'members');
    $page = $this->topic('How we run the kitchen', 'group', $house, TRUE, '<p>Ask [~7] for the key.</p>');
    $copy = $library->share($page, $manager);

    $this->assertSame([$copy->uuid()], array_column($this->get('/api/shared/v1/pages')[1]['pages'], 'id'));
    $this->assertStringNotContainsString('~7', $copy->get('body')->value);
    $this->assertSame('public', $copy->get('field_content_visibility')->value);
    $page = Node::load($page->id());
    $this->assertSame('group', $page->get('field_content_visibility')->value, 'The page itself stays closed.');
    $this->assertFalse($page->access('view', $this->anonymous()));
    $this->assertSame(404, $this->get('/api/shared/v1/pages/' . $page->uuid())[0]);

    // Sharing it again changes the same copy.
    $page->setTitle('How we run the big kitchen')->save();
    $this->assertSame($copy->id(), $library->share($page, $manager)->id());
    $this->assertSame(['How we run the big kitchen'], array_column($this->get('/api/shared/v1/pages')[1]['pages'], 'title'));
    Node::load($copy->id())->delete();
    $this->assertSame([], $this->get('/api/shared/v1/pages')[1]['pages']);
    $this->assertNull($library->copyOf($page));
  }

  /**
   * Who may share: someone who may change the page and add to the library.
   */
  public function testWhoMayShare(): void {
    $library = $this->library();
    $this->choose('community', TRUE);
    $manager = $this->createPersona('manager');
    $author = $this->createPersona('author');
    user_role_grant_permissions('verified', ['edit own topic content']);
    $library->ensure($manager);
    $page = $this->topic('Mine', 'community', NULL, TRUE, '<p>Words.</p>', $author);
    $may = fn (AccountInterface $account): bool => $library->access(Node::load($page->id()), $account)->isAllowed();
    $this->assertFalse($may($author), 'Not in the library group yet.');
    $this->assertFalse($may($manager), 'May not change the page.');
    $this->assertFalse($may($this->anonymous()));
    $this->addMember($library->group(), $author);
    $this->container->get('entity_type.manager')->getAccessControlHandler('node')->resetCache();
    $this->assertTrue($may($author));
    $copy = $library->share($page, $author);
    $this->assertFalse($library->access($copy, $author)->isAllowed(), 'A copy is not copied.');
    $this->choose('community', FALSE);
    $this->assertFalse($may($author), 'Not listed.');
    $this->choose('public', TRUE);
    $this->assertFalse($may($author), 'A public community needs no copies.');
  }

  private function library(): SharedLibrary {
    return $this->container->get('localnodes_platform.shared_library');
  }

  private function choose(string $visibility, bool $listed): void {
    $this->container->get('localnodes_platform.site_sharing')->save(['visibility' => $visibility, 'join' => 'direct', 'listed' => $listed]);
  }

  private function topic(string $title, string $visibility, ?GroupInterface $group = NULL, bool $published = TRUE, string $body = '<p>Words.</p>', ?AccountInterface $author = NULL): NodeInterface {
    $node = Node::create([
      'type' => 'topic',
      'title' => $title,
      'uid' => ($author ?? $this->siteOwner)->id(),
      'status' => (int) $published,
      'body' => ['value' => $body, 'format' => 'rich'],
      'field_content_visibility' => $visibility,
    ]);
    $node->save();
    $group?->addRelationship($node, 'group_node:topic');
    return $node;
  }

  /**
   * @return array{int, array}
   *   The status and the data.
   */
  private function get(string $path): array {
    $this->container->get('entity_type.manager')->getAccessControlHandler('node')->resetCache();
    $this->container->get('entity_type.manager')->getAccessControlHandler('group')->resetCache();
    $response = $this->container->get('http_kernel')->handle(Request::create($path));
    return [$response->getStatusCode(), json_decode((string) $response->getContent(), TRUE)];
  }

}
