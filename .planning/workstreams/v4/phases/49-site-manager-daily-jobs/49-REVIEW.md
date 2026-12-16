---
phase: 49-site-manager-daily-jobs
reviewed: 2026-11-28T00:00:00Z
depth: standard
files_reviewed: 217
files_reviewed_list:
  - .github/workflows/build-image.yml
  - .github/workflows/phase22-nightly.yml
  - .github/workflows/provision-instance.yml
  - composer.json
  - composer.lock
  - docker-compose.yaml
  - html/modules/custom/localnodes_consensus/localnodes_consensus.links.action.yml
  - html/modules/custom/localnodes_consensus/localnodes_consensus.links.task.yml
  - html/modules/custom/localnodes_consensus/localnodes_consensus.module
  - html/modules/custom/localnodes_consensus/localnodes_consensus.routing.yml
  - html/modules/custom/localnodes_consensus/localnodes_consensus.services.yml
  - html/modules/custom/localnodes_consensus/src/Config/GroupPageBlocksOverride.php
  - html/modules/custom/localnodes_consensus/src/Controller/DecisionsController.php
  - html/modules/custom/localnodes_consensus/src/Form/ConsensusFormBase.php
  - html/modules/custom/localnodes_consensus/src/Form/OpenRoundForm.php
  - html/modules/custom/localnodes_consensus/src/Form/RespondForm.php
  - html/modules/custom/localnodes_consensus/src/Service/DecisionRegister.php
  - html/modules/custom/localnodes_consensus/src/Service/DecisionRulesManager.php
  - html/modules/custom/localnodes_consensus/src/Service/JoinRule.php
  - html/modules/custom/localnodes_consensus/src/Service/RosterManager.php
  - html/modules/custom/localnodes_consensus/templates/decision-register.html.twig
  - html/modules/custom/localnodes_consensus/tests/src/Functional/ConsensusAccessTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Functional/ConsensusScreensTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Functional/DecisionsWhoDecidesTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Functional/GroupChoiceChecksAccessTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Functional/PeopleWhoDecideLinkTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Functional/RosterWordsTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Kernel/DecisionRegisterTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Kernel/WhoDecidesByDefaultTest.php
  - html/modules/custom/localnodes_consensus/tests/src/Traits/ConsensusPersonasTrait.php
  - html/modules/custom/localnodes_demo_packs/README.md
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/comment.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/event-enrollment.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/event-type.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/event.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/file.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/group.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/like.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/post.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/quick-poll.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/topic.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/user-terms.yml
  - html/modules/custom/localnodes_demo_packs/packs/cryptorado/content/entity/user.yml
  - html/modules/custom/localnodes_demo_packs/src/Plugin/DemoContent/PackEvent.php
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/assistant.yml
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/expect.yml
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/invented.yml
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/passages.yml
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/source.md
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/cryptorado/walk.yml
  - html/modules/custom/localnodes_demo_packs/tests/fixtures/expect/howto/source.md
  - html/modules/custom/localnodes_demo_packs/tests/src/Functional/PackContentTest.php
  - html/modules/custom/localnodes_demo_packs/tests/src/Unit/PackFictionalTest.php
  - html/modules/custom/localnodes_demo_packs/tests/src/Unit/PackOpenEventsTest.php
  - html/modules/custom/localnodes_group_setup/tests/src/Functional/GroupSetupScreenTest.php
  - html/modules/custom/localnodes_platform/README.md
  - html/modules/custom/localnodes_platform/config/install/localnodes_platform.settings.yml
  - html/modules/custom/localnodes_platform/config/schema/localnodes_platform.schema.yml
  - html/modules/custom/localnodes_platform/content/site_guide.yml
  - html/modules/custom/localnodes_platform/css/ln-overrides.css
  - html/modules/custom/localnodes_platform/js/group-tabs.js
  - html/modules/custom/localnodes_platform/localnodes_platform.info.yml
  - html/modules/custom/localnodes_platform/localnodes_platform.install
  - html/modules/custom/localnodes_platform/localnodes_platform.module
  - html/modules/custom/localnodes_platform/localnodes_platform.services.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.info.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.install
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.module
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.permissions.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.routing.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_events/localnodes_events.services.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Access/AttendeeListAccess.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Calendar/EventCalendarFile.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Controller/EventCalendarController.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/EventSubscriber/AttendeeRequestsRedirect.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/LocalnodesEventsServiceProvider.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Plugin/Action/AttendeeListDeleteAction.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Plugin/Action/AttendeeListSendEmail.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Plugin/SocialAddToCalendar/EventICal.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Plugin/views/field/AttendeeListBulkForm.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/src/Routing/AttendeeListRouteSubscriber.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/tests/src/Functional/AttendeeListAccessTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/tests/src/Functional/EventCalendarRouteTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/tests/src/Functional/OrganizerNoticeTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/tests/src/Kernel/AttendeeListAccessKernelTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_events/tests/src/Unit/EventCalendarFileTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/README.md
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.group.permissions.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.info.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.install
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.links.task.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.module
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.permissions.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.routing.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.services.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Access/OpenGroupRemovalCalculator.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Access/ReportAccess.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Controller/GroupReportsController.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Plugin/ActivityContext/GroupAwareReportActivityContext.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Report/ReportListFilter.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Report/ReportNotices.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Report/ReportScope.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Routing/RouteSubscriber.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/MemberReportsTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/ModerationBrowserTestBase.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/OrganizerReportsTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/ReportNoticeAfterPrivacyChangeTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/SiteManagerDailyJobsTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Functional/SiteReportsListTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/ModerationKernelTestBase.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/OrganizerReportEmailTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/ReportNoticeKernelTestBase.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/ReportNoticeTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_moderation/tests/src/Kernel/SiteManagerRemovalTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/css/signin.css
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.module
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.services.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/src/Routing/SignInTitle.php
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/src/SignIn.php
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Functional/GroupVisibilityFormTest.php
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/SignInEntryTest.php
  - html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php
  - html/modules/custom/localnodes_platform/src/Account/AccountDoors.php
  - html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php
  - html/modules/custom/localnodes_platform/src/Account/MemberManagement.php
  - html/modules/custom/localnodes_platform/src/Account/PeopleGroupFilter.php
  - html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php
  - html/modules/custom/localnodes_platform/src/Logger/DbLogWithoutQuery.php
  - html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php
  - html/modules/custom/localnodes_platform/src/Mail/NoticeDigestWorker.php
  - html/modules/custom/localnodes_platform/src/Plugin/Action/AddMembersToRunGroup.php
  - html/modules/custom/localnodes_platform/src/Plugin/views/filter/ActivityRecipientOnlyFilter.php
  - html/modules/custom/localnodes_platform/src/Plugin/views/filter/HouseActivityHomepageFilter.php
  - html/modules/custom/localnodes_platform/src/Routing/MentionSettingsRouteSubscriber.php
  - html/modules/custom/localnodes_platform/src/SiteGuide.php
  - html/modules/custom/localnodes_platform/templates/localnodes-get-help.html.twig
  - html/modules/custom/localnodes_platform/tests/modules/localnodes_unclassified_permission_test/localnodes_unclassified_permission_test.info.yml
  - html/modules/custom/localnodes_platform/tests/modules/localnodes_unclassified_permission_test/localnodes_unclassified_permission_test.install
  - html/modules/custom/localnodes_platform/tests/modules/localnodes_unclassified_permission_test/localnodes_unclassified_permission_test.permissions.yml
  - html/modules/custom/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php
  - html/modules/custom/localnodes_platform/tests/src/Functional/MentionSettingsFirstAccountTest.php
  - html/modules/custom/localnodes_platform/tests/src/Functional/PeopleListAddToGroupTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/AdministratorAllowListTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/DbLogWithoutQueryTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/GetHelpPageTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/HousePrivateAccountAccessTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/HousePrivateActivityStreamTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/HousePrivateRetrievalAccessTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/MembersOnlyScopeTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeDepartureAccessTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeFollowsItsItemTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeSendAccessTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NotificationsOwnOnlyTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/OrganizerNoticeDeliveryTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/SiteRolesOutsideMembersOnlyGroupTest.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/HouseRolePrivacyTest.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/MemberStatusActionsFormTest.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/OrganizerAccountReuseTest.php
  - html/modules/custom/social_ai_indexing/tests/src/Kernel/CommentAdminListingAccessTest.php
  - patches/issues/ai-assistant-api-agent-runner-failed-run.md
  - patches/issues/ai-chatbot-provider-error-200.md
  - patches/issues/ai-search-citation-fields.md
  - patches/issues/ai-search-rethrow-provider-limits.md
  - patches/issues/ai-vdb-provider-qdrant-embed-before-delete.md
  - patches/issues/gemini-provider-chat-with-tools-and-roles.md
  - patches/issues/gemini-provider-embeddings-collection.md
  - patches/issues/gemini-provider-map-api-errors.md
  - patches/issues/gemini-provider-map-roles-on-copies.md
  - patches/issues/gemini-provider-reset-content-parts.md
  - patches/issues/open-social-d11-blockers.md
  - patches/issues/qdrant-provider-fix-double-md5-delete.md
  - patches/issues/social-group-choice-checks-access.md
  - patches/issues/social-group-header-blocks-check-access.md
  - patches/issues/social-user-people-bulk-form-key.md
  - patches/issues/social-user-send-email-typo.md
  - patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md
  - patches/social-group-choice-checks-access.patch
  - patches/social-group-header-blocks-check-access.patch
  - scripts/ci/ai-egress-guard.sh
  - scripts/ci/ai-egress-trace.sh
  - scripts/ci/ai-egress-tracer.py
  - scripts/ci/tests/ai-egress-guard.test.sh
  - scripts/ops/tests/provision-workflow.test.sh
  - scripts/tokens/lib/stylesheet_pairs.mjs
  - scripts/tokens/tests/stylesheet_pairs.test.mjs
  - tests/a11y/group-header.spec.ts
  - tests/a11y/group-templates.a11y.spec.ts
  - tests/a11y/group-templates.spec.ts
  - tests/a11y/helpers/group-templates.ts
  - tests/a11y/sign-in-entry.spec.ts
  - tests/a11y/smoke.spec.ts
  - tests/group-page-look.test.ts
  - tests/group-tabs-more.test.ts
  - tests/walk/README.md
  - tests/walk/admin-role-change.test.sh
  - tests/walk/compose.walk.yaml
  - tests/walk/cuts/1126c.pages
  - tests/walk/cuts/1126d.pages
  - tests/walk/cuts/1126e-after-module.pages
  - tests/walk/cuts/1126e-published-people.pages
  - tests/walk/cuts/1126e.pages
  - tests/walk/cuts/cut-1126a.pages
  - tests/walk/cuts/events-sign-up-list.pages
  - tests/walk/cuts/first-decision.pages
  - tests/walk/cuts/g15-administrator-allow-list.pages
  - tests/walk/cuts/site-manager-jobs.pages
  - tests/walk/existing.sh
  - tests/walk/existing.spec.ts
  - tests/walk/jobs.spec.ts
  - tests/walk/lib.sh
  - tests/walk/local.sh
  - tests/walk/playwright.config.ts
  - tests/walk/report-dialog.mjs
  - tests/walk/report-once.mjs
  - tests/walk/seed-jobs.php
  - tests/walk/seed-reports-walk.php
  - tests/walk/seed-reports.php
  - tests/walk/site.sh
