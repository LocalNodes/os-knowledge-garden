# Quick 261124-6st: Export off switch - threat inventory (read-only)

**Researched:** 2026-11-24. **Scope:** HEAD `6d95e7e2` on `export-off`. **Method:** full greps (no `head`) over `html/modules/custom`, `docker/`, `scripts/`, `html/sites/default/settings.php`; every cited file opened this session. Nothing was run (no phpunit, drush, ddev). `html/themes/custom` does not exist. Paths below are relative to `html/modules/custom/localnodes_platform/` (`LP/`) unless they start with `docker/` or `scripts/`.

## User Constraints (from CONTEXT.md)
Locked: switch is config or settings.php only (no env var); archives made while on stay in `private://site-exports` after a flip off (a todo, not this commit); `drush localnodes:export` stays ungated; one product commit then GSD docs commit; STATE.md untouched. Deferred: deleting files on a switch flip. Discretion: whether a further web3 challenge-route test is needed.

## Threat table (switch OFF)

Switch read: `ExportSwitch::enabled()` is `$config->get(self::CONFIG)->get(self::KEY) === TRUE` (LP/src/Export/ExportSwitch.php:46-49). A missing key or object is off. [VERIFIED: file read]

| # | Surface | file:line | How reached | Status |
|---|---------|-----------|-------------|--------|
| 1 | Route `localnodes_platform.site_export` `/admin/config/system/site-export` | LP/localnodes_platform.routing.yml:59-67 | browser GET | UNREACHABLE: removed by name (`ExportSwitch::ROUTES`) in `ExportRouteSubscriber::alterRoutes` |
| 2 | Route `localnodes_platform.site_export_confirm` `.../confirm/{operation}` (request, download, delete) | routing.yml:68-77 | browser GET/POST of the form | UNREACHABLE: removed by name and by path prefix |
| 3 | Route `localnodes_web3.export_challenge` `.../site-export/challenge` (POST, JSON) | LP/modules/localnodes_web3/localnodes_web3.routing.yml:1-10 | fetch from export-confirmation.js | UNREACHABLE: removed by name (it is in `ROUTES`) and by prefix |
| 4 | Any other route under the path | grep of every `*.routing.yml` and `route_callbacks` in custom: only the three above exist | n/a | none exist; prefix rule (`$path === PATH \|\| str_starts_with($path, PATH . '/')`, ExportRouteSubscriber.php:27-30) is belt-and-braces. A look-alike `/site-exporter` is kept (unit test covers it) |
| 5 | Subscriber ordering | ExportRouteSubscriber.php:49 `RoutingEvents::ALTER => ['onAlterRoutes', -1100]` | route rebuild | Runs last of all ALTER subscribers. Others found: SignatureProofRoutes -1000, HouseEnrollmentRouteSubscriber -1000, RoutePreloader -1024, PathRootsSubscriber -1024 (lowest in core/contrib). `RouteBuilder` dispatches DYNAMIC (line 184), ALTER (189), then only FINISHED (197), so nothing adds routes after ALTER. GATED/UNREACHABLE |
| 6 | Menu link `localnodes_platform.site_export` | LP/localnodes_platform.links.menu.yml:10-14; alter at LP/localnodes_platform.module:818-828 | admin menu / `system.admin_config_system` page | UNREACHABLE: unset in `hook_menu_links_discovered_alter` by route name. Rebuilt on route rebuild (MenuRouterRebuildSubscriber.php:90,116) |
| 7 | Local tasks, actions, contextual links, toolbar, blocks, JS, twig | grep of all `*.yml/*.js/*.twig/*.module/*.php` for `site-export`, `site_export`, `ln-export`: only `site-export.css`, `localnodes-site-export.html.twig`, library `site_export`, `export-confirmation.js` | n/a | UNREACHABLE: assets and a theme hook only. The library and template are attached only by `SiteExportForm` (routes 1-2). No link elsewhere |
| 8 | `Url::fromRoute('localnodes_platform.site_export')` in `SiteExportEmailBuilder::preRender` | LP/src/Plugin/EmailBuilder/SiteExportEmailBuilder.php:45 | `ExportManager::notify()` only (`newTypedEmail('localnodes_export', ...)` is the sole call site) | UNREACHABLE: `notify()` is protected and is called only inside `work()`, which returns first when off. If it ever ran with the route gone, `Url::toString()` throws `RouteNotFoundException` (fail closed, no mail). |
| 9 | `SiteExportForm` (builds links with `Url::fromRoute` at lines 64, 77, 84, 93, 156) | LP/src/Form/SiteExportForm.php | only the two removed routes use it | UNREACHABLE |
| 10 | `ExportManager::request()` | LP/src/Export/ExportManager.php:73-75 | form submit only | GATED by `!$this->enabled()` first; also unreachable via routes |
| 11 | `ExportManager::download()` | ExportManager.php:101-103 | form submit only | GATED by `!$this->enabled()` |
| 12 | `ExportManager::work()` | ExportManager.php:137-140 | `SiteExportProcessCommands::process` | GATED: `if (!$this->enabled()) return;` before folder, lock or query |
| 13 | `ExportManager::delete()` | ExportManager.php:110-119 | form submit only | UNREACHABLE (not gated by `enabled()`; only caller is the removed form). Removes only, never serves bytes |
| 14 | `ExportManager::cleanup()` | ExportManager.php:121-134 | only `work()` | UNREACHABLE (not gated itself; caller is gated) |
| 15 | `current()`, `last()`, `available()`, `files()`, `refusal()`, `read()` | ExportManager.php:42-60, 92-94 | form render, `ExportChallengeController` line 28 | UNREACHABLE: both callers are on removed routes. Read-only |
| 16 | `ExportChallengeController::challenge` | LP/modules/localnodes_web3/src/Controller/ExportChallengeController.php:21 | route 3 | UNREACHABLE. It issues proof text, never an export |
| 17 | Worker | docker/worker-loop.sh:136-138 `run_drush localnodes:site-export-process` | every loop pass | GATED: calls `work()`, which returns at once; no folder created. Runs a no-op drush every pass (cost only) |
| 18 | `hook_cron` / queue workers | `localnodes_platform_queue_info_alter` body (module:~808-816) only rewrites `activity_digest_worker`'s class; no `hook_cron` in the platform module; only `localnodes_web3_cron` (FeeStatusRefresh, modules/localnodes_web3/localnodes_web3.module:340); no `QueueWorker` plugin for export (SiteExportProcessCommands docblock: "separate from HTTP and ordinary cron queues") | cron | UNREACHABLE |
| 19 | `SiteExportCommands` (`drush localnodes:export`, alias `ln-export`) | LP/src/Drush/Commands/SiteExportCommands.php:25-31 | host shell with drush (`defaultDestination()` = `dirname(DRUPAL_ROOT) . '/exports'`, SiteExporter.php:175-177, outside the docroot) | OPEN BY DESIGN, not web-reachable: needs a shell on the server, which already holds the database. Ungated, as the card and ExportSwitch docblock say |
| 20 | `SiteBackupCommands` (`drush localnodes:backup`) calls `SiteExporter::export()` | LP/src/Drush/Commands/SiteBackupCommands.php:96; driven by scripts/backup/nightly-backup.sh:144 via `docker exec` | host cron / shell | same as 19: host-only, destination refused if web-servable (`refuseFolder`). Ungated, not mentioned in the card; worth one plain sentence in the report |
| 21 | `hook_file_download` | LP/localnodes_platform.module:844-846: `if (preg_match('#(?:^\|/)(?:site-exports\|\.localnodes)(?:/\|$)#', $target)) return -1;` | `/system/files/...` | GATED: denies every `site-exports` or `.localnodes` private path. Archives live at `<private>/site-exports/<id>/` (ExportFiles.php:21), refused if private root is inside the docroot (ExportFiles.php:15-19). Independent of the switch, so archives left from an earlier "on" stay denied |
| 22 | Any `public://` landing | grep `public://`: LibraryWriter.php:33,338 and SiteExporter.php:201,714 only READ public files into the archive; archive written to `private://site-exports` or the host destination | n/a | UNREACHABLE: no write to public:// |
| 23 | Disclosure of existence | string `site-export` appears in: DbLogWithoutQuery.php:55 and docker/apache-access-log.sh:33-34 (redact the path in logs), ProofRoutes.php:54 (source constant), CSS/JS/twig (assets) | requires file or log access | Not served over HTTP; the 404 is the stock route-not-found page. The `export_enabled` key is visible only to config readers |

