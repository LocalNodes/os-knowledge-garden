---
phase: 261124-6st-export-off-switch-final-review-threat-ch
verified: 2026-11-24T00:00:00Z
status: human_needed
score: 7/8 must-haves verified
behavior_unverified: 0
overrides_applied: 0
human_verification:
  - test: "Decide which Claude-Session trailer the squashed commit c590de03 should carry"
    expected: "Plan truth says the original two trailers are kept verbatim. The original (WIP commits 588f8c25 and 6d95e7e2) carried session_01KKJL3SgpfU7cjWXZWVbvq7. c590de03 carries session_01KKJL3UdUJbc2z8JfGAFrYz, which is what the plan's own message block and gate name. If the original was meant to stay, reword HEAD with the SgpfU7cjWXZWVbvq7 line (one amend, before the docs commit)."
    why_human: "The plan contradicts itself (truth says 'original, verbatim'; message block and gate say UdUJ...). Only the lane lead can say which was meant. The Co-Authored-By line is unchanged."
gaps: []
advisory:
  - finding: "Review M-01, M-02, L-01 to L-04: switch-flip rebuild untested, tests not in any CI group, walk off-branch anchored to literal paths, and so on"
    category: other
    reason: "Below HIGH, per ruling H3 they become todos. Todos exist untracked: .planning/todos/pending/2026-11-24-export-switch-flip-tests.md and 2026-11-24-export-switch-small-gaps.md. Not blocking."
---

# Quick 261124-6st: Export off switch, final review, threat check, squash - Verification

**Goal:** On a fresh install the site export has no route (404), no menu entry, nothing can be requested, downloaded or prepared; with the switch on, today's behaviour returns; one clean product commit on branch export-off.
**Verified:** 2026-11-24 (read-only: git, grep, logs, source. No phpunit, drush or ddev run.)
**Status:** human_needed (one trailer question; no goal gap found)
**Re-verification:** No

## Goal Achievement

### Observable Truths

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | ProofRoutesTest builds the router with the switch on; 11 tests pass | VERIFIED | `git diff 6d95e7e2 HEAD` shows `set('export_enabled', TRUE)->save();` added directly before `router.builder->rebuild()` in `setUp()`, nothing else in the file. t1-kernel-unit.log: `OK (13 tests, 675 assertions)` (11 + 2). |
| 2 | ExportRouteSubscriberTest covers the challenge route and is unchanged | VERIFIED | Not in `git diff 6d95e7e2 HEAD`. `routes()` adds `localnodes_web3.export_challenge`; `testOffRemovesEveryExportRoute` expects only `system.admin_config_system` and `other.similar_name` for FALSE and missing; `testOnKeepsThem` expects 6. Passes inside the 13. |
| 3 | Off: the walk expects 404 for owner and witness on the two literal paths, and no job; walks pass | VERIFIED | PackWalkTest.php lines ~496-548: `$offPaths` holds the two literal strings once; both owner and witness loops record "not 404" unless 404; shared job-count check kept. t2-packwalk.log: `OK (2 tests, 24 assertions)`. Both walk.yml files have `kind: export`. |
| 4 | On: today's check unchanged | VERIFIED | The `$routes`, `Url::fromRoute`, 200 plus "Export this site", `exportConfirmProblems`, and witness 403 blocks are untouched in the diff (only the loop header changed to `$on ? $routes : []`). Not executed on a switch-on site (the walk never turns it on); read as unchanged. |
| 5 | Walk reads the switch with `ExportSwitch::enabled()` and config.factory | VERIFIED | `$on = ExportSwitch::enabled($this->container->get('config.factory'));` plus the `use` line; same function the product uses. |
| 6 | One commit on top of main 52ea0d90, right subject, product change plus two test fixes, original two trailers verbatim, no .planning file | PARTIAL (WARNING, human decision) | `main` = 52ea0d90 = `HEAD~1`; `git rev-list --count main..HEAD` = 1; subject exact; author Tommy Cox; 15 files, all under `html/`, none `.planning`; `git diff --name-only 6d95e7e2 HEAD` = exactly the two test files; `git status --porcelain -- html/` empty. Co-Authored-By is verbatim. The Claude-Session line is NOT the one on the WIP commits (SgpfU7cjWXZWVbvq7 became UdUJbc2z8JfGAFrYz). The SUMMARY discloses this. See human item. |
| 7 | PackWalkRulesTest still passes (8) | VERIFIED | t2-walk-rules.log: `OK (8 tests, 25 assertions)`. The `runCheck()` match arms are not in the diff. |
| 8 | Fresh-install default stays off | VERIFIED | `config/install/localnodes_platform.settings.yml` line 3: `export_enabled: false`; schema declares it boolean. |

**Score:** 7/8 truths verified (1 needs a human decision on the trailer, not counted as failed because the plan itself names the new id).

### Card "Done means"

