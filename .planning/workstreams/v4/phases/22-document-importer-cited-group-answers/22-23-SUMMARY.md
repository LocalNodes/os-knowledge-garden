---
phase: 22-document-importer-cited-group-answers
plan: 23
subsystem: importer
tags: [drupal, open-social, activity, message, group-stream, notifications, kernel-test, tdd, d-24]
status: complete

requires:
  - phase: 22-13
    provides: "ImportRunFinalizer::finalize() (closes a run once; a closed run is left alone)"
  - phase: 22-17
    provides: "Run report that finalises a stale run through the same service"
  - phase: 22-18
    provides: "TopicFactory::createTopic() shared by file and web imports"
provides:
  - "Imported Topics and their group_node:topic relationships are saved with setSyncing(TRUE): no per-Topic activity, message, notification or email"
  - "config/optional: message.template.localnodes_import_summary with field_message_context, field_message_destination, field_message_related_object and field_localnodes_import_count (new storage)"
  - "ImportRunFinalizer posts one summary message per run that created Topics, and logs one import_summary record per run (constants SUMMARY_TEMPLATE, COUNT_FIELD, LOGGED_OUTCOMES)"
  - "Token [message:localnodes_import_summary]: '1 document added to this group' / '@count documents added to this group'"
  - "ImportKernelTestBase::setUpBeforeImporter() hook"
  - "Kernel test ImportActivityTest (5 tests)"
affects: [22-25, 22-26, 22-28, 22-32]

actuals:
  tokens: 8900     # chars/4 over the added lines of this plan's 4 commits under html/ (35,477 chars)
  tasks: 2
  commits: 6       # MEASURED: git rev-list --count 349f53e..HEAD before this docs commit. 4 are this plan's; 2 are another session's 21-05 docs commits
plan_head_before: 349f53ea0752ac7bccaabb30febbcfae28e4864c
plan_head_after: 01d3ad767abd79299a83acb129389d64c34c0b57

tech-stack:
  added: []
  patterns:
    - "Silence Open Social activity for bulk-created content with setSyncing(TRUE) on the entity and on its group relationship (activity_basics returns early)"
    - "A direct-create group stream item anchored on a group relationship (like create_topic_gc), so group_activity_context finds the group and the stream's member filter applies"
    - "Carry message variables in a field plus a module token, never in message arguments (Open Social's ActivityFactory breaks on arguments)"
    - "Config that needs another module's config goes in config/optional; Kernel tests set that module up in setUpBeforeImporter()"

key-files:
  created:
    - html/modules/custom/localnodes_import/config/optional/message.template.localnodes_import_summary.yml
    - html/modules/custom/localnodes_import/config/optional/field.field.message.localnodes_import_summary.field_message_context.yml
    - html/modules/custom/localnodes_import/config/optional/field.field.message.localnodes_import_summary.field_message_destination.yml
    - html/modules/custom/localnodes_import/config/optional/field.field.message.localnodes_import_summary.field_message_related_object.yml
    - html/modules/custom/localnodes_import/config/optional/field.field.message.localnodes_import_summary.field_localnodes_import_count.yml
    - html/modules/custom/localnodes_import/config/optional/field.storage.message.field_localnodes_import_count.yml
    - html/modules/custom/localnodes_import/localnodes_import.tokens.inc
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportActivityTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-23-t1-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-23-t1-red-junit.xml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-23-t2-red.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/.tdd-evidence/22-23-t2-red-junit.xml
  modified:
    - html/modules/custom/localnodes_import/src/Service/TopicFactory.php
    - html/modules/custom/localnodes_import/src/Service/ImportRunFinalizer.php
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.info.yml
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php

key-decisions:
  - "22-23: The summary's related object is the group relationship of the run's first imported Topic, not the group. With the group, group_activity_context finds no recipient group, and the stream's visibility filter drops activities about a group entity, so the item would never show. Anchored on a relationship, it behaves like Open Social's own create_topic_gc item: recipient = the group, shown to the group's members."
  - "22-23: The summary goes to the group stream only (stream_group), created directly on save. No notifications or email destination, so the summary itself sends nothing to inboxes."
  - "22-23: The count is stored in a field (field_localnodes_import_count) and rendered by the token [message:localnodes_import_summary] with formatPlural. Message arguments ('@count') can't be used: ActivityFactory::processArguments() turns the template text into the string 'Array' whenever a message has arguments."
  - "22-23: The template and its fields ship in config/optional, not config/install. They depend on activity_logger's field storages; in config/install they'd make the importer uninstallable without the activity stack, and would break every existing importer Kernel test. On a real site social_activity is always on (now also a declared dependency), so a fresh install gets them either way."
  - "22-23: A run closed as 'stopped' (batch error) that created Topics also posts its summary. Those Topics were silenced, so without it the group stream would never mention them."