findings:
  critical: 0
  warning: 4
  info: 4
  total: 8
status: issues_found
---

# Phase 49: Code Review Report

**Reviewed:** 2026-11-28
**Depth:** standard
**Files Reviewed:** 217
**Status:** issues_found

## Summary

The scope is the site manager's daily jobs: the new `localnodes_moderation` and `localnodes_events` submodules, the narrowed administrator role (`AdministratorPermissions`, `AccountDoors`, `MembersOnlyScope`), the decision-roster default (`JoinRule`, `RosterManager`), the AI egress tracer, the walk scripts and a new demo pack.

Read in full: the moderation module, the events module, `MembersOnlyScope`, `AccountDoors`, `AdministratorPermissions`, `PeopleGroupFilter`, `AddMembersToRunGroup`, `ActivityRecipientOnlyFilter`, `MentionSettingsRouteSubscriber`, the consensus module diffs, the egress guard and tracer, and `group-tabs.js`. Read as diffs: the `.install` and `.module` changes of `localnodes_platform`, `GroupNoticeCleanup`, the walk `lib.sh`, `local.sh` and `site.sh`, and the workflows. The pack YAML, the `.pages` files, the Playwright specs, the seeds and the issue drafts were only skimmed. Most test files were not read line by line.

I could not read `.claude/gsd-core/references/necessity-review.md` (missing), so the necessity assessment is informal and no `necessity:` count is emitted. Findings WR-02 and WR-03 are necessity-type and are described with their evidence.

