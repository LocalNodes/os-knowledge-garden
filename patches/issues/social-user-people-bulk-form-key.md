Status: draft, not posted. Nothing is posted upstream without approval.

# social_user: the people list's bulk-form alter reads a key the VBO view never builds

- Project: Open Social (goalgorilla/open_social), module social_user
- Version seen: Open Social 13.1.0
- Component: `modules/social_features/social_user/social_user.module`, `social_user_form_views_form_user_admin_people_page_1_alter()` (lines 258-271)
- Category: bug, access (an organizer is offered actions the alter means to hide)
- Our workaround: `localnodes_platform_form_views_form_user_admin_people_page_1_alter()` and its after-build `_localnodes_platform_member_status_actions_after_build()` in our `localnodes_platform` module. The after-build reads the view from the form's build info, finds its Views Bulk Operations field, maps each option index to its action id through the field's `selected_actions`, and keeps only Send email, Block and Unblock for someone who may block but not administer users. No patch file and nothing in composer.json, because the workaround lives in our code. It can go once Open Social ships a fix.

## Problem

The people list at `/admin/people` (view `user_admin_people`, display `page_1`) uses Views Bulk Operations. Its bulk form field is `views_bulk_operations_bulk_form`, so VBO builds the action select at `$form['header']['views_bulk_operations_bulk_form']['action']`.

The alter reads `$form['header']['user_bulk_form']['action']['#options']`, the key of core's own user bulk form. On the VBO view that key never exists, so `!empty(...)` is always FALSE and the alter does nothing. A member with `block users` but not `administer users` (a site manager) is offered every action on the list, including adding or removing a role and cancelling an account.

There is a second problem behind the first. VBO keys each option by its index into the field's `selected_actions` (`ViewsBulkOperationsBulkForm::getBulkOptions()`), not by action id. So even with the right header key, `$actions['user_block_user_action']` finds nothing, and the narrowed list would be empty or hold a NULL label. A fix that rewrites the keys to action ids would also break VBO's submit, which resolves the chosen option by its index.

## Steps to reproduce

1. Install Open Social 13.1.
2. Give an account the site manager role (it holds `view users` and `block users`, not `administer users`).
3. Sign in as that account and open `/admin/people`.
4. Open the Action select above the list. It offers all six of the view's actions (Send email; Unblock the selected user(s); Block the selected user(s); Remove a role from the selected user(s); Add a role to the selected user(s); Cancel user account), where the alter means to leave Block only.

## Proposed resolution

Read the select at the VBO field's own key, and filter by mapping each index to its action id through the field, leaving keys and labels as VBO made them. An after-build keeps the filter on the select VBO finally built. `/admin/people` is an admin route, and the admin theme Claro's form alter moves VBO's header container to `$form['bulk_actions_container']` before any after-build runs, so the select is looked for in both places (under the field's id in the header, and in Claro's container):

```php
use Drupal\Component\Utility\NestedArray;
use Drupal\Core\Form\FormStateInterface;
use Drupal\views_bulk_operations\Plugin\views\field\ViewsBulkOperationsBulkForm;

function social_user_form_views_form_user_admin_people_page_1_alter(&$form, FormStateInterface $form_state) {
  $account = \Drupal::currentUser();
  if ($account->hasPermission('block users') && !$account->hasPermission('administer users')) {
    $form['#after_build'][] = '_social_user_people_bulk_form_after_build';
  }
}

function _social_user_people_bulk_form_after_build(array $form, FormStateInterface $form_state): array {
  $allowed = ['user_block_user_action'];
  $view = $form_state->getBuildInfo()['args'][0] ?? NULL;
  foreach (($view->field ?? []) as $id => $field) {
    if (!$field instanceof ViewsBulkOperationsBulkForm) {
      continue;
    }
    $selected = $field->options['selected_actions'] ?? [];
    // VBO's own place, and Claro's, which moves the header container.
    foreach ([['header', $id, 'action'], ['bulk_actions_container', 'action']] as $path) {
      $select = &NestedArray::getValue($form, $path);
      if (!isset($select['#options'])) {
        unset($select);
        continue;
      }
      foreach (array_keys($select['#options']) as $key) {
        if ($key !== '' && !in_array($selected[$key]['action_id'] ?? NULL, $allowed, TRUE)) {
          unset($select['#options'][$key]);
        }
      }
      unset($select);
    }
  }
  return $form;
}
```

Which actions stay is Open Social's call; the alter today means Block only. We keep Send email, Block and Unblock for our organizers.

## Remaining tasks

- Decide which actions a site manager keeps.
- Add a test on the real VBO form shape (header key and index keys), and review.

## User interface changes

A site manager's Action select on the people list shows only the actions the alter allows.
