# Quick Task 261124-6st: Export off switch: final review, threat check, squash - Context

**Gathered:** 2026-11-24
**Status:** Ready for planning

No person is in this chat (an Orca worker lane). `.planning/config.json` is `mode: interactive`; where GSD's discuss step would ask, the lane lead decided and recorded the choice with its reason here (lane brief, task_4836ccb9d8c4).

<domain>
## Task Boundary

Branch `export-off`, rebased on local main `52ea0d90` (clean, no planning files on the branch). One WIP commit holds the switch `localnodes_platform.settings:export_enabled` (false on a fresh install), the route subscriber, the menu-link alter, the `ExportManager` gates, `ExportOffByDefaultTest`, `ExportRouteSubscriberTest`, and the existing export tests switched on.

Left: a final review against the card's threat check, proof that the new test fails on main's product code and passes on the branch, one clean commit, and the area tests on the final ref.

Card: `/home/dev/orch/cards/EXPORT-OFF.md`. Pause note: `/home/dev/orch/cards/PAUSED-export-off.txt`.

</domain>

<decisions>
## Implementation Decisions

### Rulings relied on (quoted from `.planning/RULINGS-REGISTER.md` on main)
- H3: "Publish bar: no open HIGH; anything below HIGH becomes a todo; one fix round; the reviewer proposes the fix; tests still gate."
- H30: "Before a card, a ruling or a question to him, search what was already ruled and designed, and cite it in the card; a shortfall against an approved design is a finding."
- H35: "The pause of 11-20 is lifted." Lead's reading: "public slices, releases and deploys keep their own gates (H3, and the export switch before any public slice)."
- X4: "Superseded on 11-20 by the export-off switch plus the copy to read (X3 ...)."
- Card: "Rejected option: deleting the export code, because the scoped version is being fixed on its own branch."

### Turning it on: config or settings.php only, no new environment variable
- The card says a host turns it on "through config or an environment setting". No environment mapping exists (`settings.php` has none for `localnodes_platform.settings`; `docker/` and `scripts/` have none). The supported paths are `drush cset localnodes_platform.settings export_enabled 1` and a `settings.php` override `$config['localnodes_platform.settings']['export_enabled'] = TRUE;`, each followed by a cache rebuild.
- Reason: this switch guards a privacy HIGH. A one-word env flag would make re-enabling the unscoped export easy to do by mistake on the provisioner, and the scoped-export branch flips the default itself when it passes. Reported in the summary as a plain difference from the card's wording, not added.

### Archives made while the switch was on, then switched off
- `work()` returns before `cleanup()`, so archives made earlier stay in `private://site-exports` until the switch is on again. They are not reachable: the routes are gone and `localnodes_platform_file_download()` denies every `site-exports` and `.localnodes` path. A fresh install has none.
- Decision: a todo (below HIGH, per H3), not a change in this commit. Reason: the card's scope is the fresh-install default, and deleting files on a switch flip is a behaviour change that needs its own test.

### `drush localnodes:export` (host shell tool)
- Not gated, as the card and pause note say. Stated plainly in the report; not changed.

### Commit shape
- One product commit (the reworded WIP), then the GSD quick-task docs commit. Nothing touches `.planning/workstreams/v4/STATE.md`: other lanes run at the same time and the chief reconciles STATE at merge (lane brief). GSD's Step 7 (STATE row) is skipped for that reason.

### Two existing tests the switch breaks (found by the research step, not yet run)
- `localnodes_web3` `ProofRoutesTest` (Kernel): it checks that every `ProofRoutes` entry is a built route, `localnodes_web3.export_challenge` included. Decision: turn the switch on in its `setUp()` before the router rebuild, the same way the other export tests already do. Reason: that test is about the proof marks on the routes that exist when the export is on. Whether the route is absent while the switch is off is covered by `ExportRouteSubscriberTest` and `ExportOffByDefaultTest`.
- `localnodes_demo_packs` `PackWalkTest::checkExport()` (Functional) expects 200 for the owner, and `Url::fromRoute()` throws once the route is gone. Decision: make the check follow the switch. With it off (the fresh-site default), the owner and the witness both get 404 on the export paths, given as literal paths, and no job is made. With it on, today's check is unchanged. Reason: the walk checks what a fresh pack site really does. Forcing the switch on would walk a site nobody gets. When the scoped export turns the default on, the walk goes back to today's check without any edit.

### Claude's Discretion
- Whether any further test is needed for the web3 challenge route (decided after reading `ExportRouteSubscriberTest`).

</decisions>

<specifics>
## Specific Ideas

- Threat list to produce: every route, the menu link, every other link, the worker loop, the request/download/work/cleanup methods, the challenge controller, `hook_file_download`, the export email.
- Fails-on-old proof after the rebase: main's product files under the new test, capture the 200-instead-of-404 line, restore, confirm a clean tree.

</specifics>

<canonical_refs>
## Canonical References

- `/home/dev/orch/cards/EXPORT-OFF.md`
- `/home/dev/orch/cards/PAUSED-export-off.txt`
- `.planning/RULINGS-REGISTER.md` rows H3, H30, H35, X3, X4
- `.planning/todos/pending/2026-11-12-export-leaves-out-private-houses.md` lines 41-49

</canonical_refs>
