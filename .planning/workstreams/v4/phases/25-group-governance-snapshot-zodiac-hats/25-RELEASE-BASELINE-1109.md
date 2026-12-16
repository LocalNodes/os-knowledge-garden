# Phase 25 release record (25-28)

**Baseline, superseded at the publish step.** This record was written on 2026-11-09 by the 25-28 Task 1 executor on desktop-dev, at the HEADs below. The orchestrator's release order (25-28-PLAN.md, last addendum, 2026-11-08) puts the only publish at step 5. Before that come relayer fix A, tighter safe_governance constraints, 25-29(i) with fix B, and the SSA 1.0.0-alpha2 and GT 1.0.0-alpha3 tags. This file is regenerated at the HEADs frozen for that step. Until then, nothing here is a publish candidate.

Nothing in this file has left desktop-dev. Nothing was pushed, tagged, created, opened as a PR, or merged. The ls-remote checks before and after are under "Remotes".

## Open blockers

The orchestrator rules on these first. None was fixed in this task.

1. **Relayer spend cap (Codex H3): both defects confirmed.** A scratch test, not committed, ran against the relayer sources at `5930f6bd37490664ba7793d90a9c8d1cf25bd8d4` with an in-memory database and a stubbed chain (`node --test`, 2 of 2 reproduced):
   - **H3a confirmed.** Day cap 1,000 wei. A send with gas 10 and maxFeePerGas 100 reserves 1,000 wei. After 12 blocks, `tick()` re-broadcasts it with fees raised by 9/8 (queue.js `bumpFee`, `rebroadcast`). The replacement's maximum cost is **1,130 wei**, but the ledger still holds **1,000**. No re-check is made against the cap. Three bumps allow about 1.42 times the reservation.
   - **H3b confirmed.** `getBlockNumber()` throws after `sendTransaction()` is accepted (queue.js `sendNext`). `enqueue` rejects, and the pipeline's catch calls `cap.release()` (sends/pipeline.js, and the same pattern in sends/safeExec.js). Result: **1 broadcast accepted, 0 wei reserved, 0 pending rows**, and the caller gets a 502. Restart reconciliation can't find that send.
   - Fix A is pending. Another agent is working on it in repos/gas-sponsor-relayer, so this task did not touch that repo. The relayer HEAD and its unit-suite count below are from before fix A.
2. **Dependency cycle (Codex H1): confirmed.**
   - safe_governance's composer.json requires `drupal/safe_smart_accounts: *` and `drupal/gas_sponsor: *`, both wildcards. group_treasury appears only in require-dev, also as `*`.
   - A composer dry run in a scratch copy of fresh3's composer.json and composer.lock resolved without complaint. It used path repositories for the two lane repos as `1.0.x-dev`, `--no-plugins --no-scripts`, and `--ignore-platform-req=ext-zip` (the host's PHP has no zip; scratch only). The run reported "Lock file operations: 2 installs, 0 updates, 0 removals": it locked `drupal/gas_sponsor (1.0.x-dev)` and `drupal/safe_governance (1.0.x-dev)` next to the lock's **`drupal/safe_smart_accounts (1.0.0-alpha1)`** and **`drupal/group_treasury (1.0.0-alpha2)`**.
   - Those releases lack what safe_governance calls. drupal.org's SSA 1.0.x is `4a3ee3f7b78e993d5d162873be82df450c57e555` (= tag 1.0.0-alpha1). It has no `verifySafeMessage()`, no `ReceiptVerifier::event()`, no `createNonceFiller()`, and no class `Abi\Erc`. drupal.org's GT 1.0.x is `07b9e5be51fb5079c782e5f49da6a2d55b30d0cc` (= 1.0.0-alpha2), with no public `assets()`.
   - gas_sponsor: by a static check, every SSA class and static method it uses exists in alpha1. No suite was run against alpha1.
   - So an image built now would install safe_governance without error and fail at run time. Release order steps 2 and 4 address this.