patterns-established:
  - "ImportKernelTestBase::setUpBeforeImporter(): schema and config another module must have in place before the importer's install applies its config/optional"

requirements-completed: [KNOW-01]

coverage:
  - id: D1
    description: "Three imported Topics: none in activity_logger_message, no message about a Topic or its relationship (apart from the run's summary), email queue unchanged; all three still tracked for social_posts"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/ImportActivityTest.php#testImportCreatesNoPerTopicActivity"
        status: pass
    human_judgment: false
  - id: D2
    description: "A Topic a member adds by hand still queues its activity and gets its create_topic_gc message (positive control)"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportActivityTest#testHandMadeTopicKeepsItsActivity"
        status: pass
    human_judgment: false
  - id: D3
    description: "One summary message per run with Topics: '3 documents added to this group', posted as the importer, one activity with the group as recipient, stream_group only, no user recipients; a second finalise posts nothing"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportActivityTest#testOneSummaryPerRun"
        status: pass
    human_judgment: false
  - id: D4
    description: "A run with no Topic (duplicate, locked PDF, spreadsheet) posts no summary; a one-file run reads '1 document added to this group'"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportActivityTest#testNoSummaryWithoutImportedTopics"
        status: pass
    human_judgment: false
  - id: D5
    description: "One import_summary record per run on channel localnodes_import: group, run, counts by outcome, searchable N of M Topics, summary flag; no titles or file names"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ImportActivityTest#testImportSummaryLogLine"
        status: pass
    human_judgment: false
  - id: D6
    description: "How the summary looks in a real group stream on the dev site"
    verification:
      - kind: other
        ref: "Rolled-back drush probe on fresh3.ddev.site: socialblue renders avatar, '3 documents added to this group', and a date link to the anchor Topic; the group-content block is empty. Transaction rolled back, 0 summary messages left"
        status: pass
    human_judgment: true
    rationale: "Rendered outside a browser and inside a rolled-back transaction; nobody has seen it in a live group page yet"

duration: 22min
completed: 2026-11-05
---

# Phase 22 Plan 23: One summary stream item per import (D-24) Summary

**A bulk import now posts one line to the group's stream, "3 documents added to this group", and nothing per Topic. Imported Topics and their group relationships are saved as syncing, which Open Social's activity hooks skip, so no per-Topic activity, notification or email is created. Each run also logs one count-only `import_summary` record.**

## Performance

- **Duration:** about 22 min (14:01Z to 14:23Z), plus an 8.5 min full-group test run
- **Tasks:** 2 of 2, each RED then GREEN
- **Files:** 12 created (6 config, 1 tokens file, 1 test, 4 evidence), 5 modified

## Accomplishments

- **No per-Topic activity.** `TopicFactory::createTopic()` calls `setSyncing(TRUE)` on the new Topic. It then creates the relationship through `createForEntityInGroup()`, also marked syncing.
  - The node stays syncing through the relationship's save, which re-saves the same node object, so no update activity fires either. It's reset afterwards.
  - Search API tracking is unaffected: all three test Topics are tracked for `social_posts`.
- **One summary per run.** When `finalize()` closes a run that created Topics, it posts one `localnodes_import_summary` message.
  - The message's related object is the first imported Topic's group relationship.
  - Its context and destinations come from the template: `group_activity_context`, `stream_group` only, created directly.
  - The text comes from the token: "1 document added to this group" or "‹N› documents added to this group".
  - A run with nothing imported posts nothing. A second `finalize()` returns early, so it never posts twice.
  - If the activity stack or the template is missing, or something fails, the run still closes. A failure only logs a warning.
- **Log line.** One record per run on channel `localnodes_import`: `import_summary group=… run=… status=… imported=… imported_not_searchable=… duplicate=… refreshed=… failed=… not_uploaded=… refused=… searchable=N of=M summary=0|1`. It carries no titles, file names or text.
- **Dev site.** I ran `ddev drush cr`, because the finaliser's service arguments changed. I then installed the new optional config with `installOptionalConfig()`, which only creates config that doesn't exist yet. The token renders "3 documents added to this group" and "1 document added to this group" there.

## Task Commits

