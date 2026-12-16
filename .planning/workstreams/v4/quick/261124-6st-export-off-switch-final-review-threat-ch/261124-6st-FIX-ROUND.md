# Quick task 261124-6st: the one fix round (2026-11-24)

The outside read of `2dcb16e7` was run by the chief, which merged the two reviewers' lists:
- **Codex:** "Verdict: 1 HIGH, 0 MEDIUM, 0 LOW" (`~/Code/localnodes/lead-handoff/chief/reviews/export-off-2dcb16e7-codex.md`).
- **Gemini (Neon):** "Verdict: 0 HIGH, 1 MEDIUM, 3 LOW". Only part of it was recovered (`…/export-off-2dcb16e7-antigravity-PARTIAL.txt`).

## (a) HIGH, Codex: a worker already running when the switch goes off keeps preparing. FIXED

- **Cause:** `work()` checked the switch only on entry. It also read it through this process's loaded config, which a `drush cset` in another process does not refresh.
- **Fix:** `ExportSwitch::live()` resets that config and reads the switch as stored. `ExportManager` asks it at five points:
  - when `work()` starts;
  - when the capture starts, after the wait and drain;
  - between parts, through the progress callback;
  - before each database dump;
  - before the archive is published as ready.

  `notify()` also checks it, and sends no notice once the switch is off.
- **What happens when it is off:** the run throws `ExportSwitchedOffException`. The job is marked expired, its folder is removed, and no ready or failed notice is sent.
- **Not covered:** a `settings.php` override is loaded only when a process starts. Turning the export off there takes effect at the worker's next run, and each pass of `docker/worker-loop.sh` is a new drush process. This is written in `ExportSwitch::live()`.
- **Tests,** in `SiteExportButtonTest`. The switch is turned off "elsewhere": a direct write to config storage, then the config cache cleared, so this process's own copy goes stale.
  - `testSwitchedOffBeforeCaptureStartsNothing`
  - `testSwitchedOffDuringPreparationStopsAndDiscards`
  - `testSwitchedOffBeforePublishingNeverPublishes`

## (b) MEDIUM, Gemini: the 404 rests on a router rebuild alone. FIXED (in the same family as (a), and cheap)

- **Fix:** `ExportRouteSubscriber::onRequest()` runs on `KernelEvents::REQUEST` at priority 33, before routing, in the same way as `EmailLinkSwitch`. For main requests it throws `NotFoundHttpException` for `/admin/config/system/site-export` and every path under it while the switch is off, whatever the letter case.
- **Test:** `ExportRouteSubscriberTest::testOffRefusesExportPagesBeforeRouting`.

## Failing before, passing after

- **Before** (`/home/dev/executor-runs/261124-6st/fix-before.log`): "Tests: 4, Assertions: 12, Errors: 1, Failures: 3."
  - `Call to undefined method …ExportRouteSubscriber::onRequest()`
  - `Failed asserting that 1 is identical to 0.` (the capture ran)
  - `Failed asserting that two arrays are identical.` (all three parts were made)
  - `Failed asserting that two strings are not identical.` (the archive was published as ready)
- **After** (`fix-after.log`): "OK (4 tests, 42 assertions)".

## (c) The three LOWs from Gemini

The text was only partly recovered, so they are one todo: `.planning/todos/pending/2026-11-24-export-switch-gemini-lows.md`.

## Found by the area run, not caused by this change

`localnodes_messages` `MessagePrivacyTest::testExportLeavesMessagesOutBackupKeepsThem` errors with "Site export is not available while direct messages are switched on." It fails the same way on main's code (`main-messageprivacy.log`: "Tests: 1, Assertions: 14, Errors: 1."). The export-scoped lane listed its web run as unread.