3. **The root test needs the gitignored module (Codex M5): confirmed.** In the dry-run tree, where repos/ doesn't exist, `vitest run tests/web3` gives **Test Files 1 failed | 6 skipped (7); Tests 8 failed | 146 skipped (154)**.
   - The 8 failures are all in tests/web3/governance-setup-form.test.ts (25-17, `e3e18319`). They fail, they don't skip, starting with "has the module JavaScript (fails, never skips, when it is missing)".
   - The other 146 skip, because their module JS lives in repos/.
   - GitHub CI with this file would go red. The HOLD list's preferred fix is to move it into safe_governance's own tests/js, as 25-18 did.
4. **Arbitrator license record missing.** repos/safe_governance/resources/SOURCES.md line 29 still says "License: not yet recorded".
   - A read-only check of the pinned source (RealityETH/reality-eth-monorepo at `40b9886afdf7c0a3d755c6ed2738ce3f1c5bc632`) finds `packages/contracts/package.json` with `"license": "GPL-3.0"` and `Arbitrator.sol` with `SPDX-License-Identifier: GPL-3.0-only`. There is no LICENSE file at the repo root.
   - **New point for the ruling:** drupal.org hosts only GPL-2.0-or-later code. A GPL-3.0-only bytecode file in a drupal.org project repo may not meet that policy. This is a legal call, not settled here.
5. **phpcs and phpstan are not clean on SSA and GT** (both pre-existing; neither repo is published in this step).
   - SSA 25-governance-requests: phpcs (Drupal, DrupalPractice) 399 errors and 235 warnings. phpstan level 6 (a scratch config with no ignores, since SSA has no phpstan.neon): 754 errors (464 missingType.iterableValue, 87 method.notFound, 55 argument.type; 354 in src and module files, 400 in tests).
   - GT 25-governance-requests: phpcs 51 errors and 47 warnings; phpstan 324 errors (141 iterableValue, 75 method.notFound).
   - These gate SSA alpha2 and GT alpha3 only if the orchestrator wants drupal.org CI clean. safe_governance, gas_sponsor and localnodes_web3 are clean.

6. **The governance a11y run is not green on the full run: 71 of 72.** The V4 safety-check state's expected text is clock-dependent (see the suite table). When the 30-minute check window crosses midnight, the shipped line names the date, and the lane spec's regex rejects it. The shipped wording may also be checked against 25-UI-SPEC. The fix is in the lane test (tests/a11y/helpers/governance-states.ts line 237) or the spec, not done here.

**Covered:** Codex H4 (the seed secret in the judge step) is fixed by the 25-27 Q1 (b) change below. The judge workflow now passes its amended check.

**Findings (not blockers):**
- The hub's SSA `1.0.x` (`9cb8e8128668c6ace74afc6790ba39c997e25775`) is stale. It is an ancestor of drupal.org's `4a3ee3f`. Nothing in this task depends on it.
- The GitHub repo LocalNodes/gas-sponsor-relayer is **public** and empty.

## HEADs at this baseline

Module clones are under the lane's repos/. Each was clean (`git status --short` empty), and each equals its hub branch (`git ls-remote` of the hub, read-only).

| Repo | HEAD (full) | Branch | Commits | Against drupal.org |
|---|---|---|---|---|
| safe_governance | af4c27a39f58cb459222bc96c6ede386ae85b9ac | 1.0.x | 122 | project empty (no refs) |
| gas_sponsor | 019203e3f0c3349066c5c2a13b3670806d1b601b | 1.0.x | 15 | project empty (no refs) |
| gas-sponsor-relayer | 5930f6bd37490664ba7793d90a9c8d1cf25bd8d4 | main | 38 | GitHub repo empty; **pre-fix-A** |
| safe_smart_accounts | 5c6201d81c88cca8c10ccccc5c69430e70088199 | 25-governance-requests | | 25 ahead of drupal.org 1.0.x `4a3ee3f`, 0 behind (fast-forward) |
| group_treasury | 5067420dc455b981d40aeca1cf3d53cc77d90d26 | 25-governance-requests | | 6 ahead of drupal.org 1.0.x `07b9e5b`, 0 behind (fast-forward) |
| fresh3 (lane main) | eed308247c46532792fc1172c7eeacb6ada94c02 | main | | the lane after the orchestrator's rebase and docs commits |
| fresh3 (hub main) | 92b846c15b25fa9abff03c82f0bf37aa76292c41 | main | | carries the four 25-28 commits; the lane adds docs only (cf54a677, eed30824) |

