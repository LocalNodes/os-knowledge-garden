<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_consensus\Functional;

use Drupal\group\Entity\GroupInterface;
use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\localnodes_consensus\Traits\ConsensusPersonasTrait;

/**
 * An organizer always has a way from the Decisions page to its list of people.
 *
 * Whoever may manage the list of the people who decide finds a link to it
 * on the Decisions page in every state: while nobody is on it (the panel's
 * own "Add the people who decide." link, and no second one), once someone
 * is on it before the first decision, once the organizer is on it too, and
 * once decisions exist. A member, on the list or not, gets no such link.
 *
 * @group localnodes_consensus
 * @group phase22_functional
 */
final class PeopleWhoDecideLinkTest extends BrowserTestBase {

  use ConsensusPersonasTrait;

  /**
   * {@inheritdoc}
   */
  protected $profile = 'social';

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'socialblue';

  /**
   * {@inheritdoc}
   */
  protected $strictConfigSchema = FALSE;

  /**
   * The link's words: the list page's own title.
   */
  private const LINK = 'The people who decide';

  /**
   * The panel's link while nobody is on the list.
   */
  private const EMPTY_LINK = 'Add the people who decide.';

  /**
   * The Group, open to join, with nobody on its list at first.
   */
  private GroupInterface $group;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    $this->setUpConsensusSite();
    $this->group = $this->makeGroup('Larch Group', $this->persona('l_owner'), 'public', ['public', 'community', 'group']);
    $this->people['L_manager'] = $this->persona('L_manager');
    $this->group->addMember($this->people['L_manager'], ['group_roles' => [$this->managerRole]]);
    foreach (['L_decider', 'L_member'] as $name) {
      $this->people[$name] = $this->persona($name);
      $this->group->addMember($this->people[$name]);
    }
    $this->assertSame([], $this->roster()->currentRoster($this->group));
  }

  /**
   * The links on the Decisions page that lead to the list page.
   *
   * @return list<string>
   *   Each such link's text, in page order.
   */
  private function listLinks(): array {
    $roster = '/group/' . $this->group->id() . '/decisions/roster';
    $texts = [];
    foreach ($this->getSession()->getPage()->findAll('css', '.decision-register a') as $link) {
      if (parse_url((string) $link->getAttribute('href'), PHP_URL_PATH) === $roster) {
        $texts[] = trim($link->getText());
      }
    }
    return $texts;
  }

  /**
   * Opens the Decisions page as a person; returns the list links it shows.
   *
   * @return list<string>
   *   As listLinks().
   */
  private function linksFor(string $who, string $state): array {
    return $this->asPersona($this->people[$who], function () use ($who, $state): array {
      $this->drupalGet('/group/' . $this->group->id() . '/decisions');
      $this->assertSession()->statusCodeEquals(200);
      $links = $this->listLinks();
      if ($links !== [] && end($links) === self::LINK) {
        // The link leads to the list page, which opens for this person.
        $this->clickLink(self::LINK);
        $this->assertSession()->statusCodeEquals(200);
        $this->assertSame('/group/' . $this->group->id() . '/decisions/roster', parse_url($this->getSession()->getCurrentUrl(), PHP_URL_PATH), "$who, $state");
      }
      return $links;
    });
  }

  /**
   * Every state of the list, for the organizer and for members.
   */
  public function testOrganizerAlwaysHasTheLink(): void {
    // Nobody on the list: the panel's link only, not a second one.
    $this->assertSame([self::EMPTY_LINK], $this->linksFor('L_manager', 'nobody on the list'));
    $this->assertSame([], $this->linksFor('L_member', 'nobody on the list'));

    // One person on the list, before the first decision.
    $this->roster()->approve($this->fresh($this->group), $this->people['L_decider'], $this->people['L_manager'], 'Chosen to decide');
    $this->assertSame([self::LINK], $this->linksFor('L_manager', 'one on the list'));
    $this->assertSame([], $this->linksFor('L_decider', 'one on the list'));
    $this->assertSame([], $this->linksFor('L_member', 'one on the list'));

    // The organizer on the list too.
    $this->roster()->approve($this->fresh($this->group), $this->people['L_manager'], $this->people['L_manager'], 'Chosen to decide');
    $this->assertSame([self::LINK], $this->linksFor('L_manager', 'organizer on the list'));
    $this->assertSame([], $this->linksFor('L_decider', 'organizer on the list'));

    // Decisions exist.
    $this->lifecycle()->open($this->fresh($this->group), $this->people['L_decider'], 'everyday', 'Paint the porch', ['visibility' => 'group']);
    $this->assertSame([self::LINK], $this->linksFor('L_manager', 'decisions exist'));
    $this->assertSame([], $this->linksFor('L_decider', 'decisions exist'));
    $this->assertSame([], $this->linksFor('L_member', 'decisions exist'));

    // Anyone who is not in the group never gets the link.
    $outsiders = [
      'site administrator, no membership' => $this->people['admin'],
      'user 1, no membership' => $this->people['root'],
      'member of another group' => $this->people['A_roster'],
      'signed-out visitor' => NULL,
    ];
    foreach ($outsiders as $label => $account) {
      $this->asPersona($account, function () use ($label): void {
        $this->drupalGet('/group/' . $this->group->id() . '/decisions');
        $this->assertSame([], $this->listLinks(), $label);
      });
    }

    // The list emptied again, on the organizer's warm page: the sentence and
    // its own link come back, and the new link goes, with no cache clear.
    foreach (['L_decider', 'L_manager'] as $name) {
      $this->roster()->remove($this->fresh($this->group), $this->people[$name], $this->people['L_manager'], 'Moved away');
    }
    $this->assertSame([], $this->roster()->currentRoster($this->fresh($this->group)));
    $this->assertSame([self::EMPTY_LINK], $this->linksFor('L_manager', 'list emptied again'));
  }

}
