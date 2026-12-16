---
phase: quick
plan: 1
type: execute
wave: 1
autonomous: true
files_modified:
  - html/modules/custom/localnodes_platform/localnodes_platform.install
  - html/modules/custom/localnodes_platform/localnodes_platform.module
  - html/modules/custom/localnodes_platform/localnodes_platform.services.yml
  - html/modules/custom/localnodes_platform/tests/src/Unit/GroupNoticeCleanupTest.php
  - html/modules/custom/localnodes_platform/src/Mail/NoticeMailTemplates.php
  - html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/NoticeMailTemplatesTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeMailTemplatesTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/GroupNoticeCleanupTest.php
  - html/modules/custom/localnodes_platform/src/Mail/NoticeImmediateFrequency.php
  - html/modules/custom/localnodes_platform/src/Mail/NoticeDeferredFrequency.php
  - html/modules/custom/localnodes_platform/src/Mail/NoticeDigestWorker.php
  - html/modules/custom/localnodes_platform/src/EventSubscriber/NoticeMailConfigSubscriber.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/NoticeMailDispatchTest.php
  - html/modules/custom/localnodes_platform/tests/fixtures/notice-mail-texts.json
must_haves:
  truths:
    - Every classified notice email uses approved fixed prose and identity/link tokens, never member content tokens.
    - Bell and activity stream paragraphs remain byte-identical.
    - Optional templates receive the same policy when installed later.
    - Leaving a group removes only that user's waiting notices for that group's activities.
  artifacts:
    - NoticeMailTemplates.php holds the explicit 23-template policy.
    - GroupNoticeCleanup.php removes digest rows and rewrites or drops waiting jobs.
    - Tests discover email-destination templates and reject unclassified additions.
  key_links:
    - Install and modules-installed hooks call the template helper.
    - The group_content predelete hook calls cleanup only for group_membership; final mail processors check recorded departures.
---

# Job 18: notice mail privacy

2026-11-11. Branch `feat/notice-mail-no-quotes`, base hub `024a2153`.
Required findings, ruled choice 1 and kit instructions read. The orchestrator owns independent review and live acceptance. GSD quick --validate runs inline under the skill's Codex adapter; no STATE.md edit, separate worktree, push, Docker, packages or mail-kit run. Public product files contain no process notes.

No external API integration: this changes existing Drupal config and stored local jobs only. No ORM/schema change. Primary identity remains the activity id plus recipient uid; no assumption generalization.

<threat_model>
Private post/comment/document/profile/task content can escape in mail. Mitigate with explicit approved paragraph/subject templates and rendered canaries. A removed member can receive stored group notices. Mitigate by resolving the underlying activity entity (including mention/vote/comment wrappers), deleting matching digest rows and removing that uid from shared mail jobs. Preserve other recipients, other groups, bells and access rules. Test core and shipped Advanced Queue payloads plus queued digests. Running workers and simultaneous independent failures are outside this bounded pilot fix; report any concrete gap.
</threat_model>

<task type="auto" tdd="true">
<name>1. Template mechanism and regression tests</name>
<files>html/modules/custom/localnodes_platform/src/Mail/NoticeMailTemplates.php, html/modules/custom/localnodes_platform/localnodes_platform.install, html/modules/custom/localnodes_platform/localnodes_platform.module, html/modules/custom/localnodes_platform/tests/src/Unit/NoticeMailTemplatesTest.php, html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeMailTemplatesTest.php</files>
<action>Write failing tests first with two or three existing templates. Implement one explicit policy helper replacing only text[2].value and email_subject; append paragraph 2 when absent. Invoke at install and modules-installed. Preserve paragraphs 0/1, formats and unrelated config, support existing config language collections and reassert the policy on later locale configuration saves while retaining static translated subjects. Discover all shipped email templates and language overrides. Use the authoritative NOTICE-MAIL-TEXTS-1111.md at hub 1273d58e for all 23 and render distinct content canaries, actor/group identities and one link; compare bell rendering before/after.</action>
<verify><automated>vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/tests/src/Unit/NoticeMailTemplatesTest.php</automated>Kernel suite in orchestrator runtime with PHP assertions enabled.</verify>
<done>Two/three-template mechanism locally tested; all 23 approved texts integrated before READY; classification, late optional installation, idempotence and language coverage tested.</done>
</task>

<task type="auto" tdd="true">
<name>2. Membership deletion cleanup</name>
<files>html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php, html/modules/custom/localnodes_platform/localnodes_platform.module, html/modules/custom/localnodes_platform/localnodes_platform.services.yml, html/modules/custom/localnodes_platform/tests/src/Unit/GroupNoticeCleanupTest.php, html/modules/custom/localnodes_platform/tests/src/Kernel/GroupNoticeCleanupTest.php</files>
<action>Write failing removal cases first. Use the installed Group membership deletion hook (group_content entity type). Resolve group ownership through direct recipients and related post, node relationship, group relationship, comment, vote, mention and event entities. Remove this uid's matching user_activity_digest rows, core email jobs, Advanced Queue email jobs and activities within queued digest jobs. Shared jobs retain other recipients and other-group digest entries; never write an empty recipients array that makes upstream fall back to all recipients. Do not edit activity audiences, access or bells. Guard absent optional storage/schema.</action>
<verify><automated>php -l html/modules/custom/localnodes_platform/src/Mail/GroupNoticeCleanup.php</automated>Kernel tests use real database schema and queue payloads; orchestrator runs both kernel suites and the real kit.</verify>
<done>Removal and voluntary leave use same hook; tests retain other users/groups and unrelated jobs while eliminating the removed member's targeted waiting mail.</done>
</task>