SSA and GT are recorded but **not published in this step**. They ship as SSA 1.0.0-alpha2 and GT 1.0.0-alpha3 after 25-29(i).

## The two fresh3 changes (test-first, committed by path, held)

| Change | RED | GREEN | Check |
|---|---|---|---|
| 25-27 Q1 (b): SYNPRESS_SEED_PHRASE only in the wallet cache-build step's env; dropped from the judge step; header comment and tests/e2e-live/README.md say so | `59b7e28e0ca4f748cf91dc1299c14a962d5af18f` (25-27-PLAN.md's YAML verify requires exactly one step env, the one running `cache:governance`, and `secrets.SYNPRESS_SEED_PHRASE` once in the file, as 21-46; TM-143's row amended; it printed "seed steps" on the old workflow) | `fd977061c2a293476c15038f670ade00598950cc` | YAML verify: "workflow ok"; three planted breaks (seed removed from cache, seed in the seed step, seed under another name in the judge step) each print "seed steps"; 21-46 `workflow-check.sh`: OK, 16 of 16 mutations caught, action ages OK. Note: 21-46's script checks the nightly and governance-smoke only; the amended 25-27 verify is the judge workflow's own check |
| 25-27 Q3 (a): localnodes_web3 depends on `safe_governance:safe_governance_group` | `1ecdeeee27e7b6c67a4ba6e7497c0735f7a9598a` (Unit ModuleDependenciesTest reads the .info.yml; 2 failures before) | `8da330f6ad4b34d44240877fcb73dad077acaab4` | ModuleDependenciesTest OK (2 tests, 7 assertions); lane fresh3-p25: `drush cr`, `drush en localnodes_web3` ("Already installed"); the extension list has no cycle, and installs safe_governance_group (sort -621) before localnodes_web3 (sort -690). No reinstall (it would have wiped the a11y fixtures) |

The orchestrator rebased the lane onto hub main after these were committed. The SHAs above are the ones after the rebase. Before it, they were 031faccf…, f4f865ff…, d9980525… and 1cb386cb…, with the same diffs. Both changes are on the HOLD list: Q1 goes with the 25-27 judge commits, Q3 with the safe_governance gates.

## Suites at these HEADs

PHPUnit ran as `DDEV_NETWORK=ddev-fresh3-p25_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/<name>` from the lane root (sidecar mode; none of these repos has Functional tests). phpcs means `--standard=Drupal,DrupalPractice --extensions=php,module,inc,install,yml,twig,js`, and phpstan means level 6, both in the lane web container. Raw output is in the executor's scratchpad (p25-28/).

