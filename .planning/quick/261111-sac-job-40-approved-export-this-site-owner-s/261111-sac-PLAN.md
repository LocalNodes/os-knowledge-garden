---
phase: quick
plan: 1
type: execute
autonomous: true
---

# Job 40: approved site export

2026-11-11. GSD quick --validate, inline fallback. No subagents or STATE edits. Branch feat/site-export-button from fetched a99ae924. Job 39 is handed to the upstream lane; no sign-in patch included here. Build the accepted first version from EXPORT-BUTTON-PLAN-1111 and export-button/mock.html, with the six first-build rulings and the 20:40 one-owner answer overriding broader options.

1. Write private-file/pause tests first; define owner, durable-slot, current-password, expiry/revocation and notice cases. Local SQL suites require the external runner (no PDO drivers here).
2. Restrict actions to the recorded organizer, active sitemanager with restricted permission. A manager with no active owner sees only the approved explanation. No ownership list or new owner command.
3. Extract shared BackupCapture and use it from both nightly backup and export. Reuse BackupPause, backup.lock and worker.lock; do not fix the separate in-flight drain finding owned by the backup lane.
4. Add current/last durable records, one CLI consumer, progress callbacks, per-volume estimate/free-space checks, private storage and fixed failures. Exclude jobs/artifacts from SQL/files/library copies. Require the current password on every action; no reusable download proof or bearer link.
5. Build the approved four settings states, ancillary queued/expired states, three ticking rows, one closed helper disclosure and small confirmation panel. Use actual bytes and site-zone dates. Add manager notices with page-only links, safe log scope and endpoint redaction.
6. Run syntax, full platform units, worker contract, contrast and full platform kernel via runner; commit owned files and post Job 40 READY with numeric receipts, deviations and UNVERIFIED hosted/browser work. Then mirror the newly requested canvas block-reason edit on its separate docs branch at a clean stop.

<verify><automated>php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/custom/localnodes_platform/tests/src/Unit</automated></verify>
<verify><automated>bash scripts/tests/worker-loop.test.sh</automated></verify>
<verify><automated>node scripts/tokens/check_contrast.mjs</automated></verify>