<task type="auto">
<name>3. Verify and hand off</name>
<files>.planning/quick/261111-kro-job-18-notice-email-privacy-and-group-de/261111-kro-SUMMARY.md, .planning/quick/261111-kro-job-18-notice-email-privacy-and-group-de/261111-kro-VERIFICATION.md, .planning/workstreams/v4/phases/25.3-group-templates/25.3-ORCH-INBOX.md</files>
<action>Run local pure/unit tests, syntax and scoped whitespace checks. Record every test class/count and missing host DB runtime honestly. Check exact changed paths; commit only own implementation/tests and private task artifacts with lane footer. Leave inbox uncommitted. Post Job 18 READY with commit, paths, tests and limits for orchestrator acceptance.</action>
<verify><automated>git diff --check -- html/modules/custom/localnodes_platform</automated></verify>
<done>Reviewable commit plus dated inbox handoff; independent Claude review/live checks remain explicitly pending.</done>
</task>


## 2026-11-11 continuation after hub 1273d58e

Merged hub main (merge c9e8b7fb; retained both the invitation-landing and notice hooks). Authoritative text file and latest inbox instructions read. Exact approved 23-body fixture replaces the three trial bodies; safe original subjects remain byte-identical. Existing paragraph formats stay intact (checkpoint mechanism); a missing paragraph uses basic_html. No acceptance patch is applied.

Removal proposal audit found the membership-postdelete gap and the late-producer gap. Use predelete, retain direct stored-row/job cleanup, and add a key/value departure marker plus thin immediate/deferred/digest final guards. These are mail-only checks for recorded departures, without a new blanket membership/access rule for never-member managers. Preserve the other group's portion of a shared notice. No per-activity exclusion collection is needed because stored rows/jobs are purged; repeated leave/rejoin ordering is a launch-gate test debt. Put override classes under src/Mail to avoid auto-discovering optional parent plugins in a kernel fixture without the mail module.

Translations have 13 PO catalogs. Keep translated bell text and static subjects; approved English email bodies are the temporary fallback. Subscribe only to classified template configuration saves (default and language collections) so a later catalog import cannot restore a preview. Leave a subject-only language override without a text array so it keeps falling back to base bells. Extend unit tests to render all 23 through ActivityFactory in English and all 13 language contexts with distinct content canaries, exact identity/group policy and a dynamic-host/base-path notifications link. Unit boundary token substitutions are controlled fixtures; real token/site behavior remains the independent kit's job.

Before handoff: run local unit directory and syntax checks; commit own exact paths and private artifacts. Atomically publish allowlisted runner requests for platform-unit, platform-kernel and ai-kernel; post RUNNER PLEASE with committed head, request paths, local results and wording/mechanism differences. Kernel/live acceptance remains pending until returned evidence. User's latest authorization permits these request files in the orchestrator-owned request directory; no other edits there.

## 2026-11-11 review revision (supersedes direct queue cleanup above)

Orchestrator reports independent real-site acceptance at d2db2f58: 48/48 pass; platform-unit 388 pass; platform-kernel 263 cases with two setup errors in our fixture. AI kernel result pending. Three accepted review changes plus the three small follow-ups are the current work:

1. First-failing expiry/rejoin/cron and sanitized failure tests. Store departure timestamps with an injected clock; ignore markers older than eight days, clear on membership insert, purge in cron. Keep never-member behavior. Preserve the current-day boundary with a deterministic test clock.
2. Remove both queue scans/rewrites and their removeRecipient helper. Keep the uid-indexed stored-digest cleanup and the existing delivery/frequency guards. Kernel snapshots must prove core and advanced queue data remains byte-identical; filterDigest must still keep only the eligible other-group activities, and rejoin may restore earlier queued notices.
3. Remove the invalid system.queue schema-install call; DatabaseQueue creates its own table on createItem. Keep the two real membership deletion paths. Add an allowed-recipient unit case that proves the upstream immediate parent is reached. Catch Throwable around predelete cleanup and log only class/code. File the locale customization concern as a launch todo, with no locale code change in this round.

Scope: GroupNoticeCleanup, module hooks, service clock argument, three cleanup/dispatch test files, the private launch todo and this GSD folder. Run local platform units and syntax/whitespace checks; commit exact owned paths; publish new platform-unit/platform-kernel requests and post RUNNER PLEASE. Independent rebuild/48-case acceptance rerun belongs to the orchestrator. No other review additions, memoization, plugin-manager boot test or paragraph-key redesign.

## 2026-11-11 kernel fixture follow-up

The second runtime round at a650b72e passed platform-unit but produced two fatal mock-construction errors in the removal kernel fixture. The orchestrator requires actual stored entities, not any entity-interface mock. Replace the entire mock manager/storage/activity layer with a small enabled test module declaring a concrete activity entity, plus the real user/group/membership storage handlers. The test module owns its matching digest fixture schema; enabled advancedqueue owns its actual schema; core DatabaseQueue creates its own table. Every installed entity/table must have a provider in the explicit module list. Preserve the existing whole-queue snapshots, scoped digest deletion, delivery filtering and rejoin assertions; include a stored digest row tied to the membership so predelete resolution is exercised. No production change. Syntax/metadata inspection locally, then one platform-kernel request only. Contrast fix has been accepted on the host; Job 19 follows the handoff.
