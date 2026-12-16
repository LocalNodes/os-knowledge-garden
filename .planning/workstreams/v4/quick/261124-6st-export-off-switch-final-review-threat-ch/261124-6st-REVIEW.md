---
phase: 261124-6st-export-off-switch
reviewed: 2026-11-24T00:00:00Z
depth: quick
files_reviewed: 15
files_reviewed_list:
  - html/modules/custom/localnodes_demo_packs/tests/src/Functional/PackWalkTest.php
  - html/modules/custom/localnodes_platform/config/install/localnodes_platform.settings.yml
  - html/modules/custom/localnodes_platform/config/schema/localnodes_platform.schema.yml
  - html/modules/custom/localnodes_platform/localnodes_platform.module
  - html/modules/custom/localnodes_platform/localnodes_platform.services.yml
  - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/ProofRoutesTest.php
  - html/modules/custom/localnodes_platform/src/Export/ExportManager.php
  - html/modules/custom/localnodes_platform/src/Export/ExportSwitch.php
  - html/modules/custom/localnodes_platform/src/Routing/ExportRouteSubscriber.php
  - html/modules/custom/localnodes_platform/tests/src/Functional/ExportOffByDefaultTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/Export/ExportSignatureConfirmationTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/Export/ExportWithoutTableTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/Export/SiteExportButtonTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/Export/SiteExportMailTest.php
  - html/modules/custom/localnodes_platform/tests/src/Unit/Export/ExportRouteSubscriberTest.php
findings:
  high: 0
  medium: 2
  low: 4
  total: 6
status: issues_found
---

# Quick 261124-6st: Export off switch, final review

**Reviewed:** 2026-11-24. **Diff:** `git show main..HEAD` (c590de03). **Method:** read the whole diff and the code it touches (ExportManager, SiteExportForm, ExportFiles, ExportAccess, ExportChallengeController, core RouteBuilder, ConfigCrudEvent, MenuRouterRebuildSubscriber, KernelTestBase route provider). I ran nothing (no phpunit, no drush), so test behaviour below comes from reading the code.

## Summary

No open path to request, prepare, download or discover the export over HTTP was found with the switch off, and no broken test gate (HIGH). I re-checked the threats in 261124-6st-RESEARCH.md and found nothing it missed that opens an access path.

Checked and sound:

- **Route removal.** Removal happens in `RoutingEvents::ALTER` at -1100. In core, `RouteBuilder::rebuild()` dispatches only FINISHED after ALTER, so nothing re-adds a route. The only other low-priority ALTER listener in core is `RoutePreloader` at -1024. The export routes are admin routes, and missing names are ignored by the route provider anyway.
- **Runtime gates.** `ExportManager::request()`, `download()` and `work()` check the switch themselves. In the window between flipping the switch and the router rebuild, the form's `submitForm()` catches `\Throwable`, so the owner gets a message, not a 500.
- **Default and missing config.** `enabled()` is a strict `=== TRUE`, so a missing object (a redeployed old install) or a non-boolean override fails closed. The schema casts `drush cset ... 1` to `true`.
- **Container dependencies.** `@router.builder` is `lazy: true` and event subscribers are lazy by service id. `config.factory` is already built when a config event fires. I found no container cycle.
- **Kernel tests.** The updated Kernel tests rebuild the route table after the config save. `KernelTestBase` swaps in an on-demand rebuild route provider, which picks the switch up lazily. `SiteExportMailTest` rebuilds explicitly.
- **ExportOffByDefaultTest.** The worker assertion is not vacuous: an ungated `work()` would call `root(TRUE)` and create `private/site-exports`, which the test asserts does not exist. The off-state 404 and "no menu entry" assertions are anchored by the on-state 200 and `linkByHrefExists` assertions in the same test. Without those, a 403 on `/admin/config/system` would have passed them vacuously.

## MEDIUM

### M-01: Nothing tests that changing the switch rebuilds the routes and the menu

**Files:** `html/modules/custom/localnodes_platform/src/Routing/ExportRouteSubscriber.php:41-45`, `tests/src/Functional/ExportOffByDefaultTest.php` (the `set(...)->save(); rebuildAll()` pair), `tests/src/Unit/Export/ExportRouteSubscriberTest.php`

`onConfigSave()` is the only code that makes a change of the switch take effect without a manual `drush cr`. No test covers it:

- The Unit test never calls it.
- The Functional test calls `rebuildAll()` by hand right after the save, so it passes whether or not `onConfigSave()` works.
- Only the off-to-on direction is exercised. Nothing tests on-to-off, which is the privacy-critical one. A stale route or menu link after a switch-off would go unnoticed.

Mechanism worth knowing: `RouteBuilder::setRebuildNeeded()` sets only an in-memory flag, and `destruct()` (on `needs_destruction`) acts on it at the end of the process (core `RouteBuilder.php` lines 208-224). Whether a `drush cset` process runs that destructor depends on Drush terminating the kernel, which I did not verify. The documented procedure ("then rebuild caches") covers it, and the runtime gates in ExportManager stop request, download and worker in the meantime. So this is a test gap and a weak automatic path, not an open door.