1. **Task 1 RED:** `52f6eba` test: ImportActivityTest (2 tests) and the base hook. The target failed on its planned assertion (all three nids queued). The classifier returned RED_EVIDENCE_OK.
2. **Task 1 GREEN:** `b44e930` feat: syncing Topic and relationship in TopicFactory.
3. **Task 2 RED:** `d5338db` test: 3 summary and log tests. All three failed on their first assertion (0 of 1). RED_EVIDENCE_OK. The new config was held outside the tree for this run.
4. **Task 2 GREEN:** `01d3ad7` feat: template and fields, finaliser, token, service argument, dependency, plus one test correction (Deviation 5).

## Test Results

- `bash scripts/run-phpunit.sh --filter ImportActivityTest html/modules/custom/localnodes_import` gives `OK (5 tests, 235 assertions)`.
- `bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import` gives `OK (100 tests, 3884 assertions)` in 8:25. That includes the 22-07 tracer, the 22-13 manifest run and the 22-18 web import. The exit status is 1 from deprecation notices only.
- After Task 1, `--filter 'ImportTracerTest|WebImportTest|MediaWikiImportTest'` gave `OK (18 tests, 661 assertions)`.
- **Mutation:** I removed the relationship's `setSyncing(TRUE)`. `testImportCreatesNoPerTopicActivity` then failed on "No message is about an imported Topic's group relationship". The file was restored right away.
- **Acceptance greps:** `setSyncing(TRUE)` appears 2 times in TopicFactory.php. 'documents added to this group' appears once in the template yml, which is now under config/optional (see Deviation 2).

## TDD Gate Compliance