## Config (item 7)
- `localnodes_platform.settings` exists only at LP/config/install/localnodes_platform.settings.yml (content: `export_enabled: false`) and its schema (LP/config/schema/localnodes_platform.schema.yml:82-88, `type: boolean`). No other config/install or optional file, no contrib, no profile defines it. [VERIFIED: grep over html/modules, html/profiles]
- `localnodes_platform.install` has no `export_enabled`/`ExportSwitch` reference (grep). `html/sites/default/settings.php` has no `localnodes_platform.settings` line (grep of `$config[` lines). `config/sync` holds only README.md. Consistent with CONTEXT.
- `Config::save()` casts to the schema (core Config.php:201-211), so `drush cset ... export_enabled 1` stores `true`. A settings.php override of `1` or `'1'` is NOT cast and stays OFF because of the strict `=== TRUE` (fails closed; the docs say `TRUE`).
- Redeploy of an old install: the module is already enabled, so `config/install` does not run, the object is absent, the switch reads off. That is the safe direction.

## Tests (item 6)
- `ExportRouteSubscriberTest` (Unit): builds `localnodes_web3.export_challenge` in the collection at `/admin/config/system/site-export/challenge`, runs `onAlterRoutes` for `FALSE` and `NULL`, asserts only `['system.admin_config_system', 'other.similar_name']` remain; `testOnKeepsThem` asserts 6. Covers the challenge route. [VERIFIED: file read]
- **BROKEN BY THIS CHANGE, not updated in HEAD:**
  1. `Drupal\Tests\localnodes_web3\Kernel\ProofRoutesTest` (modules/localnodes_web3/tests/src/Kernel/ProofRoutesTest.php). Modules include `localnodes_platform` and `localnodes_web3` (lines 41-61); `setUp()` rebuilds the router (line 135); config is not installed in a Kernel test so the switch is off and the challenge route is removed. `ProofRoutes::EXEMPT` still lists `'localnodes_web3.export_challenge'` (ProofRoutes.php:54). Failing methods (by reading, not run): `testEveryRouteIsListed` (line 149 `assertSame([], array_diff($listed, $found), 'Listed routes the router does not have.')`) and `testMarksOnTheBuiltRouter` (line 166 loops `ProofRoutes::EXEMPT` and indexes `$routes[$name]`, undefined key). Fix: in `setUp()` before the rebuild, `$this->config('localnodes_platform.settings')->set('export_enabled', TRUE)->save();` (same one-liner the HEAD commit added to four other tests).
  2. `Drupal\Tests\localnodes_demo_packs\Functional\PackWalkTest::testWalk` (localnodes_demo_packs/tests/src/Functional/PackWalkTest.php). `checkExport()` (line 487) does `drupalGet(Url::fromRoute('localnodes_platform.site_export'))` and records "the owner gets $status" unless 200. Walk files with an `export` check: tests/fixtures/expect/lanternrow/walk.yml and smoke/walk.yml, so the `lanternrow` and `smoke` data sets fail. Fix: enable the switch in that test's setUp, or turn the check into "404 for the owner" (a product call for the lane lead). `PackWalkChecksTest` (Unit) is string-only and unaffected.