Checks run:
- `php -l` on every changed PHP, module and install file: clean.
- `bash -n` and `py_compile` on the changed shell and Python files: clean.
- `EventCalendarFileTest` (10 tests): pass.
- `scripts/ci/tests/ai-egress-guard.test.sh` (11 cases): pass.
- The two new `patches/*.patch` files are already applied to the vendored `social` copy, so their hunks are not stale.

I found no critical defects in the access logic I could trace. The access rules are consistently fail-closed: a missing item or a missing `MembersOnlyScope` reads as members-only. The main risks are robustness and policy fit. A stored-notice sweep runs unguarded inside entity hooks. One config override works around the project's "fresh deploy" rule. One dead branch cannot execute. One `#validate` filter can emit warnings.

## Warnings

### WR-01: Report-notice sweep runs unguarded inside membership and content hooks

**File:** `html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.module:243-281`
**Issue:** `localnodes_moderation_entity_update()` and the `group_content_insert`, `group_content_delete` and `group_content_update` hooks call `ReportNotices::sweep()` with no `try/catch`. `sweep()` loads every report flagging, queries the activity tables and calls `User::load()`, `getFlaggable()` and `groupsOf()` for each row. An exception from any of these (a DB error, a missing table or a null item that a later change stops guarding) propagates out of the entity hook. It then aborts and rolls back the save, including a member leaving or being removed from a group. The platform's own `localnodes_platform_group_content_predelete()` states the opposite rule in its comment ("Cleanup must never prevent a member from leaving") and wraps its cleanup in `try/catch`. `localnodes_consensus_group_content_insert()` in this same phase does the same. The hook also fires on every node, post and group update, and on every non-membership group-content insert (each new post or topic in a group). The sweep reads all open reports and activity rows each time, not just the changed item.
**Fix:**
```php
function _localnodes_moderation_sweep(): void {
  try {
    ReportNotices::sweep();
  }
  catch (\Throwable $e) {
    \Drupal::logger('localnodes_moderation')->warning('Report notice sweep failed (@class).', ['@class' => get_class($e)]);
  }
}
```
Call the wrapper from the four hooks. Also pass the changed item so the sweep can return early when the item has no report.

