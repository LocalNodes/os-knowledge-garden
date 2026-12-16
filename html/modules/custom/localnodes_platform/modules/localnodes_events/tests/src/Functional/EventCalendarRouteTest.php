<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_events\Functional;

use Drupal\group\Entity\Group;
use Drupal\node\Entity\Node;
use Drupal\node\NodeInterface;
use Drupal\search_api\Entity\Server;
use Drupal\Tests\BrowserTestBase;
use Drupal\user\UserInterface;

/**
 * An event's calendar file follows who may see the event.
 *
 * @group localnodes_events
 * @group phase22_functional
 */
final class EventCalendarRouteTest extends BrowserTestBase {

  protected $profile = 'social';

  protected $defaultTheme = 'socialblue';

  protected $strictConfigSchema = FALSE;

  private UserInterface $member;

  private UserInterface $outsider;

  private NodeInterface $openEvent;

  private NodeInterface $membersEvent;

  protected function setUp(): void {
    ob_start();
    try {
      parent::setUp();
    }
    finally {
      ob_end_clean();
    }
    $solr = Server::load('social_solr');
    if ($solr !== NULL) {
      $backend_config = $solr->getBackendConfig();
      $backend_config['connector_config']['host'] = 'solr.invalid';
      $solr->setBackendConfig($backend_config)->save();
    }
    $this->container->get('module_installer')->install(['localnodes_platform']);
    $this->rebuildAll();
    $this->container->get('module_handler')->loadAll();

    $maker = $this->createUser([], 'maker', FALSE, ['roles' => ['verified']]);
    $this->member = $this->createUser([], 'member', FALSE, ['roles' => ['verified']]);
    $this->outsider = $this->createUser([], 'outsider', FALSE, ['roles' => ['verified']]);

    $open = Group::create([
      'type' => 'flexible_group',
      'label' => 'Creek Walkers',
      'uid' => $maker->id(),
      'field_flexible_group_visibility' => 'public',
      'field_group_allowed_visibility' => ['public', 'community', 'group'],
      'field_group_allowed_join_method' => 'added',
    ]);
    $open->save();
    $open->addMember($maker);
    $this->openEvent = $this->event('Evening walk, by the creek', $maker, 'public');
    $open->addRelationship($this->openEvent, 'group_node:event');

    $members = Group::create([
      'type' => 'flexible_group',
      'label' => 'Evening Hosts',
      'uid' => $maker->id(),
      'field_flexible_group_visibility' => 'members',
      'field_group_allowed_visibility' => ['group'],
      'field_group_allowed_join_method' => 'added',
    ]);
    $members->save();
    $members->addMember($maker);
    $members->addMember($this->member);
    $this->membersEvent = $this->event('Hosts planning chat', $maker, 'group');
    $members->addRelationship($this->membersEvent, 'group_node:event');
  }

  public function testTheFileFollowsWhoMaySeeTheEvent(): void {
    $mo = "/event/{$this->membersEvent->id()}/calendar.ics";

    $this->drupalGet($mo);
    $status = $this->getSession()->getStatusCode();
    $this->assertTrue($status === 403 || str_contains($this->getUrl(), '/user/login'), "signed out: $status");

    $this->drupalLogin($this->outsider);
    $this->drupalGet($mo);
    $this->assertSession()->statusCodeEquals(403);
    $this->drupalLogout();

    $this->drupalLogin($this->member);
    $this->drupalGet($mo);
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->responseHeaderContains('Content-Type', 'text/calendar');
    $this->assertSession()->responseHeaderContains('Content-Disposition', 'attachment; filename="event.ics"');
    $this->assertStringContainsString('SUMMARY:Hosts planning chat', $this->getSession()->getPage()->getContent());
  }

  public function testTheEventPageLinksToTheEventsOwnFile(): void {
    $nid = (int) $this->openEvent->id();
    $this->drupalLogin($this->member);
    $this->drupalGet("/node/$nid");
    $this->assertSession()->statusCodeEquals(200);
    $html = $this->getSession()->getPage()->getContent();
    $this->assertStringNotContainsString('add-to-calendar/ics', $html);
    $this->assertSession()->linkByHrefExists("/event/$nid/calendar.ics");
    $this->assertSession()->linkExists('iCalendar');

    $this->drupalGet("/event/$nid/calendar.ics");
    $this->assertSession()->statusCodeEquals(200);
    $this->assertStringContainsString('SUMMARY:Evening walk\, by the creek', $this->getSession()->getPage()->getContent());
  }

  public function testTheOldFreeTextFileIsClosed(): void {
    foreach ([NULL, $this->member] as $who) {
      if ($who) {
        $this->drupalLogin($who);
      }
      $this->drupalGet('/add-to-calendar/ics', ['query' => ['title' => 'x', 'dates' => ['start' => '20270101T100000', 'end' => '20270101T110000']]]);
      $status = $this->getSession()->getStatusCode();
      // Signed out, a refusal sends the visitor to the log-in page.
      $refused = in_array($status, [403, 404], TRUE) || (!$who && str_contains($this->getUrl(), '/user/login'));
      $this->assertTrue($refused, 'The old route answers ' . $status . ' at ' . $this->getUrl());
      $this->assertStringNotContainsString('BEGIN:VCALENDAR', $this->getSession()->getPage()->getContent());
    }
  }

  private function event(string $title, UserInterface $maker, string $visibility): NodeInterface {
    $event = Node::create([
      'type' => 'event',
      'title' => $title,
      'uid' => $maker->id(),
      'status' => NodeInterface::PUBLISHED,
      'field_event_date' => '2027-03-11T01:00:00',
      'field_event_date_end' => '2027-03-11T03:00:00',
      'field_content_visibility' => $visibility,
      'field_event_location' => 'Willowbend footbridge',
      'body' => ['value' => '<p>Bring a torch.</p>', 'format' => 'basic_html'],
    ]);
    $event->save();
    return $event;
  }

}