- Not affected (use `SiteExporter` or `ExportManager` stubs without the gates): `SiteExportTest`, `BackupCommandTest`, `LibraryWriterTest`, Unit `ExportSpaceTest`, `ExportEstimateTest`, `ExportNoticeRetryTest`, `ExportScreenTest`, `ExportFilesTest`, `ExportStreamTest`, `ExportLogTest`, `ExportSignatureIdentityTest`; `scripts/tests/worker-loop.test.sh` (counts the drush call only); `tests/export/signature-confirmation.test.ts` (reads the JS file only).

## OPEN items
| Rank | Item | Reason |
|------|------|--------|
| HIGH (test gate, not a leak) | `ProofRoutesTest` fails with the challenge route absent (above) | The area run goes red; one line fixes it. No product path is open |
| HIGH (test gate, not a leak) | `PackWalkTest::testWalk[lanternrow, smoke]` expects 200 on the export routes | Red under the Functional suite (`phase22_functional`); needs a lead's choice: switch on in test vs assert 404 |
| LOW | `drush localnodes:export` and `localnodes:backup` ungated | Host shell only; recorded decision |
| LOW | Archives from an earlier "on" persist in `private://site-exports` while off | Denied by `hook_file_download`, no route; recorded todo |
| LOW | `worker-loop.sh` runs a no-op drush each pass when off | Cost only, no data touched |
| LOW | settings.php override must be boolean `TRUE` (`1` or `'1'` stays off) | Fails closed; the ExportSwitch docblock already says `TRUE` |
| LOW | `ExportManager::delete()` and `cleanup()` carry no `enabled()` gate | Callers are gated or removed; add a gate only if a future caller appears |

No open path to request, prepare, list, download, or learn of the export over HTTP was found with the switch off.

## Test classes the area run should include
Paths under `html/modules/custom/localnodes_platform/` unless noted; run with `--group localnodes_platform --filter` or by path:
- `tests/src/Unit/Export` (whole dir; includes `ExportRouteSubscriberTest`)
- `tests/src/Kernel/Export` (`SiteExportButtonTest`, `ExportWithoutTableTest`, `ExportSignatureConfirmationTest`, `SiteExportMailTest`)
- `tests/src/Functional/ExportOffByDefaultTest`
- `tests/src/Kernel/SiteExportTest`, `tests/src/Kernel/BackupCommandTest`, `tests/src/Kernel/LibraryWriterTest`
- `modules/localnodes_web3/tests/src/Kernel/ProofRoutesTest` (after the fix), plus `SignatureSessionTest` and `EmailLinkTest` in the same dir (they rebuild the router with both modules on; they do not name the challenge route)
- `html/modules/custom/localnodes_demo_packs/tests/src/Functional/PackWalkTest` (after the fix) and `tests/src/Unit/PackWalkChecksTest`
- `bash scripts/tests/worker-loop.test.sh`

## Assumptions Log
| # | Claim | Risk if wrong |
|---|-------|---------------|
| A1 | The two test failures above come from reading the tests, not from a run [ASSUMED until run] | If `ProofRoutesTest` installs the config some way I missed, it passes; I found no `installConfig` in the file |
| A2 | ExportRouteSubscriber's `@router.builder` dependency causes no container cycle | Covered by the HEAD Functional test passing; not re-run here |
