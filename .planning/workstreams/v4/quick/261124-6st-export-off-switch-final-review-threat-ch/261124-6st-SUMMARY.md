---
phase: 261124-6st-export-off-switch-final-review-threat-ch
plan: 01
status: complete
requirements: [EXPORT-OFF]
completed: 2026-11-24
commits: 1
plan_head_before: 6d95e7e2
plan_head_after: c590de03
actuals:
  tasks: 3
  commits: 1
---

# Quick 261124-6st: export off switch, two tests fixed, one product commit

Two existing tests that the export switch broke now pass, and the branch `export-off` holds one product commit on top of main `52ea0d90`.

## Commit

`git log --oneline main..HEAD`:

```
c590de03 feat(export): the site export is off until the scoped export passes
```

New HEAD: `c590de03` (amended from `6d95e7e2`). Exactly two files differ from `6d95e7e2`: `ProofRoutesTest.php` and `PackWalkTest.php`. The commit holds 15 files, none under `.planning`. Author Tommy Cox.

## Test runs (literal lines from the logs in /home/dev/executor-runs/261124-6st/)

| Log | Result line | Run time |
|-----|-------------|----------|
| t1-kernel-unit.log (ProofRoutesTest + ExportRouteSubscriberTest) | `OK (13 tests, 675 assertions)` | `Time: 00:11.312, Memory: 18.02 MB` |
| t2-walk-rules.log (PackWalkRulesTest) | `OK (8 tests, 25 assertions)` | `Time: 00:00.035, Memory: 6.00 MB` |
| t2-packwalk.log (PackWalkTest, lanternrow and smoke, switch off) | `OK (2 tests, 24 assertions)` | `Time: 03:49.463, Memory: 55.41 MB` |

All three ran against the `ln-export-off` DDEV site (network, image and web container pinned). DDEV was left running.

## What changed

1. `ProofRoutesTest::setUp()` saves `export_enabled: TRUE` on `localnodes_platform.settings` right before the router rebuild, so the export challenge route is built and every `ProofRoutes` entry is found.
2. `PackWalkTest::checkExport()` reads the switch with `ExportSwitch::enabled($this->container->get('config.factory'))`.
   - Off (fresh-site default): owner and witness both expect 404 on the literal paths `/admin/config/system/site-export` and `/admin/config/system/site-export/confirm/request`.
   - On: today's check, unchanged (200 plus "Export this site" and the confirm screen for the owner, 403 for the witness).
   - The job-count check is shared by both branches. The docblock describes both. The `runCheck()` match arms and the walk.yml fixtures are untouched.

## ExportRouteSubscriberTest confirmation

Not edited, and no test was added. In `html/modules/custom/localnodes_platform/tests/src/Unit/Export/ExportRouteSubscriberTest.php`, `routes()` puts `localnodes_web3.export_challenge` at `/admin/config/system/site-export/challenge` in the collection (grep count 1). `testOffRemovesEveryExportRoute` expects only `system.admin_config_system` and `other.similar_name` to remain for both `FALSE` and a missing setting. `testOnKeepsThem` expects all 6 to stay. That covers the challenge route being removed while the switch is off.

## Deviations from Plan

None in the code. One discrepancy in the plan text, handled as the lane lead's constraint says:

- The plan's Task 3 says to keep the original `Claude-Session` trailer verbatim, and its gate expects `session_01KKJL3UdUJbc2z8JfGAFrYz` with "HEAD=1". The trailer actually on `6d95e7e2` was `session_01KKJL3SgpfU7cjWXZWVbvq7`. The plan's own message block and the lane constraint both name `...UdUJbc2z8JfGAFrYz`, so the amended commit carries that one. The `Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>` trailer is unchanged. If the old session id was meant to stay, reword the commit.

## Differences from the card, to report plainly

- There is no environment variable for the switch: config (`drush cset localnodes_platform.settings export_enabled 1`) or a `settings.php` override with a boolean `TRUE`, then a cache rebuild.
- `drush localnodes:export` and `drush localnodes:backup` are not gated. They run only from a shell on the server.
- Archives left in `private://site-exports` from an earlier "on" stay there while off. They are denied by `hook_file_download` and have no route. Todo, not part of this commit.

## Not done here (as planned)

The proof that `ExportOffByDefaultTest` fails on main's product code, and the final area run, are left to the orchestrator.

## Known Stubs

None.

## Threat Flags

None.

## Self-Check: PASSED

- Both test files exist and pass `php -l`. All grep gates for Tasks 1 and 2 returned their expected counts.
- Commit `c590de03` is HEAD; `main..HEAD` is 1; the subject matches; `git status --porcelain -- html/` is empty; `config/install` still says `export_enabled: false`.
- Untracked `.planning` files left unstaged. No push, merge, state command, or DDEV stop.

## Orchestrator notes (after the executor)

- Fails-on-old proof with main's product files under the new test (`/home/dev/executor-runs/261124-6st/old-code.log`): "Current response status code is 200, but 404 expected." and "Tests: 1, Assertions: 6, Errors: 1." The tree was then restored to `c590de03` (clean).
- Code review: 0 HIGH, 2 MEDIUM, 4 LOW (REVIEW.md). They are recorded as todos in `.planning/todos/pending/2026-11-24-export-switch-flip-tests.md` and `.planning/todos/pending/2026-11-24-export-switch-small-gaps.md`.
- STATE.md is not updated in this lane (lane rule); the chief reconciles it at merge.