### WR-02: Consensus group-page blocks are patched by a runtime config override, against the project's config rule

**File:** `html/modules/custom/localnodes_consensus/src/Config/GroupPageBlocksOverride.php:12-72`, `html/modules/custom/localnodes_consensus/localnodes_consensus.services.yml:38-42`
**Issue:** The class docblock says the override exists "so a site where this module was already on gets them on its next start". `CLAUDE.md` says this is a pre-launch distribution where "every deployed instance is throwaway", config arrives through `config/install` or `hook_install()`, and a fresh deploy is the way to change it. The same phase's `localnodes_moderation_install()` solves the identical problem for `/group/*/reports` correctly, with `_localnodes_moderation_show_group_blocks()` writing the path into the same blocks. Two different mechanisms now manage the same visibility lists.
- The override is invisible to `drush cex`, so the stored config and the effective config differ.
- It is hard-wired to three block ids.
- It must stay in step with the moderation function.
This is a workaround layer for a state the project says does not exist (an installed site that missed this config). Evidence: `CLAUDE.md` ("Config Management", "Entrypoint"); the moderation function above. The stated need does not hold for any real site today.
**Fix:** Append the three paths in `localnodes_consensus_install()`, as the moderation module does, and delete `GroupPageBlocksOverride` and its service. If a staging site truly needs it, add a one-off `hook_update_N()` or recreate the site, as `CLAUDE.md` describes for post-launch changes. Share one helper between the two modules if both stay.

### WR-03: The "cards" phone layout in the group Reports page is unreachable code

**File:** `html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Controller/GroupReportsController.php:29-38, 118-148`
**Issue:** `ON_A_PHONE` is a `private const` fixed to `'table'`, and the only comparison is `$cards = self::ON_A_PHONE === 'cards'`. The `$cards` branch builds `$build['cards']`, uses the class `localnodes-phone-only`, and picks `hidden-for-phone-only` for the table. The docblock admits the theme has no such class, so the branch can never run and the classes it names do not exist. It is about 25 lines of code that no test can exercise, and one edit of the constant would ship broken markup. Evidence: the constant and the docblock in the same file. This is generality without an instance.
**Fix:** Remove `ON_A_PHONE`, `$cards`, `$build['cards']` and the conditional class. Add the card layout back in the change that adds the theme class.