**Fix:**
- In the Functional test, drop the manual `rebuildAll()` in one flip. Save the switch, then make a request in the same test process (for example `$this->container->get('router.builder')->rebuildIfNeeded()` after the save), and assert the route and menu entry changed.
- Add the reverse flip (on, then off, then 404 and no menu entry).
- Add a Unit test that builds a `ConfigCrudEvent` with a changed and an unchanged `export_enabled` and asserts `setRebuildNeeded()` is called once and zero times.

### M-02: None of the new tests is wired into any CI job

**Files:** `scripts/ci/phase22-evals.sh:82,94`, `.github/workflows/*.yml`, the new test classes

`phase22-evals.sh` runs `localnodes_platform/tests` with `--group phase22`. The new tests carry only `@group localnodes_platform` (`ExportRouteSubscriberTest`, the Kernel tests) or `@group localnodes_platform` plus `phase22_functional`. The same script excludes `phase22_functional`, and no workflow under `.github/workflows` mentions phpunit, `ExportOffByDefaultTest` or `ProofRoutesTest` (grep found none).

So the privacy switch has no automatic regression gate. It runs only when someone launches `scripts/run-phpunit.sh` by hand. `MessagesOffByDefaultTest` has the same convention, so this may be an accepted state. For a privacy switch it is still worth a deliberate decision.

**Fix:** put the Unit test and `ExportOffByDefaultTest` in a group a job actually runs (or add a job that runs `--group localnodes_platform`). Or record in the card that these are manual-run only.

## LOW

### L-01: PackWalkTest's off branch is anchored to nothing

**File:** `html/modules/custom/localnodes_demo_packs/tests/src/Functional/PackWalkTest.php:496-505` (`$offPaths`) and `$on` at line 496

The walk never turns the switch on, so the `$on` branch (route URLs, 200 and 403 checks) never runs in practice. The off branch asserts 404 on two hard-coded paths. If the export routes were renamed or moved, those paths would return 404 and the walk would stay green, and the owner and witness checks would say nothing about the real routes. `ExportOffByDefaultTest` does anchor the path (it asserts 200 once on), so the overall gate is not vacuous. The walk's own claim is.

**Fix:** derive `$offPaths` from the route definitions (`\Drupal::service('router.route_provider')` is empty when off, so read the YAML or use `ExportSwitch::PATH`). Or add one walk variant with the switch on.

### L-02: ExportOffByDefaultTest accepts any RuntimeException, and its `PAGES` method column is unused

**File:** `tests/src/Functional/ExportOffByDefaultTest.php` (`catch (\RuntimeException) {}`; `private const PAGES`, `foreach (self::PAGES as [, $path])`)

`request()` throws `RuntimeException` for the switch, the access check, `refusal()` (private_message module) and storage errors. The off-state assertion would also pass if the request were refused for one of the other reasons. The on-state `queued` assertion makes a persistent false pass unlikely. Asserting `getMessage()` (`'Export is unavailable.'`) would pin the cause. `PAGES` stores a method per page that is never read (`[, $path]`), and there is no POST case.

**Fix:** assert the message. Drop the method column, or send the POST pages with `drupalGet`-like helpers.

### L-03: The wallet challenge route is only covered against a synthetic collection

**Files:** `tests/src/Unit/Export/ExportRouteSubscriberTest.php`, `tests/src/Functional/ExportOffByDefaultTest.php` (`assertNoExportRoutes`)

The Functional test installs without `localnodes_web3`, so `localnodes_web3.export_challenge` is checked there only as "not registered", which is trivially true. The Unit test uses a hand-built `RouteCollection`. No test builds the real router with both modules and the switch off and asserts the challenge route is gone. `ProofRoutesTest` runs with the switch on only. The code looks correct (the route is in `ROUTES` and under `PATH`), and `SignatureProofRoutes` at -1000 runs before the removal at -1100. The ordering is untested, though.

**Fix:** a small Kernel test with both modules and the switch off. Rebuild, then assert `getRoutesByNames(['localnodes_web3.export_challenge'])` is empty. Optionally assert the subscriber priority.

### L-04: Path-prefix rule and the config DELETE event

**File:** `src/Routing/ExportRouteSubscriber.php:27-30,41-45`

- The prefix match is case-sensitive, but Drupal paths match case-insensitively. A route registered by another module as `/Admin/Config/System/Site-Export/x` would not be caught by the prefix rule. Only a hypothetical future route is affected, because the three current routes go by name.
- `onConfigSave()` handles SAVE only. Deleting the `localnodes_platform.settings` object turns the export off through `enabled()`, but no rebuild is flagged, so the page and menu entry stay until `drush cr`. The runtime gates still hold.

**Fix:** compare with `strcasecmp`/`stripos` (or `strtolower` both sides), and subscribe to `ConfigEvents::DELETE` with the same `setRebuildNeeded()` call. Neither is urgent.

---

_Reviewed: 2026-11-24_
_Reviewer: Claude (gsd-code-reviewer)_
_Depth: quick_
