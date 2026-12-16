<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Controller;

use Drupal\comment\CommentInterface;
use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\flag\FlaggingInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\localnodes_moderation\Report\ReportScope;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * A group's Reports page: the open reports on items in this group.
 *
 * For the group's organizers only. Each report shows the item, who reported
 * it, the reason, their words and when, with View, Remove (the item's own
 * delete form, back to this page) and Close report.
 */
final class GroupReportsController extends ControllerBase {

  /**
   * How the list is drawn on a phone.
   *
   * 'table': one table at every width, scrolling sideways inside its card on
   * a narrow screen (the theme's own components only). 'cards': the table
   * above phone width and one card for each report on a phone; this needs a
   * class that hides the cards above phone width, which the theme does not
   * have. Stays 'table' until the site's shared styles have such a class.
   */
  private const ON_A_PHONE = 'table';

  /** Only the group's organizers; account 1 is unchanged. */
  public static function access(GroupInterface $group, AccountInterface $account): AccessResultInterface {
    return AccessResult::allowedIf((int) $account->id() === 1 || ReportScope::readsReportsIn($group, $account))
      ->addCacheContexts(['user'])
      ->addCacheTags(['group_content_list'])
      ->addCacheableDependency($group);
  }

  /** Whether the account may close this report on this group's page now. */
  public static function closes(GroupInterface $group, FlaggingInterface $report, AccountInterface $account): bool {
    if (!ReportScope::isReport($report) || !self::access($group, $account)->isAllowed()) {
      return FALSE;
    }
    foreach (ReportScope::groups($report) as $of) {
      if ((int) $of->id() === (int) $group->id()) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /** Route access for closing one report from this group's page. */
  public static function closeAccess(GroupInterface $group, FlaggingInterface $flagging, AccountInterface $account): AccessResultInterface {
    return AccessResult::allowedIf(self::closes($group, $flagging, $account))
      ->addCacheContexts(['user'])
      ->addCacheTags(['group_content_list'])
      ->addCacheableDependency($group)
      ->addCacheableDependency($flagging);
  }

  /**
   * Closes one report and goes back to the page.
   *
   * The address itself is refused unless closes() holds (closeAccess()); it
   * is asked once more here, so that nothing is closed and nothing is said
   * should that check ever be taken off the address.
   */
  public function close(GroupInterface $group, FlaggingInterface $flagging): RedirectResponse {
    $done = [];
    if (self::closes($group, $flagging, $this->currentUser())) {
      $flagging->set('field_status', 0)->save();
      $done = ['query' => ['done' => 'closed'] + $this->proof($group, 'report-' . $flagging->id())];
    }
    return new RedirectResponse(Url::fromRoute('localnodes_moderation.group_reports', ['group' => $group->id()], $done)->toString());
  }

  /** The page. */
  public function page(GroupInterface $group, Request $request): array {
    $build = [
      '#cache' => [
        'contexts' => ['user', 'url.query_args:done', 'url.query_args:of', 'url.query_args:sig'],
        'tags' => ['flagging_list', 'group_content_list', 'node_list', 'post_list', 'comment_list'],
        'max-age' => 0,
      ],
    ];
    $build['heading'] = ['#type' => 'html_tag', '#tag' => 'h2', '#value' => $this->t('Reports in this group')];
    $build['intro'] = [
      '#type' => 'html_tag', '#tag' => 'p',
      '#value' => $this->t("Reports from members about items in this group. Only the group's organizers see this page."),
    ];
    if ($message = $this->doneMessage($group, (string) $request->query->get('done'), (string) $request->query->get('of'), (string) $request->query->get('sig'))) {
      // The item's own delete form says its own words; this page says ours.
      $this->messenger()->deleteByType('status');
      $build['done'] = [
        '#theme' => 'status_messages',
        '#message_list' => ['status' => [$message]],
        '#status_headings' => ['status' => $this->t('Status message')],
      ];
    }
    $reports = $this->openReports($group);
    if ($reports === []) {
      $build['empty'] = [
        '#type' => 'container', '#attributes' => ['class' => ['card']],
        'text' => ['#type' => 'html_tag', '#tag' => 'div', '#value' => $this->t('No open reports.'), '#attributes' => ['class' => ['card__block']]],
      ];
      return $build;
    }
    $rows = [];
    $cards = self::ON_A_PHONE === 'cards';
    if ($cards) {
      $build['cards'] = ['#type' => 'container', '#attributes' => ['class' => ['localnodes-phone-only']]];
    }
    foreach ($reports as $report) {
      $cells = $this->cells($group, $report);
      $rows[] = [
        ['data' => $cells['item']],
        ['data' => $cells['by']],
        ['data' => $cells['reason']],
        ['data' => $cells['words']],
        ['data' => $cells['when']],
        ['data' => $this->actions($group, $report)],
      ];
      if (!$cards) {
        continue;
      }
      $build['cards'][$report->id()] = [
        '#type' => 'container', '#attributes' => ['class' => ['card']],
        'block' => [
          '#type' => 'container', '#attributes' => ['class' => ['card__block']],
          'item' => $cells['item'],
          'details' => [
            '#theme' => 'table',
            '#rows' => [
              [['data' => $this->t('Reported by'), 'header' => TRUE], ['data' => $cells['by']]],
              [['data' => $this->t('Reason'), 'header' => TRUE], ['data' => $cells['reason']]],
              [['data' => $this->t('Their words'), 'header' => TRUE], ['data' => $cells['words']]],
              [['data' => $this->t('When'), 'header' => TRUE], ['data' => $cells['when']]],
            ],
          ],
          'actions' => $this->actions($group, $report),
        ],
      ];
    }
    $build['table'] = [
      '#type' => 'container', '#attributes' => ['class' => $cards ? ['card', 'hidden-for-phone-only'] : ['card']],
      'block' => [
        '#type' => 'container', '#attributes' => ['class' => ['card__block--table']],
        'table' => [
          '#type' => 'table',
          '#header' => [$this->t('Reported item'), $this->t('Reported by'), $this->t('Reason'), $this->t('Their words'), $this->t('When'), ''],
          '#rows' => $rows,
        ],
      ],
    ];
    return $build;
  }

  /** What one report shows. */
  private function cells(GroupInterface $group, FlaggingInterface $report): array {
    $item = $report->getFlaggable();
    $author = $item instanceof \Drupal\user\EntityOwnerInterface ? $item->getOwner() : NULL;
    $reason = $report->hasField('field_reason') ? $report->get('field_reason')->entity : NULL;
    return [
      'item' => [
        'quote' => ['#type' => 'html_tag', '#tag' => 'div', '#value' => $this->t('“@text”', ['@text' => $this->words($item)])],
        'by' => [
          '#type' => 'html_tag', '#tag' => 'div', '#attributes' => ['class' => ['text-muted']],
          '#value' => $this->t('@Kind by @name', ['@Kind' => ucfirst((string) $this->kind($item)), '@name' => $author ? $author->getDisplayName() : $this->t('someone')]),
        ],
      ],
      'by' => ['#plain_text' => $report->getOwner()?->getDisplayName() ?? ''],
      'reason' => ['#plain_text' => $reason ? (string) $reason->label() : ''],
      'words' => ['#plain_text' => $report->hasField('field_other_reason') ? (string) $report->get('field_other_reason')->value : ''],
      'when' => ['#plain_text' => $this->when((int) $report->get('created')->value)],
    ];
  }

  /** View, Remove, Close report. */
  private function actions(GroupInterface $group, FlaggingInterface $report): array {
    $item = $report->getFlaggable();
    $back = Url::fromRoute('localnodes_moderation.group_reports', ['group' => $group->id()], ['query' => ['done' => $this->kind($item)] + ($item instanceof EntityInterface ? $this->proof($group, $item->getEntityTypeId() . '-' . $item->id()) : [])])->toString();
    $links = [];
    if ($item instanceof EntityInterface && $item->hasLinkTemplate('canonical')) {
      $links['view'] = ['#type' => 'link', '#title' => $this->t('View'), '#url' => $item->toUrl(), '#prefix' => '<div>', '#suffix' => '</div>'];
    }
    if ($item instanceof EntityInterface && $item->hasLinkTemplate('delete-form') && $item->access('delete')) {
      $links['remove'] = ['#type' => 'link', '#title' => $this->t('Remove'), '#url' => $item->toUrl('delete-form', ['query' => ['destination' => $back]]), '#prefix' => '<div>', '#suffix' => '</div>'];
    }
    $links['close'] = [
      '#type' => 'link', '#title' => $this->t('Close report'),
      '#url' => Url::fromRoute('localnodes_moderation.group_report_close', ['group' => $group->id(), 'flagging' => $report->id()]),
      '#prefix' => '<div>', '#suffix' => '</div>',
    ];
    return ['#type' => 'container', 'links' => $links];
  }

  /**
   * The open reports on items in this group, newest first.
   *
   * @return \Drupal\flag\FlaggingInterface[]
   */
  private function openReports(GroupInterface $group): array {
    $storage = $this->entityTypeManager()->getStorage('flagging');
    $ids = $storage->getQuery()->accessCheck(FALSE)
      ->condition('flag_id', ReportScope::FLAGS, 'IN')
      ->condition('field_status', 1)
      ->sort('created', 'DESC')
      ->execute();
    $reports = [];
    foreach ($storage->loadMultiple($ids) as $report) {
      foreach (ReportScope::groups($report) as $of) {
        if ((int) $of->id() === (int) $group->id()) {
          $reports[] = $report;
          break;
        }
      }
    }
    return $reports;
  }

  /** The item's own words, shortened. */
  private function words(?EntityInterface $item): string {
    $text = '';
    if ($item instanceof CommentInterface && $item->hasField('field_comment_body')) {
      $text = (string) $item->get('field_comment_body')->value;
    }
    elseif ($item !== NULL && $item->getEntityTypeId() === 'post' && $item->hasField('field_post')) {
      $text = (string) $item->get('field_post')->value;
    }
    elseif ($item !== NULL) {
      $text = (string) $item->label();
    }
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($text))));
    return mb_strlen($text) > 140 ? mb_substr($text, 0, 139) . '…' : $text;
  }

  /** The kind's word: post, reply, topic, event or page. */
  private function kind(?EntityInterface $item): string {
    if ($item instanceof CommentInterface) {
      return 'reply';
    }
    if ($item !== NULL && $item->getEntityTypeId() === 'post') {
      return 'post';
    }
    return $item !== NULL && in_array($item->bundle(), ['topic', 'event'], TRUE) ? $item->bundle() : 'page';
  }

  /** What an address back to this page carries: the item or report, signed for this visitor. */
  private function proof(GroupInterface $group, string $of): array {
    $key = \Drupal::service('private_key')->get() . \Drupal\Core\Site\Settings::getHashSalt();
    return ['of' => $of, 'sig' => substr(\Drupal\Component\Utility\Crypt::hmacBase64($of . ':' . $group->id() . ':' . $this->currentUser()->id(), $key), 0, 22)];
  }

  /** "3 hours ago", "Yesterday", or the date. */
  private function when(int $time): string {
    $now = \Drupal::time()->getRequestTime();
    $age = $now - $time;
    if ($age < 86400 && date('Ymd', $now) === date('Ymd', $time) || $age < 43200) {
      return (string) $this->t('@time ago', ['@time' => \Drupal::service('date.formatter')->formatInterval(max($age, 60), 1)]);
    }
    if ($age < 172800 && date('Ymd', $now - 86400) === date('Ymd', $time)) {
      return (string) $this->t('Yesterday');
    }
    return \Drupal::service('date.formatter')->format($time, 'custom', 'j F Y');
  }

  /** The message after Remove or Close report. */
  private function doneMessage(GroupInterface $group, string $done, string $of, string $sig) {
    // Said only when it is true now and this page made the address for this
    // visitor: the address alone proves nothing (the delete form's Cancel
    // leads back here with the same address).
    if (!hash_equals($this->proof($group, $of)['sig'], $sig) || !preg_match('/^(post|node|comment|report)-(\d+)$/', $of, $found)) {
      return NULL;
    }
    $storage = $this->entityTypeManager()->getStorage($found[1] === 'report' ? 'flagging' : $found[1]);
    $storage->resetCache([$found[2]]);
    $entity = $storage->load($found[2]);
    if ($done === 'closed') {
      $closed = $found[1] === 'report' && $entity instanceof FlaggingInterface
        && !$entity->get('field_status')->value && self::closes($group, $entity, $this->currentUser());
      return $closed ? $this->t('The report is closed.') : NULL;
    }
    if ($found[1] === 'report' || $entity !== NULL) {
      return NULL;
    }
    return match (TRUE) {
      $done === 'post' => $this->t('The post is removed, and its report with it.'),
      $done === 'reply' => $this->t('The reply is removed, and its report with it.'),
      $done === 'topic' => $this->t('The topic is removed, and its report with it.'),
      $done === 'event' => $this->t('The event is removed, and its report with it.'),
      $done === 'page' => $this->t('The page is removed, and its report with it.'),
      default => NULL,
    };
  }

}