| Suite | Result |
|---|---|
| safe_governance PHPUnit (with safe_governance_group) | **OK, 620 tests, 17,768 assertions** |
| gas_sponsor PHPUnit | **OK, 78 tests, 820 assertions** |
| safe_smart_accounts PHPUnit (25-governance-requests) | **OK, 840 tests, 12,750 assertions** (15 min 43 s) |
| group_treasury PHPUnit (25-governance-requests) | **OK, 238 tests, 8,649 assertions** (10 min 03 s) |
| localnodes_web3 PHPUnit | **OK, 27 tests, 432 assertions** (25 before + 2 new), run at `1cb386cb`, the pre-rebase twin of `8da330f6`. The rebase to `eed30824` brought only scripts/tokens and .github/workflows/design-tokens.yml, which none of these suites touch |
| safe_governance node tests (`node --test repos/safe_governance/tests/js/*.test.mjs`) | **69 of 69 pass** |
| group_treasury node tests | **19 of 19 pass** |
| gas_sponsor, SSA node tests | none exist (no tests/js); SSA's JS is covered by fresh3's vitest |
| Guards: GuardTest, RouteMethodsGuardTest, NoMockNoLiteralTest (`--filter` over each repo's tests/src/Unit) | safe_governance **OK (9 tests)**; gas_sponsor **OK (6)**; SSA **OK (4)**; GT **OK (2)** |
| scripts/ci/check-web3-gates.sh | **clean** |
| phpcs | safe_governance, gas_sponsor, localnodes_web3: **clean** (no output). SSA and GT: **not clean**, blocker 5 |
| phpstan level 6 | safe_governance and gas_sponsor (each with its own phpstan.neon): **No errors**. SSA and GT: **not clean**, blocker 5 |
| Relayer unit (`npm --prefix repos/gas-sponsor-relayer test`) | **163 of 163 pass** at `5930f6b`, clean tree, run before fix A started. Not re-run, because the tree is moving. Superseded by fix A |
| Relayer fork tests (`test:fork`) | **not run**: there is no anvil on desktop-dev, and a fork URL needs .env.fork, which this lane may not read |
| fresh3 vitest web3 (the lane's own node_modules, `vitest run tests/web3`) | **7 files, 154 of 154 pass** (with repos/ present; run at `1cb386cb`, as above) |
| Governance a11y Playwright (`LN_BROWSER_CHANNEL=chromium LN_BASE_URL=https://fresh3-p25.ddev.site npx --no-install playwright test -c tests/a11y/playwright.config.ts -g governance`) | **71 passed, 1 failed** (3.6 min, run 2026-11-08 23:58 to 2026-11-09 00:02 MST). The failure is V4 safety-check: its expectation `/Anyone can check the result until \d{1,2}:\d{2} [AP]M [A-Z]{2,4}\./` assumes the deadline is the same day. The run crossed midnight, so the page read "…until Nov 9, 12:28 AM MST. …". Re-running that one state at 00:02 MST: **1 passed**. "server-side AI calls during the run: []". Blocker 6. The run rewrote 67 a11y evidence files with new timestamps; they were restored to their committed state |

## Remotes

The hub is never a publish target. Every target is named by URL. No remote was added to any repo config. The read-only fetches (no remote added) were:
- fresh3 `refs/remotes/github/main` = `80e0d6a7ad326f93a588a4aafdf7a5f308dfb629` (#61);
- SSA `refs/remotes/drupal/1.0.x` = `4a3ee3f7b78e993d5d162873be82df450c57e555`;
- GT `refs/remotes/drupal/1.0.x` = `07b9e5be51fb5079c782e5f49da6a2d55b30d0cc`.

`git ls-remote` before (2026-11-09T06:42:16Z) and after (2026-11-09T07:22:47Z; the full ls-remote output, minus the timestamp line, is byte-identical to before):

| Target URL | Before | After |
|---|---|---|
| https://git.drupalcode.org/project/safe_governance.git | no refs (exit 0) | no refs (unchanged) |
| https://git.drupalcode.org/project/gas_sponsor.git | no refs (exit 0) | no refs (unchanged) |
| https://github.com/LocalNodes/gas-sponsor-relayer.git | no refs (exit 0) | no refs (unchanged) |
| https://github.com/LocalNodes/os-knowledge-garden.git | main `80e0d6a7ad326f93a588a4aafdf7a5f308dfb629`; no `build/25-*` branch | main `80e0d6a7ad326f93a588a4aafdf7a5f308dfb629`; no `build/25-*` branch (unchanged) |
| https://git.drupalcode.org/project/safe_smart_accounts.git | 1.0.x `4a3ee3f7b78e993d5d162873be82df450c57e555`; tag 1.0.0-alpha1 only | unchanged |
| https://git.drupalcode.org/project/group_treasury.git | 1.0.x `07b9e5be51fb5079c782e5f49da6a2d55b30d0cc`; tags 1.0.0-alpha1 and 1.0.0-alpha2 | unchanged |
| ghcr.io/localnodes/gas-sponsor-relayer (`docker manifest inspect …:latest`; `gh api /orgs/LocalNodes/packages/container/gas-sponsor-relayer`) | "denied"; 404 "Package not found." | "denied"; 404 "Package not found." (unchanged) |

## Name checks (route a)

These are read-only GETs. Under route a, Tom created the projects already (TA-5), so the check is "exists, owned by Tom, and empty", not "free".

| Name | Project page | Release history (`updates.drupal.org/release-history/<name>/current`) | Git |
|---|---|---|---|
| safe_governance | https://www.drupal.org/project/safe_governance: 200, title "Safe Governance", created by proofoftom | 200, `<error>No release history was found for the requested project (safe_governance).</error>` | empty |
| gas_sponsor | https://www.drupal.org/project/gas_sponsor: 200, title "Gas Sponsor", created by proofoftom | 200, `<error>No release history was found for the requested project (gas_sponsor).</error>` | empty |
| LocalNodes/gas-sponsor-relayer | `gh repo view`: isEmpty true, visibility PUBLIC, created 2026-11-08T02:53:22Z | n/a | empty |

packages.drupal.org has no metadata for drupal/safe_governance yet: `p2/drupal/safe_governance~dev.json` returns 404.

## HOLD list dispositions (at the publish step, under the new release order)

"Released at step N" means the condition becomes true at that step of the release order.

| HOLD item | fresh3 commits | Condition | Disposition |
|---|---|---|---|
| 25-09 relayer service in compose, provisioning | 5f3677fd, e8289a37 | relayer image published and pinned by digest | released after step 5, once the digest is pinned (`docker manifest inspect` first) |
| 25-10 localnodes_web3 depends on gas_sponsor; LOW_BALANCE pass-through | 027d08e9, a2cc1de3, e36a719a | gas_sponsor in the production image | released at step 6, when fresh3's composer requires gas_sponsor. a2cc1de3 and 4655bd63 edit the same info.yml, so they travel together |
| 25-11 network defaults; depends on safe_governance | 7cae4e55, 4655bd63 | safe_governance in the production image | released at step 6 |
| 25-14 calls to R1 to R3 | none yet | SSA alpha2 tagged and lock bumped | step 4 |
| 25-15 sponsored_execution default; vitest | 3abd04d3, 5cb13d55, a49b5299 | SSA alpha2 tagged and lock bumped | released at step 4 |
| 25-17 governance-setup-form.test.ts | e3e18319 | must fail, not skip, without repos/ (it does); CI has no repos/ | **still blocked** (blocker 3) |
| 25-18 setup-approve test, add then remove | 5e3ff6e9 with 509b92d4 | same push or neither | net zero; travel together |
| 25-21 platform_name in localnodes_web3_install() | (in 25-21's commits) | safe_governance in the image | step 6 |
| 25-25 mail footer | 4449bbb8, 85c05fde | safe_governance in the image | step 6 |
| 25-26 name_network | 47a238c7, 9f946077 | safe_governance ≥ 977017e in the image | step 6 (af4c27a contains 977017e) |
| 25-27 judge | eefddd66, be2b3301, 0bb08d01, a1425c05, 7b99a71d | this plan, after TA-6 go | released with the publish set; the run itself is step 7 |
| 25-28 Q1 seed | 59b7e28e (plan doc), fd977061 | with 25-27 | as 25-27 |
| 25-28 Q3 Votes tab dependency | 1ecdeeee, 8da330f6 | safe_governance gates | step 6 |

Pre-publish module notes from the HOLD list, still open:
- SSA's composer.json has no `drupal/gas_sponsor` in require-dev (needed for drupal.org CI phpstan); SSA alpha2 work.
- safe_governance's composer.json still uses wildcards (blocker 2; release order step 2).
- The SOURCES.md license line (blocker 4).
- The relayer `community` field on GET /status ships in the same image release as gas_sponsor's drupal.org release. It is in `5930f6b`'s lineage (25-18).

## Route steps (route a), for the orchestrator to carry out at step 5

The executor does none of these. Each is named by URL, and nothing goes to the hub as a target.

1. Re-run this record at the frozen HEADs (after fix A, step 2, 25-29(i), and step 4), with Codex and Argon both passing on the publish set.
2. Push gas_sponsor first, because safe_governance requires it:
   `git -C repos/gas_sponsor push git@git.drupal.org:project/gas_sponsor.git <frozen sha>:refs/heads/1.0.x`. No tag.
3. Push safe_governance:
   `git -C repos/safe_governance push git@git.drupal.org:project/safe_governance.git <frozen sha>:refs/heads/1.0.x`. No tag.
4. On each project, check `updates.drupal.org/release-history/<name>/current` for a `1.0.x-dev` release. If none appears, a development release node has to be created on drupal.org (likely Tom's, as project owner) before packages.drupal.org serves `1.0.x-dev`. **This is an open question, not asserted here.**
5. Push the relayer:
   `git -C repos/gas-sponsor-relayer push https://github.com/LocalNodes/gas-sponsor-relayer.git <frozen sha>:refs/heads/main`.
6. Build the relayer image from that commit (its Dockerfile pins the base by digest and runs `npm ci --ignore-scripts`). Push it to `ghcr.io/localnodes/gas-sponsor-relayer:<relayer sha>`, read the digest, and `docker manifest inspect ghcr.io/localnodes/gas-sponsor-relayer@sha256:<digest>`.
7. Verify every remote with `git ls-remote` (and the GHCR manifest), and record the results here.
8. Then step 6, the fresh3 PR:
   - composer.json requires `drupal/safe_governance` and `drupal/gas_sponsor` as `1.0.x-dev` from packages.drupal.org, with SSA ≥ alpha2 and GT ≥ alpha3;
   - the lock moves lock-only, with `--no-plugins`, after a dry run; that commit holds only composer.json and composer.lock;
   - docker-compose.yaml's relayer image is pinned by the digest;
   - the PR is cut from GitHub's main by URL, reviewed, and merged with `--match-head-commit`.

## fresh3 PR dry run

**Method.** The cherry-pick route failed. Onto `refs/remotes/github/main`, 29 of the 55 Phase 25 code commits applied; 26 conflicted. GitHub main has 25-03 only as #56's squash, and Phase 22.1 and 23 work sits between the commits. So the dry run used 21-31's method:
1. Fetch GitHub main by URL into `refs/remotes/github/main` (`80e0d6a`).
2. `git worktree add --no-track -b build/25-release-dryrun <scratchpad>/os-knowledge-garden-25-release refs/remotes/github/main`.
3. `git read-tree -u --reset eed308247c46532792fc1172c7eeacb6ada94c02` (lane HEAD).
4. `git rm -r .planning`.
5. `git checkout refs/remotes/github/main -- docs/planning-archive`.

Nothing was committed. The worktree and the branch were removed afterwards (`git worktree list` shows only the lane).

**Validation in that tree.**
- composer validate: valid (`composer validate --no-check-publish --no-plugins`, exit 0). The only warnings are the existing exact pins (gemini_provider, ai_vdb_provider_qdrant, siwe_login, ai_provider_openrouter). composer.json does not yet require safe_governance or gas_sponsor: that is release order step 6.
- `docker compose -f docker-compose.yaml config --quiet`: exit 0. With compose.ci.yaml and compose.governance.yaml added: exit 0.
- `vitest run tests/web3` without repos/: 8 failed, 146 skipped (blocker 3).

**Diff stat against GitHub main.** 202 files, +30,952 / -991 in total.
- 43 paths are ones Phase 25 commits touch: +5,951 / -129. Some of them also carry other phases' unsynced edits: provision-instance.yml, provision-workflow.test.sh, compose-env.test.sh, settings.php and playwright.config.ts.
- 159 paths are other phases' work not yet on GitHub (22.1, 23: scripts/tokens, localnodes_import, localnodes_openrouter, localnodes_platform, social_ai_indexing, a11y onboarding).

Whether the Phase 25 PR carries those 159 is the orchestrator's call (question 3). The Phase 25 paths:

```
 .ddev/.env.example                                 |   5 +
 .ddev/relayer/docker-compose.relayer.yaml          |  45 ++
 .github/workflows/governance-judge.yml             | 212 ++++++
 .github/workflows/provision-instance.yml           | 480 +++++++++++--
 .gitignore                                         |   9 +
 docker-compose.yaml                                |  72 +-
 .../safe_smart_accounts.network.base_sepolia.yml   |  18 +-
 ...afe_smart_accounts.network.ethereum_sepolia.yml |  21 +-
 .../localnodes_web3/localnodes_web3.info.yml       |   3 +
 .../localnodes_web3/localnodes_web3.install        |  48 +-
 .../modules/localnodes_web3/localnodes_web3.module |  29 +
 .../tests/src/Kernel/DefaultNetworksTest.php       | 147 +++-
 .../tests/src/Kernel/GovernanceMailFooterTest.php  |  94 +++
 .../tests/src/Kernel/NetworkFeePermissionTest.php  |  93 +++
 .../src/Kernel/SponsoredExecutionDefaultTest.php   |  52 ++
 .../tests/src/Unit/ModuleDependenciesTest.php      |  68 ++
 html/sites/default/settings.php                    |  53 ++
 scripts/ddev-relayer.sh                            | 160 +++++
 scripts/ops/tests/compose-env.test.sh              |  78 ++-
 scripts/ops/tests/provision-workflow.test.sh       | 496 ++++++++++++-
 tests/a11y/governance-keyboard.spec.ts             | 226 ++++++
 tests/a11y/governance.spec.ts                      | 136 ++++
 tests/a11y/helpers/governance-states.ts            | 366 ++++++++++
 tests/a11y/playwright.config.ts                    |  55 +-
 tests/a11y/seed-governance.php                     | 538 ++++++++++++++
 tests/e2e-live/README.md                           |  96 ++-
 tests/e2e-live/cache-governance.ts                 |  97 +++
 tests/e2e-live/compose.governance.yaml             |  42 ++
 tests/e2e-live/governance-judge.e2e.ts             | 772 +++++++++++++++++++++
 tests/e2e-live/governance.config.ts                |  35 +
 tests/e2e-live/governance/labels.config.ts         |  46 ++
 tests/e2e-live/governance/labels.spec.ts           | 330 +++++++++
 tests/e2e-live/governance/pages.ts                 | 305 ++++++++
 tests/e2e-live/package.json                        |   4 +-
 tests/e2e-live/seed-governance-live.php            | 174 +++++
 .../e2e-live/wallet-setup/live/governance.setup.ts |  87 +++
 tests/governance/lib/governance.mjs                |  15 +-
 tests/governance/test/hub-space.test.mjs           |  39 ++
 tests/governance/test/setup-batch.test.mjs         |  52 ++
 tests/governance/vectors.mjs                       |  14 +
 tests/governance/vectors/setup-batch.json          |  73 ++
 tests/web3/governance-setup-form.test.ts           | 249 +++++++
 tests/web3/safe-transaction-flows.test.ts          | 146 +++-
 43 files changed, 5951 insertions(+), 129 deletions(-)
```

## Evidence index

- 25-WAVE0-SMOKE.md: live Sepolia smoke PASS (run 42465627510, PR #56); the D-24 hard stop cleared; Reality template 130.
- 25-A11Y.md and a11y/ (74 files): 65 axe states, 0 violations; keyboard and screen-reader evidence; a11y/review-claude.md (PASS WITH FINDINGS); the Codex a11y review.
- 25-PACKAGE-CHECK.md (viem pin), 25-SX-SPIKE.md, 25-VALIDATION.md, COVERAGE.md.
- 25-REVIEWS.md: cross-model review round 1 on 25-28 and 25-29 (Codex HIGH; Argon inline).
- 25-27-SUMMARY.md: the judge built and checked locally (labels check 19 passed); the first live run's CAPTURE list.
- 25-BASE-SEPOLIA-FORK.md: **does not exist.** 25-26 Task 3 was deferred to Phase 30 by ruling.
- D-10 Base Sepolia: covered by canned tests only; live fork run in Phase 30.
- Fork runs: the 25-02 Sepolia fork smoke and cross-check (25-02-SUMMARY.md). The relayer fork suite was not run here (no anvil).

## Decision (superseded)

(Superseded by 25-RELEASE.md, 2026-11-11. No decision is recorded in this baseline.)

## Relayer freeze (2026-11-11)

**Relayer freeze, 2026-11-11 (release-order step 1).** Frozen: relayer source at `3f075c8` (Codex round-5 targeted re-check PASS WITH FINDINGS, inherited only; 283 unit tests; 92/92 mutations). Fork evidence: `test:fork` **25 of 25** at `49b2632`, which is `3f075c8` plus test-only fork fixes (`a40dcdb`: queue.fork waits for finality, release.fork sends carry no value because anvil's default accounts have an EIP-7702 delegation on Sepolia at the pinned block; `49b2632`: the fork test client timeout is 60 s). `git diff 3f075c8 49b2632 -- src` is empty. Fork source: the keyless Pocket Network Sepolia endpoint, pinned block 12090934, set for the run only; `.env.fork` was not read or edited (its URL is the inferred cause of the earlier anvil exit and needs a working archive URL from Tom for other users). Relayer hub `main` is fast-forwarded to `49b2632`. The dedupe round continues on branch `dedupe` and is not part of this freeze.
