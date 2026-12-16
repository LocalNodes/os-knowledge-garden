# Phase 25 release record (25-28)

**Regenerated 2026-11-11 at the frozen publish HEADs** (release order step 5). It replaces the 2026-11-09 baseline, now `25-RELEASE-BASELINE-1109.md`, whose remotes, name checks, HOLD list and route steps still stand except where this file says otherwise. Full evidence: `25-RELEASE-SUITES-1111.md` (part A, every suite in DDEV) and `25-RELEASE-MANIFEST-1111.md` (part B, manifest, scans, image, dry runs). `$S` in those files is this session's scratchpad `release/` folder on desktop-dev.

Nothing in this record has left desktop-dev. Nothing was pushed to any publish target, tagged, created or opened as a PR. The executor prepares and stops; the orchestrator pushes (TA-6, route a, gated: this list written, every suite green at these HEADs, Codex MERGE; no tags). Two ruled exceptions: localnodes_web3 `SafetyHelpLinksTest` fails as expected until 22.1 merges (Q2 (a)), and the only tags are SSA 1.0.0-alpha2 and GT 1.0.0-alpha3 at release-order step 4; safe_governance, gas_sponsor and the relayer get no tags.

## Open blockers

1. **safe_governance hub push (Tom).** The candidate e64ee2b is local only. The hub's 1.0.x is `9041207`, two commits behind (0dd2355, e64ee2b). The classifier refused the lane's push, and lifting that is Tom's call. The drupal.org publish uses the filtered history built from the local repo, so this does not block the publish itself, but the hub should match before it.
2. **Publish gate:** Codex (and Flash while Argon is out) on this record and the publish set. Pending; result goes under "Publish gate" below.
3. **gas_sponsor 1.0.x-dev release node on drupal.org (Tom).** First push of a new project; the orchestrator puts it on Tom's list once the publish is otherwise ready (inbox, 2026-11-11). The fresh3 lock bump needs it, and so does safe_governance's `drupal/gas_sponsor: ^1.0`.

The 2026-11-09 blockers are closed: relayer spend cap (fix A, then the dedupe round and the freeze); the dependency cycle (step 2 constraints; step 4 tags pending); the root test (`tests/web3/governance-setup-form.test.ts` removed, 1803987a); the Arbitrator licence record (SOURCES.md records GPL-3.0-only; the bytes leave every published tree, below); phpcs/phpstan (Q5 (b) baselines, below); a11y blocker 6 (fixed in 6af42e50, below).

## HEADs (publish candidates)

| Repo | Commit | Branch | Tree | Hub ref now | Publish route |
|---|---|---|---|---|---|
| safe_governance | e64ee2b79929f9613fb97b99003a16978ff8c997 | 1.0.x | c1ccc0436f4a0e1b07f6044c46367c7e8a49ba2a | 9041207 (2 behind; blocker 1) | drupal.org 1.0.x, filtered history (below), no tag |
| gas_sponsor | 5d5aeedadbdfbe7ed0ff35368d9ce2f00b8e64d8 | 1.0.x | 27339c65bb386fc0ee751c672e3c1b0a8bacc2ac | same | drupal.org 1.0.x, first push, no tag |
| gas-sponsor-relayer | 7adf97d1e946e6f53f5aae912cff1f8103e2ed26 | main | f429343827df500aa7274e0eef80a4f97d85bd8d | same | GitHub LocalNodes/gas-sponsor-relayer main as ONE ORPHAN COMMIT of this tree (prepared: 9d811c80efc62a0ca97731fd9be1982199f49a78); image to GHCR. Was 6a78cf0 / e231daf5, then d5320f8 / 48f581a8 (Q4 comment scrub), then 9cbfb15 / 859e9541 (`_sources` strings), then five research references (2026-11-11) |
| safe_smart_accounts | 162c56baef327933aa483617e0fee9cab98931ef | 25-governance-requests | 2b753ec4d4321fc4217a0ae52820e8a84e4903e2 | same | drupal.org 1.0.x fast-forward; tag 1.0.0-alpha2 at step 4 |
| group_treasury | 623d966a8edb94922c3242b5ba85db0fade4bd90 | 25-governance-requests | c23c34f12732fe802d43139768b7e1439c251d7a | same | drupal.org 1.0.x fast-forward; tag 1.0.0-alpha3 at step 4 |
| fresh3 | 19ee0ab2eca4c6e15fc910b3a5b429434f5213fc | main | (hub main moves with docs commits) | same | code-only GitHub PR at step 6 |

