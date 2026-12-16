---
phase: quick
plan: 1
type: execute
autonomous: true
---

# Job 35: leave-group guard without age expiry

2026-11-11. Branch fix/notice-guard-no-end from hub 1f1a5d28. GSD quick --validate inline; no STATE or other lane changes. One commit if possible; runner requested as soon as tests and stable source exist.

1. Trace content bypass permissions, not group-page view access. Write failing unit regressions for old queued/digest notices and former-member manager exceptions. Extend real-entity kernel removal cases with a mutable clock nine days forward. Add kernel coverage for a visible group page and inaccessible group-only node, former/never-member report-notice managers, permission loss and rejoining.
2. Keep departure markers until rejoining; remove age constant, age-based purge and its sole cron hook. Retain timestamp values for existing markers without a migration. Exempt current content bypass permission holders both when deleting stored digest rows and at final guard checks. Keep queue bytes, notice text and templates unchanged.
3. Validate syntax and focused units, commit exact owned paths plus these notes, queue platform-kernel only and post RUNNER PLEASE promptly. Run complete local platform units while the stable committed source is under the runner. Await numeric exit, then Job 35 READY with exact result and limits. No second build round without an orchestrator entry.

<verify><automated>php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/tests/src/Unit/GroupNoticeCleanupTest.php</automated></verify>
<verify><automated>php -l html/modules/custom/localnodes_platform/tests/src/Kernel/NoticeDepartureAccessTest.php</automated></verify>
<verify><automated>git diff --check -- html/modules/custom/localnodes_platform</automated></verify>