| # | Item | Status | Evidence |
|---|------|--------|----------|
| 1 | New test fails on old code, passes with change | VERIFIED for the fail half | old-code.log: `Current response status code is 200, but 404 expected.` at ExportOffByDefaultTest.php:122 (the owner's 404 check on the export pages), `Tests: 1, Assertions: 6, Errors: 1.` Tree restored: `git status --porcelain -- html/` empty, HEAD c590de03. The pass half on the final ref is the orchestrator's final area run (not run here). The test source asserts 404 for the owner who is a site manager on all four export paths, no routes registered (all three names plus any `site-export` path), no menu definition, no link or text on `/admin/config/system`, request refused, worker returns 0 with no job row and no `site-exports` or `.localnodes` folder. |
| 2 | Switch on returns today's behaviour | VERIFIED by source | Same test flips the switch, rebuilds, asserts 200, "Export this site", menu definition, link on the admin page, a queued request and the lock folder. Four existing export tests and ProofRoutesTest set it on. Pass result comes with the final area run. |
| 3 | Area tests rerun, results as printed | Pending (orchestrator) | Out of scope for this check. |

### Threat check (read from the code)

| Path | Switch off result | Evidence |
|------|-------------------|----------|
| `localnodes_platform.site_export`, `.site_export_confirm` (request, download, delete), `localnodes_web3.export_challenge` | Route removed, 404 | `ExportRouteSubscriber::alterRoutes` removes `ExportSwitch::ROUTES` and anything under `/admin/config/system/site-export`, at ALTER priority -1100. grep of all routing.yml under custom modules finds only these three export routes. |
| Menu entry | Gone | `localnodes_platform_menu_links_discovered_alter` drops links whose route is in `ROUTES`; only one such link exists (`links.menu.yml`). |
| Request, download | Refused | `ExportManager::request()` throws, `download()` returns NULL when `!enabled()`; the only callers are the removed form and the challenge controller (route removed). |
| Worker (`localnodes:site-export-process`, called from `docker/worker-loop.sh`) | Prepares nothing | `work()` returns first line when off: no folder, lock or query. `cleanup()` is reachable only from `work()` and the tests. |
| Delete | Not gated in the manager | `delete()` has no switch check but only removes, and is reachable only through the removed form. Informational. |
| Email | Not sent | `SiteExportEmailBuilder` is reached only through `work()` (`notify()`), which returns early. |
| Archives from an earlier "on" | Denied | `localnodes_platform_file_download()` returns -1 for `site-exports` and `.localnodes`. Todo, not in this commit. |
| `drush localnodes:export` and `localnodes:backup` | Not gated | Shell on the server only; stated plainly in CONTEXT, SUMMARY, ExportSwitch docblock and the commit message. |
| Fresh install default | Off | config/install says false; strict `=== TRUE` makes a missing or non-boolean value off. |

No open path to request, prepare or download found. The review (261124-6st-REVIEW.md) reports 0 HIGH.

### Anti-patterns

No TBD, FIXME, XXX, TODO or stub markers in the switch code or the two edited tests. No Drupal update hook, no `drush config:set` in `docker/entrypoint.sh`, nothing under `config/sync/`: CLAUDE.md rules held (the commit touches only `html/` files; `config/install` carries the default).

### Gaps Summary

No goal gap. One human decision: the Claude-Session trailer id differs from the one on the original WIP commits, while the plan's truth says "original trailers verbatim" and its own message block names the new id. Fix if wanted: one `git commit --amend` with the SgpfU7cjWXZWVbvq7 line, before the docs commit. Medium and low review findings (switch-flip rebuild untested, new tests not in a CI group, walk off-branch anchored to literal paths, challenge route only covered against a synthetic collection, case-sensitive prefix and DELETE event) are below HIGH and tracked as pending todos.

Not run, by instruction: phpunit, drush, ddev. The final area run on the final ref (including the pass of ExportOffByDefaultTest on c590de03) is still the orchestrator's. Fingerprint fields (`covered_files`, `covered_digest`) were not written, to leave the ledger and tree untouched.

---

_Verified: 2026-11-24_
_Verifier: Claude (gsd-verifier)_

## Orchestrator resolution (2026-11-24)

- **Trailer:** the new `Claude-Session` line on `c590de03` is deliberate. The commit was rewritten in this session, and the session's attribution rule names this session's line. `Co-Authored-By` is unchanged. Not a gap.
- **Turn-on path, checked on the lane's own site `ln-export-off`:** after `drush cset localnodes_platform.settings export_enabled 1`, `export_enabled` reads back as `bool(true)`, the route is registered (`int(1)`), and anonymous gets 307 (the sign-in redirect). After `cset … 0` it reads `bool(false)`, the route is gone (`int(0)`), and anonymous gets 404. No manual cache rebuild was needed in either direction. The site is left with the switch off.
- **GSD steps changed for this lane:** Step 7 (the STATE.md row) was skipped, because other lanes run at once and the chief reconciles STATE at merge. Step 6.25's scope tool found no commits, because the product commit's subject does not name the quick id, so the reviewer was given the commit's 15 files directly.
