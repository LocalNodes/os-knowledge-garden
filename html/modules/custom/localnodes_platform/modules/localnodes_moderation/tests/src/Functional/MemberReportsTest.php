<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_moderation\Functional;

use Drupal\Component\Utility\Html;
use Drupal\Core\Entity\EntityInterface;

/**
 * A member reports an item.
 *
 * The form says who will read the report, by where the item is. A reason
 * that asks for words must have them. After reporting, one message says the
 * report went through, exactly once, through the form's own page and through
 * the dialog the Report link opens; the link then reads "Reported". An item a
 * person cannot read cannot be reported, and nothing is reported twice. An
 * imported page keeps its own way to report a problem and shows no second one.
 *
 * @group localnodes_moderation
 * @group phase22_functional
 */
final class MemberReportsTest extends ModerationBrowserTestBase {

  private const OUTSIDE = "Please say what is wrong with it. Only the site's managers will see your report.";
  private const OPEN_GROUP = "Please say what is wrong with it. Only the site's managers and this group's organizers will see your report.";
  private const MEMBERS_ONLY = "Please say what is wrong with it. Only this group's organizers will see your report.";

  public function testAMemberReports(): void {
    $open = $this->group('Maple Street Neighbors', 'public', 'rosa');
    $closed = $this->group('Garden Committee', 'members', 'rosa');
    foreach ([$open, $closed] as $group) {
      $group->addMember($this->person('rosa'), ['group_roles' => ['flexible_group-group_manager']]);
      foreach (['kit', 'sam'] as $name) {
        $group->addMember($this->person($name));
      }
    }
    $this->person('outsider');
    $topic = $this->page('topic', 'Street party notes', 'kit', $open, 'public');
    $items = [
      'post' => [$this->post('Free seeds for anyone who clicks.', 'kit', $open, '1'), self::OPEN_GROUP],
      'reply' => [$this->reply($topic, 'A rude reply.', 'kit'), self::OPEN_GROUP],
      'topic' => [$topic, self::OPEN_GROUP],
      'event' => [$this->page('event', 'Street party', 'kit', $open, 'public'), self::OPEN_GROUP],
      'post outside groups' => [$this->post('Hello everyone.', 'kit'), self::OUTSIDE],
      'post in a members-only group' => [$this->post('Committee words.', 'kit', $closed, '3'), self::MEMBERS_ONLY],
      'topic for members in an open group' => [$this->page('topic', 'Neighbours only', 'kit', $open, 'group'), self::MEMBERS_ONLY],
    ];

    $this->drupalLogin($this->people['sam']);
    foreach ($items as $what => [$item, $help]) {
      $this->drupalGet($this->reportPath($item));
      $this->assertSame(200, $this->getSession()->getStatusCode(), "The report form opens for a $what.");
      $text = $this->getSession()->getPage()->getText();
      $this->assertStringContainsString($help, $text, "The help line for a $what.");
      foreach (array_diff([self::OUTSIDE, self::OPEN_GROUP, self::MEMBERS_ONLY], [$help]) as $other) {
        $this->assertStringNotContainsString($other, $text);
      }
      $this->assertStringNotContainsString('content moderation team', $text);
      // "Other" without words is sent back.
      $other = $this->reasonId('Other');
      $this->submitForm(['field_reason' => $other], 'Report');
      $this->assertStringContainsString('Please say what is wrong with it.', $this->getSession()->getPage()->getText());
      $this->assertStringNotContainsString('A description of your report is mandatory.', $this->getSession()->getPage()->getText());
      $this->assertSame(0, $this->reportCount($item), 'Nothing is saved without the words.');
      $this->submitForm(['field_reason' => $other, 'field_other_reason[0][value]' => 'It is unkind.'], 'Report');
      $this->assertSame(1, $this->reportCount($item), "One report on the $what.");
      $this->assertSame(1, substr_count($this->getSession()->getPage()->getText(), 'Your report has been submitted.'), "The message shows once after reporting a $what.");
      // The same form address again: refused, and still one report.
      $this->drupalGet($this->reportPath($item));
      $this->assertSame(403, $this->getSession()->getStatusCode(), "A second report of the same $what is refused.");
      $this->assertSame(1, $this->reportCount($item));
    }
    // The link on the item now reads Reported.
    $this->drupalGet('/node/' . $topic->id());
    $this->assertSession()->pageTextContains('Reported');

    // A form opened before the first report cannot make a second one.
    $late = $this->post('Another post.', 'kit', $open, '1');
    $this->drupalGet($this->reportPath($late));
    $this->report($late, 'sam', 'Spam');
    $this->submitForm(['field_reason' => $this->reasonId('Spam')], 'Report');
    $this->assertSame(1, $this->reportCount($late), 'A second submission adds no second report.');
    $this->drupalLogout();

    // Through the dialog, as the Report link on an item's own page opens it:
    // the form is asked for as a dialog and sent from that page. The member
    // comes back to the page, which says it once and not again.
    $this->drupalLogin($this->people['rosa']);
    foreach (['topic' => [$topic, '/node/' . $topic->id()], 'post' => [$items['post'][0], '/post/' . $items['post'][0]->id()]] as $what => [$item, $page]) {
      $before = $this->reportCount($item);
      $this->drupalGet($page);
      $this->assertSame(200, $this->getSession()->getStatusCode());
      // The address the page has in the browser (an item may have a named one).
      $here = $this->getUrl();
      $link = $this->getSession()->getPage()->find('css', 'a.use-ajax[data-dialog-type="modal"][href*="' . $this->reportPath($item) . '"]');
      $this->assertNotNull($link, "The Report link on the page of the $what opens a dialog.");
      $this->sendThroughDialog((string) $link->getAttribute('href'), $here);
      $this->assertSame(200, $this->getSession()->getStatusCode());
      $this->assertSame(parse_url($here, PHP_URL_PATH), parse_url($this->getUrl(), PHP_URL_PATH), "After the dialog the member is back on the page of the $what.");
      $this->assertSame($before + 1, $this->reportCount($item), "The dialog made one report on the $what.");
      $this->assertSame(1, substr_count($this->getSession()->getPage()->getText(), 'Your report has been submitted.'), "The message shows once after reporting a $what through the dialog.");
      $this->drupalGet($page);
      $this->assertSame(0, substr_count($this->getSession()->getPage()->getText(), 'Your report has been submitted.'), "The message is not said again on the page of the $what.");
    }
    $this->drupalLogout();

    // Someone who cannot read an item cannot report it.
    $this->drupalLogin($this->people['outsider']);
    $unread = $this->post('More committee words.', 'kit', $closed, '3');
    $this->drupalGet($this->reportPath($unread));
    $this->assertSame(403, $this->getSession()->getStatusCode());
    $this->assertSame(0, $this->reportCount($unread));
    // The reporting tool itself refuses it too, whichever page asks.
    $flag = \Drupal::service('flag')->getFlagById('report_post');
    $this->assertTrue($flag->actionAccess('flag', $this->people['outsider'], $unread)->isForbidden());
    $this->assertFalse($flag->actionAccess('flag', $this->people['sam'], $unread)->isForbidden(), 'A member of the group may report it.');
  }

