<?php

declare(strict_types=1);

namespace Drupal\localnodes_moderation\Plugin\ActivityContext;

use Drupal\localnodes_moderation\Report\ReportScope;
use Drupal\social_content_report\Plugin\ActivityContext\ContentReportActivityContext;

/**
 * Who is told about a report.
 *
 * A report on an item inside a members-only scope: the active organizers of
 * the item's group, and nobody else. Any other report: Open Social's own
 * recipients (the site's report readers). Takes the place of Open Social's
 * class for the same plugin id.
 */
class GroupAwareReportActivityContext extends ContentReportActivityContext {

  /**
   * {@inheritdoc}
   */
  public function getRecipients(array $data, int $last_id, int $limit): array {
    $related = $data['related_object'][0] ?? NULL;
    $report = NULL;
    if (is_array($related) && ($related['target_type'] ?? NULL) === 'flagging' && !empty($related['target_id'])) {
      $report = $this->entityTypeManager->getStorage('flagging')->load($related['target_id']);
    }
    if ($report === NULL || !ReportScope::isReport($report)) {
      // Not a report we can place: nobody is told.
      return [];
    }
    if (!ReportScope::isMembersOnly($report)) {
      return parent::getRecipients($data, $last_id, $limit);
    }
    $recipients = [];
    foreach (ReportScope::groups($report) as $group) {
      foreach ($group->getMembers() as $membership) {
        $account = $membership->getUser();
        if ($account !== NULL && $account->isActive() && ReportScope::readsReportsIn($group, $account)) {
          $recipients[(int) $account->id()] = ['target_type' => 'user', 'target_id' => $account->id()];
        }
      }
    }
    return array_values($recipients);
  }

}