- Task 1: RED `52f6eba` came before GREEN `b44e930`. Evidence is in `.tdd-evidence/22-23-t1-red.json` (RED_EVIDENCE_OK, target_test_failed). Semantic check: the target ran and failed on its first planned assertion, and the positive control passed in the same run.
- Task 2: RED `d5338db` came before GREEN `01d3ad7`. Evidence is in `.tdd-evidence/22-23-t2-red.json` (RED_EVIDENCE_OK). Semantic check: all 3 targets failed on their planned first assertion, and Task 1's tests passed in the same run.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug in the plan's mechanism] The related object is a group relationship, not the group**
- **Found during:** Task 2 orientation
- **Issue:** With the group as the related object, `GroupActivityContext::getRecipients()` returns nothing, because `getGroupFromEntity()` looks for a relationship of the group itself. `ActivityPostVisibilityAccess` also only admits node, post, comment and group_content activities. The summary would never have shown in the group stream.
- **Fix:** The related object is the first imported Topic's relationship, the same shape as Open Social's `create_topic_gc` (the group stream's own per-Topic item). The test checks that the activity's recipient group is the group.
- **Commit:** `01d3ad7`

**2. [Rule 3 - Blocking] config/optional instead of config/install**
- **Issue:** The template's fields need activity_logger's field storages. The importer's Kernel tests install it without the activity stack, so config/install would throw UnmetDependenciesException in all of them.
- **Fix:** All 6 files are in `config/optional`. They install whenever the activity stack is present, which on a fresh install it always is. `ImportKernelTestBase` gained `setUpBeforeImporter()`, so `ImportActivityTest` sets the stack up before the importer installs and proves the optional config really applies.
- **Commits:** `52f6eba`, `01d3ad7`

**3. [Rule 1 - Bug] Count in a field plus a token, not message arguments**
- **Issue:** The plan's "@count" text would be stored as a message argument. With any argument, Open Social's `ActivityFactory::processArguments()` passes the template's text arrays to FormattableMarkup, and the stream would show "Array".
- **Fix:** I added a new field storage, `field_localnodes_import_count`, with its field, and the token `[message:localnodes_import_summary]`, which renders it with formatPlural (singular "1 document"). The plan's copy "@count documents added to this group" lives in the token and in the template description. That's why the acceptance grep finds it in the yml.
- **Commit:** `01d3ad7`

**4. [Rule 3] Not in files_modified**
- `localnodes_import.services.yml`: the finaliser now gets the logger.
- `localnodes_import.tokens.inc`
- `ImportKernelTestBase.php`: the hook.
- The count field's two config files.

**5. [Rule 1 - Test bug] Task 1's relationship assertion now leaves out the summary**
- The run's own summary is, by design, about one Topic's relationship. "No per-Topic message" therefore excludes the summary template.
- **Commit:** `01d3ad7`

**Total deviations:** 2 mechanism fixes, 1 config placement, 1 set of extra files and 1 test fix. **Impact:** all four must-have truths hold. The artifact path changed from config/install to config/optional.

## Known Limits

- **Date link:** in the stream, the summary's date links to the anchor Topic, because `getRelatedEntityUrl()` follows the relationship to its entity.
- **If the anchor Topic is deleted:** Open Social deletes activities whose related entity goes, so the summary disappears with it.
- **Who sees it:** like every group_content stream item, only the group's members see the summary, even in an open group. That matches T-22-67.
- **Email check:** the email-queue assertion is structural. The test stack doesn't include activity_send_email. With no message and no activity for an imported Topic, nothing can reach that queue. The summary template has no notifications or email destination.
- **Other paths left alone:** other per-entity paths outside activity_basics, such as mentions in imported web HTML, aren't changed by this plan.

## Threat Flags

None. No new endpoint or trust boundary. T-22-66 is mitigated (syncing saves, one summary, queues checked). T-22-67 is mitigated: only a count, shown to group members.

## Self-Check: PASSED

- All created files exist on disk. Commits 52f6eba, b44e930, d5338db and 01d3ad7 are ancestors of HEAD.

## Follow-up: date link by role (Tom, decision A)

Orchestrator-approved follow-up, 2026-11-05. It replaces the "Date link" known limit above.

**What changed**
- The summary stream item's "@time ago" now depends on who is looking:
  - A viewer who passes the run report route's own access check gets that run's report, `/group/{gid}/import/runs/{run}`. That check is `_group_permission: import content into group` (group managers, D-07) plus `_entity_access: localnodes_import_run.view`, called through `Url::access()`.
  - Everyone else gets the group's Topics list, `/group/{gid}/topics`, by route `view.group_topics.page_group_topics`. If that view is missing, they get the group page, as the run report already does.
  - If the run has been deleted or the field is empty, everyone gets the Topics list.
- The link text and the anchor relationship are unchanged. `field_message_related_object` is still the first Topic's group_content, so the item stays in the group stream. Other templates keep Open Social's link: `create_topic_gc` still leads to its Topic.
- New field `field_localnodes_import_run` (an entity_reference to `localnodes_import_run`) on the `localnodes_import_summary` message. Its storage and field config are in `config/optional`, next to the count field. `postSummary()` sets it only when the field exists (`hasField`).
- `localnodes_import_preprocess_activity()` in `localnodes_import.module` acts only on `localnodes_import_summary` messages, and only when the date is a link (notification view modes print it as plain text).
- Caching: the activity's variables carry the cache context `user.group_permissions`, the route access result's cacheability (`user.group_permissions`, `user.permissions`, run and group tags), and the run, message and group as dependencies. ThemeManager bubbles these into the activity's render-cache entry, so the link varies per viewer and is refreshed when the run is deleted.
- `RunReportController::TOPICS_ROUTE` is now public, so the controller and the hook read one constant.
- Test-only module `tests/modules/localnodes_import_activity_date_test` prints `{{ date }}` the way socialbase does. activity_creator's own template doesn't print it, so without this module a Kernel test couldn't see the link.

**Commits**
- `ec6b087` test(22): summary date link by role (22-23 follow-up, decision A), RED. Evidence: `.tdd-evidence/22-23-datelink-red.json` and `22-23-datelink-red-junit.xml` (9 tests, 4 failures, 0 errors; every date led to `/node/1`).
- `ed5cf73` test(22): render the date link as on a new request. The mutation check showed the deleted-run case was passing through access denial on a run object still held in memory, not through the run-gone branch.
- `6b6faec` feat(22): summary date leads managers to the run report, others to Topics.

**Tests** (ImportActivityTest, now 9 tests)
- New tests: manager gets the report and member gets Topics; a render-cache leak check, both orders, each viewer twice, with the render cache on; a deleted run and an empty field give Topics; postSummary sets the field; `create_topic_gc` still links to its Topic.
- `--group localnodes_import`: OK (142 tests, 5612 assertions). Previously 138.
- `--group phase22`: "OK, but incomplete, skipped, or risky tests! Tests: 454, Assertions: 12206, Skipped: 1". Previously 450 with 1 skip. The script exits 1 on the pre-existing deprecation notices, as it did before.
- Mutation checks, both reverted with `git checkout --`:
  - With the access branch forced to allow, the role test and the leak test fail: the member gets `/group/1/import/runs/1`.
  - With the per-viewer cacheability removed, the leak test fails on "Then the member gets the Topics list, not the cached report link". This proves the render cache really serves hits in the test.

**22-30 walkthrough note**
- In a group with a finished import, open the group stream twice: once as a group manager (organizer) and once as a plain member.
- On the "N documents added to this group" item, click the "@time ago" date:
  - As the manager, it should open that import's report.
  - As the member, it should open the group's Topics list.
- Then go back to the manager and confirm the cached page didn't swap links.
- Existing dev sites installed before this change don't have the new field. Their date falls back to the Topics list for everyone until the next fresh install.