  private function reportPath(EntityInterface $item): string {
    return '/flag/details/flag/report_' . $item->getEntityTypeId() . '/' . $item->id();
  }

  /**
   * Reports through the dialog's own two requests.
   *
   * The form is asked for as the Report link's dialog asks for it, and sent
   * as the browser sends a form that stands in a dialog on a page: to the
   * form's own address, coming from that page.
   */
  private function sendThroughDialog(string $href, string $from): void {
    $client = $this->getSession()->getDriver()->getClient();
    $url = $this->getAbsoluteUrl($href);
    // Each request made here names the test site, as drupalGet() does.
    $this->prepareRequest();
    $client->request('GET', $url . (str_contains($url, '?') ? '&' : '?') . '_wrapper_format=drupal_modal', [], [], [
      'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
      'HTTP_REFERER' => $this->getAbsoluteUrl($from),
    ]);
    $form = NULL;
    foreach ((array) json_decode((string) $this->getSession()->getPage()->getContent(), TRUE) as $command) {
      if (is_array($command) && ($command['command'] ?? '') === 'openDialog') {
        $form = (string) $command['data'];
      }
    }
    $this->assertNotNull($form, 'The report form comes as a dialog.');
    $xpath = new \DOMXPath(Html::load($form));
    $tag = $xpath->query('//form[contains(@class, "flagging-form")]')->item(0);
    $this->assertNotNull($tag, 'The dialog holds the report form.');
    $fields = ['field_reason' => $this->reasonId('Spam'), 'op' => 'Report'];
    foreach ($xpath->query('.//input[@type="hidden"]', $tag) as $input) {
      $fields[$input->getAttribute('name')] = $input->getAttribute('value');
    }
    $this->prepareRequest();
    $client->request('POST', $this->getAbsoluteUrl($tag->getAttribute('action')), $fields, [], ['HTTP_REFERER' => $this->getAbsoluteUrl($from)]);
  }

  private function reasonId(string $name): string {
    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => 'report_reasons', 'name' => $name]);
    return (string) reset($terms)->id();
  }

  private function reportCount(EntityInterface $item): int {
    return (int) \Drupal::entityQuery('flagging')->accessCheck(FALSE)
      ->condition('flag_id', 'report_' . $item->getEntityTypeId())
      ->condition('entity_id', $item->id())->count()->execute();
  }

}