### WR-04: `array_diff()` over `#validate` converts callables to strings

**File:** `html/modules/custom/localnodes_platform/modules/localnodes_moderation/localnodes_moderation.module:170`
**Issue:** `array_values(array_diff($form['#validate'] ?? [], ['social_content_report_mandatory_reason_validate']))` compares by string conversion. `#validate` may hold array callables such as `[$object, 'method']`, and the platform adds one on other forms (`HouseDepartureForms::alter`, `[$this, 'validate']`). This implementation is forced to run last for `form_alter`, so it sees whatever earlier alters added. PHP 8 raises "Array to string conversion" for each array element, which I confirmed with a one-line `php -r`. Drupal's error handler turns that into a visible warning on the report form, and a strict test setup turns it into a failure. The result of the filter is also unchanged when it works, so the failure is silent until a second validator is added.
**Fix:**
```php
$form['#validate'] = array_values(array_filter(
  $form['#validate'] ?? [],
  static fn ($validator) => $validator !== 'social_content_report_mandatory_reason_validate',
));
```

## Info

### IN-01: Report list drops rows in PHP that the SQL filter kept, and logs a warning on every view

**File:** `html/modules/custom/localnodes_platform/modules/localnodes_moderation/src/Report/ReportListFilter.php:36-66`, `src/Report/ReportScope.php:36-39`
**Issue:** `ReportScope::isMembersOnly()` treats a report whose item is gone as members-only (fails closed). The SQL condition built by `MembersOnlyScope::sqlCondition()` finds no `node`, `post` or `comment` row for a gone item, so it keeps the report. `postExecute()` then drops it and writes a `warning` log line on every view of the list, and the pager count includes the row that was dropped. The flag module normally deletes a report with its item, so this is rare, but the two rules are not the same rule.
**Fix:** Make the SQL side keep a report only when its item exists. For example, add an `OR` branch that matches a report whose entity id has no row in the item's table. Alternatively, log at `notice` level once per request.

### IN-02: Roster page still titled "Roster" while its tab and link say "The people who decide"

**File:** `html/modules/custom/localnodes_consensus/localnodes_consensus.routing.yml:23-27`, `html/modules/custom/localnodes_consensus/localnodes_consensus.links.task.yml` (roster_task)
**Issue:** The new tab and the register link are labelled "The people who decide". The page they open is `_title: 'Roster'` and its form still says "On the roster" and "Change the roster". `RosterWordsTest` pins "no roster" only for the open and respond pages, so this mismatch is untested. It may be deliberate, since `RosterWordsTest` leaves the rule-change section's "roster" wording alone on purpose. If so, record why.
**Fix:** Retitle the roster route and form to match the tab, or note in the module docs that the roster page is intentionally unchanged.

### IN-03: AI egress tracer installs `bpftrace` from apt unpinned and duplicates the self-test address

**File:** `scripts/ci/ai-egress-trace.sh:48-53`, `scripts/ci/ai-egress-trace.sh:74`, `scripts/ci/ai-egress-tracer.py:30`
**Issue:** `apt-get update` and `apt-get install bpftrace` run unpinned inside the PR-triggered job. The step is `continue-on-error` and has a timeout, so it cannot break the verdict, but it is a non-idempotent install on every run. The tracer's self-test address `127.83.19.1` is hard-coded in the Python (`SELFTEST_IP`) and again in the `echo` text of `stop()`. The guard's `SINK_IP` is exported through `sink-ip` to avoid exactly this duplication.
**Fix:** Cache or pin the package, or skip the install when `bpftrace` is missing. Print the self-test address from the Python file or an `ai-egress-tracer.py selftest-ip` call.

### IN-04: Dev script interpolates a CLI argument into PHP code

**File:** `tests/walk/report-once.mjs:34-37`
**Issue:** `member` (an argv string) is placed inside `user_load_by_name("${member}")` in two `drush php:eval` calls, while `postId` and `port` are validated as digits. It is a local operator tool that only runs against `127.0.0.1`, so the risk is low, but a quote in the name breaks the eval or runs other PHP in the walk container.
**Fix:** Validate the name (`/^[A-Za-z0-9_.-]+$/`) as the other arguments are, or pass it through `JSON.stringify`.

---

_Reviewed: 2026-11-28_
_Reviewer: Claude (gsd-code-reviewer)_
_Depth: standard_