- SSA moved from 0dc5af4 to **162c56b** after the suite run: a style-only commit (5 test-method renames in SponsoredExecuteTest.php, one unused `use` removed) to meet Q5 (b). Its suites were re-run at 162c56b (below).
- **fresh3 moved after the PR dry run** (dry run and scan at 0d40b9c1; hub main now 19ee0ab2 or later). `0d40b9c1..19ee0ab2` outside `.planning` changes 12 files (+539/−18): 9aa81ef4's two `tests/web3` files (Phase 25), and Phase 22.2 lane work: composer.json and composer.lock, `patches/gemini-provider-map-roles-on-copies.patch`, social_ai_indexing `RawTextCheck` and its tests, `verify_cited_answers.php`, a Gemini unit test, PRODUCT.md and two upstream issue drafts. **At the real PR, re-run `composer validate`, `docker compose config --quiet` and the 20-byte scan on the final PR tree and record them here**; the 22.2 composer change and the Phase 25 lock bump land in the same lock and must not conflict.
- siwe_login: the site runs the composer copy 1.0.0-beta9; repos/siwe_login (1.0.x bc76846) is not in the publish set.
- The four Drupal modules reach the DDEV site through symlinks `html/modules/contrib/<name>` → `repos/<name>`.

## Suites at these HEADs

PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default PHPUNIT_MODE=web DDEV_WEB_CONTAINER=ddev-fresh3-p25-web PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 scripts/run-phpunit.sh`. Exact commands, durations and logs: `25-RELEASE-SUITES-1111.md`.

| Suite | Ref | Result |
|---|---|---|
| safe_governance tests | e64ee2b | OK, 490 |
| safe_governance modules | e64ee2b | OK, 205 (web mode exits 1 on deprecation reporting only; sidecar re-run exit 0) |
| safe_governance JS | e64ee2b | 82/82 |
| safe_governance phpcs, phpstan | e64ee2b | clean |
| gas_sponsor PHPUnit, phpcs, phpstan | 5d5aeed | OK 113; clean |
| SSA PHPUnit (Unit 12 files, Kernel 37; it has no Functional tests) | 162c56b | OK, 901, exit 0 (also 901 at 0dc5af4) |
| SSA JS | 162c56b | 22/22 |
| SSA phpstan level 6 (repo config and baseline) | 162c56b | OK |
| GT PHPUnit (Unit and Kernel only) | 623d966 | OK, 249 (sidecar exit 0) |
| GT JS | 623d966 | 19/19 |
| GT phpstan | 623d966 | OK |
| relayer unit | 6a78cf0; d5320f8; 9cbfb15; 7adf97d | 343/343 each |
| relayer fork (`test:fork`, keyless Pocket Sepolia, block 12090934, REAL vector from the private copy) | 6a78cf0 | run 1: 25/26, `watcher.fork.test.js:85` viem WaitForTransactionReceiptTimeoutError after 182 s on 0xcad0721501828942c2b6f7955191c7ebd40751db64e8b87443a3926b70960fa8, no assertion failed; run 2 (orchestrator ruling (a)): **26/26**, 0 skips. Both runs cited; launch todo `2026-11-11-watcher-fork-test-receipt-timeout.md`. Repeat if the relayer HEAD changes. Not repeated for d5320f8 (orchestrator Q4 ruling): its diff touches 4 comment/README lines only; comment-stripped TypeScript-parser ASTs of every changed JS file are equal, and Codex's behaviour-neutral pass is MERGE with no findings. Not repeated for 9cbfb15 either: it changes only `_sources` strings in config/networks.json, and the parsed config with every `_sources` key removed is equal before and after (the orchestrator's proof for that step; nothing reads `_sources`). Not repeated for 7adf97d: four comments and one assertion message; comment-stripped ASTs equal (the message mapped), control differs. |
| vitest tests/web3 | fresh3 9aa81ef4 | 157/157 (146 + 11 new pre-check tests; before 9aa81ef4: 113/146, the pre-check POST was not mocked) |
| vitest tests/a11y/arbitrator-fixture.test.ts | fresh3 | 7/7 |
| localnodes_web3 PHPUnit | fresh3 | 35 tests: 33 pass; **SafetyHelpLinksTest 1 error, 1 failure, expected** (see check below) |
| governance a11y, all projects | fresh3 0c6373a5 | **74 passed, 0 failed** (member 67, steward 7), 04:50–04:54 MST |

**Check after 22.1 merges (orchestrator ruling Q2 (a), 2026-11-11):** localnodes_web3 `SafetyHelpLinksTest` needs SafeAppLink and the 22.1-15 help links, which are only on SSA `5bfcdb5` and GT `1dbff16` (hub branch `22.1-member-safety`). Those merge only after the alpha2 publish. **It must be green in the first localnodes_web3 run after that merge.** The alpha2 and alpha3 candidates stay as reviewed.

**Check result (2026-11-11, `25-MERGE-22.1-1111.md`): GREEN.** After the merge (SSA 25-governance-requests 162c56b → **526d433**, merging hub `22.1-member-safety` 1b13cf2; GT 623d966 → **1dbff16**, fast-forward), localnodes_web3 runs OK, 35 tests and 554 assertions, `SafetyHelpLinksTest` included (fresh3 81cafcaf's re-pin is in the lane). Two new reds come from the 22.1 code, not from the merge: GT `NoMockNoLiteralTest` (SafeAppLink's chain map) and SSA phpstan (26, in 22.1 test files). Both went to the orchestrator; the tagged candidates (SSA 162c56b, GT 623d966) are unaffected.

**a11y blocker 6:** fixed in fresh3 6af42e50 (the V4 regex accepts the optional "Nov 12," date when the check window crosses midnight). This run did not cross midnight, so the date branch was read, not exercised. The run rewrote 67 axe-*.json and 2 keyboard-*.txt files in the working tree; they are not staged or committed and are left for Tom or the orchestrator.

## Q5 (b): phpcs and phpstan, last tag vs HEAD

Ruling: HEAD adds no new entries. Command: `vendor/bin/phpcs --standard=Drupal,DrupalPractice --extensions=php,module,inc,install,yml,twig,js --report=json`, compared by file, sniff and message, ignoring lines. Environment: Drupal core 10.6.21, PHPStan 1.12.34, level 6; GT analysed against SSA 0dc5af4 in both runs.

| Module | phpcs new entries | phpstan new entries |
|---|---|---|
| SSA 162c56b vs 1.0.0-alpha1 | **0 new keys.** 21 extra occurrences of `Generic.PHP.UpperCaseConstant` in `js/transaction-manager.js` and `js/safe-configuration-manager.js` (lowercase `true`/`false`/`null`, correct JS) are **exempt** under SSA's own `phpcs.xml.dist` (orchestrator ruling Q1 (a), 2026-11-11). Totals: HEAD 411 errors / 21 warnings, alpha1 390 / 21. | 0 |
| GT 623d966 vs 1.0.0-alpha2 | 0 | 0 |

At 0dc5af4 there were 6 new PHP entries (5 `Drupal.NamingConventions.ValidFunctionName.ScopeNotCamelCaps`, 1 UnusedUse); 162c56b removes them.

## Arbitrator: 20-byte scans of every published tree

Reference: the real Arbitrator code, 3585 bytes, sha256 `022c7c772f86b46876212d1c48b1190a4a86d723a90b09fc5ae19c55ef96aa0b`, extracted privately from the relayer's gitignored copy, never printed, shredded afterwards. Scanner: 20-byte sliding window, longest contiguous run per file; runs of 45 bytes or less that are generic EVM boilerplate are tolerated.

| Tree scanned | Longest run | Verdict |
|---|---|---|
| relayer 6a78cf0 (superseded tree e231daf5) | 31 | green |
| relayer d5320f8 (superseded tree 48f581a8) | 31 | green |
| relayer 9cbfb15 (superseded tree 859e9541) | 31 | green |
| relayer 7adf97d (the orphan commit's tree f4293438, orphan 9d811c80; control on the private copy finds 3585) | 31 | green |
| gas_sponsor 5d5aeed | 29 | green |
| SSA 0dc5af4 (162c56b changes only PHP test names and one `use`) | 37 | green |
| GT 623d966 | 28 | green |
| safe_governance, filtered history, every blob (704) | 31 | green |
| fresh3 PR tree (at 0d40b9c1) | 45 | green; the 45-byte runs are Safe v1.4.1 singleton bytecode already on GitHub main |
| relayer image filesystem (node binary scanned separately) | 37 (node: 32) | green |

Coverage note: the trees above are HEAD trees, except safe_governance (every blob of the filtered history). The gas_sponsor, SSA and GT pushes also publish their history. Codex's gate check (2026-11-11) scanned those histories and found no run over 45 bytes; the lane did not run its own history scan of them. The relayer is pushed as one orphan commit, so its tree is all that is published.

Positive control: the unfiltered safe_governance history contains the full 3585-byte run in exactly three blobs; none survive the filter.

## Relayer image

- The Dockerfile copies only `src` and `config`, and `.dockerignore` excludes `test`, so even a working-tree build cannot copy `test/fixtures/private`.
- Built from `git archive 6a78cf0`: local image `gas-sponsor-relayer:rc-6a78cf0`, ID `sha256:cb668d86c493fd60473e2fcbd82f732ed5e154881b363444ff21ee0bb6837562`. Not tagged for or pushed to GHCR.
- Rebuilt after the scrub from `git archive d5320f8`: `gas-sponsor-relayer:rc-d5320f8`, ID `sha256:669e9674c552394fe5a541eb9bda786a2509a0d4f32ee34449e8a963d22e0ee0`. The image-filesystem scan was not repeated; its copied bytes (`src`, `config`) are in the tree scan above. The GHCR build at publish is from the orphan commit.
- Rebuilt after the `_sources` edit from `git archive 9cbfb15`: `gas-sponsor-relayer:rc-9cbfb15`, ID `sha256:8cb3dcc555a99a3fe11ad75b635669bbb987ce581b0414be05f3141b3efa84a3` (local only).
- Rebuilt from `git archive 7adf97d`: `gas-sponsor-relayer:rc-7adf97d`, ID `sha256:80249d3ab8a48a864a52d01d14da84a3f675c0cc5f19b2654449dd2776e6b1ac` (local only).

## safe_governance filtered history (dry run)

- Ruling: remove `resources/reality/Arbitrator.bin` from all history and replace the real-bytes revisions of `tests/fixtures/vectors/setup-batch.json` with the stand-in; compare tree hashes, scan every blob, push, rewrite hub 1.0.x the same way, record the commit map.
- `git filter-repo` is not installed on desktop-dev, so the dry run used `git filter-branch` on a scratch clone of the LOCAL repo. HEAD tree identical before and after (`c1ccc0436f4a…`); rewritten HEAD f31d53dc, 187 commits; 164 commit trees changed, only in those two paths; scan green.
- **The real run's commit SHAs will differ from this dry run.** The orchestrator runs filter-repo for real, re-scans the result, and records the old→new map here (inbox, 2026-11-11). Dry-run map: `$S/sg-commit-map.txt`.

## drupal.org state (read-only, 2026-11-11)

| Project | 1.0.x | Tags | Push |
|---|---|---|---|
| safe_smart_accounts | 4a3ee3f (= alpha1), ancestor of the candidate | 1.0.0-alpha1 | fast-forward |
| group_treasury | 07b9e5b (= alpha2), ancestor of 623d966 | 1.0.0-alpha1, 1.0.0-alpha2 | fast-forward |
| safe_governance | no refs | none | first push |
| gas_sponsor | no refs | none | first push |

## fresh3 PR dry run (code-only, HOLD list applied)

- GitHub main d98caf1e fetched by URL into a scratch clone; tree of hub main 0d40b9c1 applied with `.planning` removed. Delta: **47 files changed, 3491 insertions(+), 74 deletions(-)** (29 modified, 18 added). No composer change yet.
- `composer validate --no-check-publish`: **valid** (exit 0; warnings about exact constraints on existing packages only).
- `docker compose config --quiet`: **OK**; with the governance overlay `-f docker-compose.yaml -f tests/e2e-live/compose.governance.yaml`: OK.
- HOLD list: every Phase 25 item is released at the PR step; 25-17's file is absent from both trees.
- **At the real PR (orchestrator, noted):** pin `docker-compose.yaml`'s relayer image by digest (it is `:${SPONSOR_RELAYER_IMAGE_TAG:-main}`), checked with `docker manifest inspect`; keep the 25-27 judge files (`.github/workflows/governance-judge.yml`, `tests/e2e-live/governance*`, `compose.governance.yaml`, `seed-governance-live.php`) out until the TA-6 go.

## Lock bump (dry run)

- fresh3: `minimum-stability` dev, `prefer-stable` true. With path repositories for SSA (as 1.0.0-alpha2), GT (1.0.0-alpha3), safe_governance and gas_sponsor (1.0.x-dev), the update resolves, and safe_governance's `drupal/gas_sponsor: ^1.0` resolves to 1.0.x-dev.
- `composer update --lock <packages>` is rejected (composer does not take package names with `--lock`). **Use `composer update --no-plugins --no-install drupal/safe_smart_accounts drupal/group_treasury drupal/safe_governance drupal/gas_sponsor` without `-W`**: only the four modules change. With `-W`, brick/math 0.17.2→1.0.0, doctrine/deprecations and laminas-stdlib also move.
- The host PHP lacks ext-zip; the dry run added `--ignore-platform-req=ext-zip` (scratch only).

## Route steps (route a), for the orchestrator

As in the baseline's "Route steps", with these changes:
1. Step 4 first: tag SSA 1.0.0-alpha2 at **162c56b** and GT 1.0.0-alpha3 at **623d966**, pushing 1.0.x fast-forward to drupal.org; then the 22.1 merge (SSA 5bfcdb5, GT 1dbff16) may follow, and the SafetyHelpLinksTest check above applies.
2. gas_sponsor 1.0.x 5d5aeed to drupal.org; Tom creates the 1.0.x-dev release node.
3. safe_governance: filter-repo the local 1.0.x (e64ee2b) per the ruling, compare trees, scan every blob, push to drupal.org 1.0.x, rewrite hub 1.0.x the same way, record the commit map here.
4. Relayer: before the push, re-run the 20-byte scan over the pushed tree (`f4293438…`, orphan 9d811c80) and record it; push ONE ORPHAN COMMIT of that tree to GitHub main. Build the image from that commit, push to GHCR, record the digest.
5. fresh3 PR: lock bump as above (composer.json and composer.lock only in that commit), relayer digest pinned, judge files held until the TA-6 go, PR cut from GitHub main by URL, reviewed, merged with `--match-head-commit`.
6. No tags other than SSA alpha2 and GT alpha3. Release notes name safe_governance's `file_private_path` prerequisite and cite both fork runs.

## Evidence index

- `25-RELEASE-SUITES-1111.md`, `25-RELEASE-MANIFEST-1111.md` (this regeneration); `25-RELEASE-BASELINE-1109.md` (remotes, name checks, HOLD list dispositions).
- 25-REVIEWS.md: the tail review (Codex round 1 HOLD, round 2 MERGE on SSA 0dc5af4), the fork runs at 6a78cf0, Arbitrator item 4 (Codex MERGE).
- 25-WAVE0-SMOKE.md, 25-A11Y.md and a11y/, 25-PACKAGE-CHECK.md, 25-SX-SPIKE.md, 25-VALIDATION.md, COVERAGE.md, 25-27-SUMMARY.md.
- 25-BASE-SEPOLIA-FORK.md does not exist (deferred to Phase 30 by ruling).

## Publish gate

2026-11-11, on this record plus SSA 0dc5af4..162c56b and fresh3 9aa81ef4 (prompt and outputs: session scratchpad `gate/`).
- **Codex: MERGE.** No PILOT. SSA 162c56b behaviour-neutral. 9aa81ef4 keeps earlier assertions (157 pass); an in-memory mutation that carried on after a refused or unclear pre-check failed all eight refusal tests at the wallet-send assertion. LAUNCH notes, all folded into this record: the fresh3 drift after the dry run (HEADs section), history coverage of the gas_sponsor/SSA/GT pushes (scans section), and the gate sentence's two exceptions (top).
- **Gemini 3.8 Flash (Argon out): MERGE.** No PILOT. LAUNCH notes: the route-step numbering differs from the baseline's step numbers (follow the numbered list under "Route steps" in this file); the SSA and fresh3 scans are at 0dc5af4 and 0d40b9c1 (the orchestrator re-scans the PR tree); the real filter-repo run must re-check the tree hash, re-scan and record the map; keep working trees clean while tagging and cutting the PR (the a11y JSON rewrites are still unstaged in the lane).

## Decision

Chosen: go-a
SSA/GT push: yes
Tags: safe_smart_accounts 1.0.0-alpha2 (162c56b), group_treasury 1.0.0-alpha3 (623d966); none on safe_governance, gas_sponsor or the relayer

Basis (orchestrator, 2026-11-11, inbox "25-28 Decision"):
- **Pushes:** Tom's TA-6 go (2026-11-08, route a, gated). The orchestrator checked the three gates on 2026-11-11: the list is written; every published module's own suite is green at the frozen HEADs (25-RELEASE-SUITES-1111.md, plus SSA re-run at 162c56b); Codex MERGE and Flash MERGE.
- **Tags:** not TA-6 (which says "no tags"). They rest on Tom's standing delegation for alpha and beta releases of our own modules (2026-11-08), after a cross-provider MERGE and full module suites.
- **One exception to "every suite green"** (the orchestrator's, not Tom's): fresh3's localnodes_web3 `SafetyHelpLinksTest` is red until 22.1 merges (Q2 (a)). It is in no tagged module.
- **25-27 judge files:** the TA-6 go exists, so they ship in the fresh3 PR with the rest of the publish set. Before the PR the orchestrator checks that `governance-judge.yml` cannot start by itself on the public repo. The live run stays step 7.

## Published so far

- 2026-11-11, orchestrator, from the laptop: safe_smart_accounts drupal.org 1.0.x `4a3ee3f → 162c56baef327933aa483617e0fee9cab98931ef` (fast-forward), tag `1.0.0-alpha2` (tag object `6dabe5898d72758b466c53c5e1d6e32b0d937bd5`). Pre-push: ls-remote showed 4a3ee3f; tree `2b753ec4…` matched this record; the 61 new commits carry no key patterns, no `.env`, `.bin`, private or planning paths.
- On Tom's list (refused to the orchestrator by the permission system): group_treasury 1.0.x fast-forward to 623d966 plus tag `1.0.0-alpha3` (tag object `da74ca90c7c329928ef54f20e8f3d91b76ffacdb`); gas_sponsor first push of 1.0.x at 5d5aeed; the drupal.org release pages (alpha2, alpha3, both 1.0.x-dev). The lock bump and the fresh3 PR wait for them.

## Next pre-releases: safe_smart_accounts 1.0.0-alpha3, group_treasury 1.0.0-alpha4 (2026-11-11)

The orchestrator ruled on 2026-11-11 (about 08:30 MST, inbox) to cut these before the lock bump, so the public lock pins tagged releases that already contain 22.1. A second ruling at about 09:10 MST keeps the SSA 22.1-18 head `c192ef7` out of alpha3; it goes in the next round with 22.1-19.

| Repo | Commit | Tree | Hub branch | Contains |
|---|---|---|---|---|
| safe_smart_accounts | 0923aaca7aab607fc2d5f0c29675f9d62b587963 | e966fbbb2c877ecfd6b31ad4b792d2e5ab56ec12 | `25-governance-requests` | `--no-ff` merge of 22.1 head a27f1e5 onto 526d433; contains alpha2 (162c56b) |
| group_treasury | f21c63b33ead71a2118cb3b4f66d04d8c1b2e7b1 | 427cbb25ab08eb2fba9c64db3bd0efdc0c3dc273 | `25-governance-requests` | fast-forward 1dbff16 → f21c63b; contains alpha3 (623d966a) |

- **Merge:** SSA `git show --remerge-diff 0923aac` is empty; `526d433..0923aac` equals `1b13cf2..a27f1e5` (11 files, +346/−17). GT is a pure fast-forward to the head the 22.1 lane had reviewed.
- **Suites** (`25-ALPHA3-4-SUITES-1111.md`, all exit 0): GT PHPUnit OK 266/9475, `NoMockNoLiteralTest` OK 2/8, phpstan clean, JS 19 pass. SSA PHPUnit OK 1025/16825, phpstan clean, JS 30 pass. localnodes_web3 OK 38/581, `SafetyHelpLinksTest` OK 8/126 (green now; the Q2 (a) exception is closed). safe_governance (e64ee2b) OK 490/8276 and 205/11889, phpstan clean. gas_sponsor (5d5aeed) OK 113/1595, phpstan clean.
- **Codex** (eviltickets sign-in, incremental on the two results only): **MERGE**, no PILOT or LAUNCH findings. Its own remerge-diff could not run in the read-only sandbox; its tree comparison confirmed the clean merge.
- **Consumers:** safe_governance and gas_sponsor reference none of the changed APIs (`SafeAppLink`, `safe_app_short_name`).
- **Route:** drupal.org 1.0.x fast-forward plus tag, by the orchestrator (Tom's standing alpha/beta delegation). Then the lock bump at `^1.0.0-alpha3@alpha` / `^1.0.0-alpha4@alpha` and PR tree r3.
