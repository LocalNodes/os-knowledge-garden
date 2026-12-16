# Phase 21 release record (21-31)

Written 2026-11-07 by the 21-31 Task 1 executor on desktop-dev.
Nothing in this file has left the machine. Nothing was pushed, tagged or opened as a PR.

## Remotes

The hub is never a publish target.
Every `origin` on desktop-dev is the local hub:

| Repo | `origin` (hub, mirror only) |
|---|---|
| fresh3-work | /home/dev/hub/fresh3.git |
| repos/safe_smart_accounts | /home/dev/hub/safe_smart_accounts.git |
| repos/group_treasury | /home/dev/hub/group_treasury.git |

The real targets, named by URL every time:

| Target | Fetch | Push (only after Tom's choice) | Branch |
|---|---|---|---|
| GitHub | https://github.com/LocalNodes/os-knowledge-garden.git | same URL | main |
| drupal.org, safe_smart_accounts | https://git.drupalcode.org/project/safe_smart_accounts.git | git@git.drupal.org:project/safe_smart_accounts.git | 1.0.x |
| drupal.org, group_treasury | https://git.drupalcode.org/project/group_treasury.git | git@git.drupal.org:project/group_treasury.git | 1.0.x |

Read-only fetches, with no remote added (2026-11-07):

| Ref | SHA |
|---|---|
| fresh3-work refs/remotes/github/main | `02655f63fbeece0dc580eaa0fa1ec52776e33aeb` (PR #54, merged by Tom) |
| safe_smart_accounts refs/remotes/drupal/1.0.x | `9cb8e8128668c6ace74afc6790ba39c997e25775` |
| group_treasury refs/remotes/drupal/1.0.x | `57f1b62e60cc29a053280a2ab4f163a892e0adef` |
| hub main (fresh3) | `97aadbe003099b5db8a322e43074f304032de1e6` (equals local main) |

Checks run after the fetches:

- `git ls-remote https://github.com/LocalNodes/os-knowledge-garden.git refs/heads/main` prints `02655f6…`. The PR branch name prints nothing (not pushed).
- `git ls-remote https://git.drupalcode.org/project/safe_smart_accounts.git refs/heads/1.0.x` prints `9cb8e81…`. Unchanged.
- `git ls-remote https://git.drupalcode.org/project/group_treasury.git refs/heads/1.0.x` prints `57f1b62…`. Unchanged.
- `git ls-remote --tags` on both drupal.org URLs prints nothing. Neither module has a tag.
- `git remote` lists only `origin` in fresh3-work and in both clones.
- `gh pr list -R LocalNodes/os-knowledge-garden --state open` shows only #24 (an old draft, not ours).

## Module state

Both clones are clean and on `21-real-reads`. The hub's `21-real-reads` equals the local one in both.

| | safe_smart_accounts | group_treasury |
|---|---|---|
| 21-real-reads HEAD | `689c397` | `271427e` |
| drupal.org 1.0.x | `9cb8e81` | `57f1b62` |
| Commits ahead of drupal.org 1.0.x | 206 | 109 |
| Commits behind | 0 | 0 |
| Push would be a fast-forward | yes (`merge-base --is-ancestor` exits 0) | yes |
| Diff against drupal.org 1.0.x | 195 files, +35364 / -6062 | 53 files, +12209 / -2240 |
| Full suite at HEAD (fresh3-p21) | OK, 722 tests, 11006 assertions (8 min 34 s) | OK, 217 tests, 7897 assertions (5 min 10 s) |

How the suites ran:

- `p21-phpunit.sh repos/<module>/tests`: rsync of the clones into fresh3-p21, then `scripts/run-phpunit.sh` there with DDEV_NETWORK=ddev-fresh3-p21_default, DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p21-built and PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 (as 21-24 did).
- The clones were clean, so the synced tree is the HEAD.
- fresh3-p21's lock is byte-identical to GitHub main's lock (Open Social 13.0.2, core 10.6.20, ai 1.4.11).
- It is not hub main's lock. Hub main moved to Open Social 13.1.0 (core 10.6.21) in 22.2-01. The module suites have not run on that lock yet (follow-up below).
- Raw output: `gates/21-31-ssa-full.txt` and `gates/21-31-gt-full.txt`.

The live site lock still pins the old module code:

- fresh3's composer.lock (hub main and GitHub main alike) pins `drupal/safe_smart_accounts` dev-1.0.x at `f5593a6` (2025-12-29) and `drupal/group_treasury` dev-1.0.x at `80ee45e` (2025-12-13).
- Both are older than drupal.org's current 1.0.x heads (2 and 1 commits behind).
- So production runs the mock-era module code until the modules are on drupal.org AND fresh3's lock moves. No option below moves the lock. That is a follow-up.

## The os-knowledge-garden PR branch

### What the plan asked, and why it changed

- The plan's precondition: stop if GitHub main already has `brick/math` in `require`.
- It has. PR #54 (`02655f6`, merged by Tom) carries `"brick/math": "^0.17 || ^1.0"` in `require`, and composer.lock lists brick/math 0.17.2 under `packages` (runtime).
- So the plan's two-file branch `build/21-brick-math-runtime` is moot. D-11's GitHub part is already done. That branch was not built.
- The orchestrator replaced the method (2026-11-07): build the PR branch the way #54 was built, from hub main's tree, as one squashed, code-only commit.

### The branch

- Branch: `build/hub-code-97aadbe`, commit `db465f2b66d236c69f1dcca239155b2bf880ad71`, one commit on top of `02655f6`.
- It lives only in fresh3-work's local refs. It is not on the hub, GitHub or anywhere else.
- Method (in a scratch worktree, removed afterwards; the branch is kept):
  1. `git worktree add --no-track -b … <scratch>/okg-pr refs/remotes/github/main` (re-fetched first: `02655f6`);
  2. `git read-tree -u --reset 97aadbe003099b5db8a322e43074f304032de1e6` (hub main);
  3. `git rm -r -f .planning`;
  4. `git checkout refs/remotes/github/main -- docs/planning-archive` (GitHub has 147 archive files the hub doesn't);
  5. one commit; its message names hub main `97aadbe…`.

Diff stat against refs/remotes/github/main:

```
 .gitignore                                     |    4 +
 CLAUDE.md                                      |    2 +-
 composer.json                                  |   20 +-
 composer.lock                                  | 2163 ++++++-----
 config/sync/README.md                          |   13 +
 tests/e2e/README.md                            |    8 +
 tests/e2e/send-recovery.e2e.ts                 |   21 +-
 tests/e2e/site/site.sh                         |   16 ++
 tests/phase222/settings-clean-after-install.sh |   83 ++++++
 tests/phpunit/contrib-deprecations.txt         |    5 +-
 10 files changed, 1918 insertions(+), 417 deletions(-)
```

Validation:

- No `.planning` path in the branch (`git ls-tree -r --name-only build/hub-code-97aadbe .planning` prints nothing).
- Outside `.planning` and `docs/planning-archive`, the branch's tree equals hub main's tree exactly (empty diff).
- `composer validate --no-check-publish --no-plugins` exits 0. The lock is up to date with composer.json (content-hash `4f1e6f491e730ee54d6a71c2b08386ca`). The only warnings are the two existing `-dev` pins (gemini_provider, ai_vdb_provider_qdrant).
- The safe_smart_accounts and group_treasury lock pins are unchanged (`f5593a6`, `80ee45e`).

### What the branch carries, by phase

#54's own three follow-up commits (509c7d3, 4bafada, 4585a5d) are already on GitHub main inside #54, so they add nothing here.

`git log refs/remotes/github/main..97aadbe -- . ':!.planning'` lists 341 commits, because #54 was a squash: almost all of them are already on GitHub as that squash. #54 was cut from hub `7fee492`. The commits that add something are `git log 7fee492..97aadbe -- . ':!.planning'`, mapped here to every changed path:

**Phase 21 (the e2e lane only; no module code, which ships from drupal.org):**

| Path | Commits |
|---|---|
| tests/e2e/send-recovery.e2e.ts | `dcc2bd0` test(21-30): the lost-send-hash flow reads the payments list's row first: Sent before its page is opened (21-25 fix 18) |
| tests/e2e/site/site.sh | `32c4244` test(21-30): fresh3-e2e's lane-only settings.local.php raises SIWE's nonce limit to 600 per 5 minutes; `a329aec` test(21-30): site.sh's nonce-limit comment gives the measured count |
| tests/e2e/README.md | `888102b` docs(21-30): fixes 18 and 19, the lane nonce limit, rerun 20261107T194300Z… |

**Phase 22.2 (plan 01: Open Social 13.1.0):**

| Path | Commits |
|---|---|
| composer.json | `734b155` chore(22.2-01): Open Social 13.1.0 (targeted -W), ignore obsolete simple_oauth patch, fail on patch errors; `7a4dc7e` chore(22.2-01): audit ignores for 13.1 (2 kept, abandoned reported) |
| composer.lock | `734b155` (Open Social 13.0.2 to 13.1.0, core 10.6.20 to 10.6.21, 25 new packages, 28 updates) |
| tests/phpunit/contrib-deprecations.txt | `7a4dc7e` (Group 2.3.2 deprecation note) |
| .gitignore | `8d9776f` fix(22.2-01): fresh install leaves the tracked settings.php untouched (D-23) |
| config/sync/README.md | `8d9776f` |
| tests/phase222/settings-clean-after-install.sh | `8d9776f` |

**Other:**

| Path | Commits |
|---|---|
| CLAUDE.md | `5cdd66f` docs: CLAUDE.md config/sync note matches the D-23 placeholder (no export, no cim) |

What a squashed, code-only Phase 21 PR alone would contain:

- Only the three `tests/e2e/` paths above. All other Phase 21 code in this repo (the e2e suites, lane scripts, settings.local.php include, localnodes_web3 network config) is already on GitHub main in #54.
- Phase 21's product code is in the two modules. It reaches the image only through drupal.org and a lock bump, never through this PR.

### The plan's scope and the ruling's scope, side by side

| | Plan (21-31 as written) | Ruling (2026-11-07) |
|---|---|---|
| Branch | `build/21-brick-math-runtime` | `build/hub-code-97aadbe` |
| Content | brick/math require move and its lock graft (2 files) | hub main's code at `97aadbe`, squashed, no `.planning` (10 files) |
| State | moot: brick/math is already on GitHub main (#54) | built locally, validated, not pushed |
| What merging changes | nothing now | Open Social 13.1.0 in the image, the settings.php fix, the Phase 21 e2e test updates |

### Recommendation: wait for 22.2's first slice

- The branch puts Open Social 13.1.0 into the image. Only 22.2-01 of 16 plans is done.
- Plans 02 to 04 don't fix breakage. They switch on two group features, add a palette test (color.module is byte-identical in 2.0.0-alpha1) and turn on direct Solr indexing.
- But 22.2-05 is the first end-to-end proof of 13.1 on a fresh demo install. Until then, 13.1 is proven only by 22.2-01's lane install (/user/login returns 200).
- A merge rebuilds `:latest`. Any instance without an IMAGE_TAG pin gets it on its next redeploy, and every new provision gets it.
- Nothing from Phase 21 rides on this PR except e2e test files, so waiting costs Phase 21 nothing.
- So: wait for 22.2's first slice (02 to 05, with 15 first, per efd9167), then rebuild the branch the same way from the newer hub main.
- Since the branch was built, hub main moved to `3d2d7ed`: 22.2-02 (group features on by default) landed. The branch doesn't carry it. Another reason to rebuild before opening the PR.

## Evidence index

Under `.planning/workstreams/v4/phases/21-real-safe-reads-balances/` (hub only; not in any PR):

- Gate proofs, `gates/`: ssa-guard-proof.txt, gt-guard-proof.txt, fresh3-gate-proof.txt, e2e-wallet-guard-proof.txt, 21-25-build-connect-scope.txt, 21-25-fixture-off-check.txt, 21-29-settings-local-proof.txt, 21-29-teardown.txt, 21-29-two-model-review.md.
- Accessibility: `a11y/README.md` (with 40 axe JSON reports and titles-treasury.json) and `21-A11Y-MANUAL.md`.
- Walkthrough: `21-WALKTHROUGH.md`.
- Live check: `21-LIVE-CHECK.md` (Run 1, Run 2 = run 20261107T171900Z, and the "Run 2 addendum: fixes 18 and 19" = run 20261107T194300Z, both networks passed).
- Recorded runs (rulings R-D, R-H): `e2e-evidence/INDEX.md`, `e2e-evidence/SYNPRESS.md`, `e2e-evidence/WALKTHROUGH.md`, and `e2e-evidence/runs/` (20261107T132408Z to 20261107T194300Z, plus the cleaninstall, flagoff and reload-waiting runs).
- Product fixes 1 to 19: `21-25-FIXES.md`. Mutation logs: `tdd-red/`.
- 21-46 (nightly live-Sepolia workflow): not answered by Tom yet. A separate, non-blocking item.

Ruled deviations in the evidence:

- **21-30 Task 2's automated check fails, by ruling (accepted).** It greps 21-LIVE-CHECK's "Tom's optional run (21-30)" section for an ssh tunnel line, a flock line, "optional" and "not blocking". The ruling of 2026-11-07 takes Tom out of verification loops, so that section now reads "Not applicable…". The orchestrator accepted the failure: the check is superseded by the ruling. The section wasn't padded to pass. The walkthrough half of that check, and 21-30's checks 1 and 3, pass.
- **"Tom's optional run" is dropped from the plan template** (ruling 2026-11-07). 21-31 has no such section.
- **21-31 Task 1's first automated check fails, by ruling.** It expects `build/21-brick-math-runtime` with 2 changed files. That branch is moot (above); the ruled branch has 10 files.

## Release item (D-20c)

- Neither module has a tag on drupal.org. Neither hard-codes a version in its .info.yml (removed in 21-32), so drupal.org packaging writes the version.
- The first releases would be cut together on the pushed drupal.org 1.0.x heads, safe_smart_accounts first:
  - `1.0.0-beta1` on safe_smart_accounts;
  - `1.0.0-beta1` on group_treasury.
- Only after both tags exist on drupal.org would group_treasury's composer.json change from `"drupal/safe_smart_accounts": "^1.0"` to `"^1.0@beta"`, in a new commit on 1.0.x.
- Two facts for Tom:
  - Composer applies stability flags such as `@beta` only in the root composer.json (getcomposer.org schema: "stability flags (root-only)"). In group_treasury's own composer.json, `^1.0@beta` resolves like `^1.0`. The bump documents intent; it doesn't change what Composer installs.
  - The real coupling is at runtime: `group_treasury_requirements()` (21-32, D-20b) fails with a clear message when safe_smart_accounts' read service is missing. It works whatever the constraint says.
- The README changes from 21-32 ship inside these first tagged releases, not as a separate release:
  - the corrected threat-model link (D-24), now https://github.com/LocalNodes/os-knowledge-garden/blob/main/docs/security/THREAT-MODEL.md;
  - the Security bullets that name each closed row's commit and test (D-29).
  Both are on `21-real-reads` in both clones.

## Follow-ups

1. **Move fresh3's lock to the new module commits** after any drupal.org push (dev-1.0.x refs, or the beta1 tags if cut). Then the image needs another GitHub PR. Until then production runs the mock-era module code. **Done in 21-47, see § Lock bump (21-47).**
2. **Run the module suites on Open Social 13.1** (hub main's lock). Today's results are on the 13.0.2 lock that GitHub main also has. **Done in 21-47, see § Lock bump (21-47).**
3. **Reconcile docs/security/THREAT-MODEL.md** with the removed server-side mocks and the closed rows below, once Phase 19 closes (D-24). Phase 21 reads it only.
4. **siwe_login's own chain settings** stay with Phase 19 (the boundary).
5. **A3 / Base Sepolia contractNetworks:** 21-30's A3 line says A3 holds on 84532 (the same JS, registry addresses only; fix 16's address prediction matched the browser's 84532 deploy). No follow-up is carried from it.
6. **Hub housekeeping after any publish:** the hub's refs (`1.0.x` in both module hubs, any tag, the PR branch) fall behind the real remotes. The orchestrator brings them up to date.
7. **group_treasury's constraint bump** (`^1.0@beta`), if Tom says "Constraint bump: no" or chooses an option without tags.
8. **Rebuild the PR branch** from a newer hub main if Tom waits for 22.2's first slice. Same method, new SHA in the commit message.

### Threat-model rows closed

These rows are closed in Phase 21's module code. The published threat model is docs/security/THREAT-MODEL.md (https://github.com/LocalNodes/os-knowledge-garden/blob/main/docs/security/THREAT-MODEL.md). Phase 21 doesn't edit it; it is reconciled after Phase 19 closes (follow-up 3). The README Security bullets that 21-32 rewrote (D-29) name each row's commit and test.

| TM id | Closed by | Test or evidence |
|---|---|---|
| TM-34 | 21-34 | SignatureVerifierTest: the signer is recovered from the Safe's own transaction hash and must be the caller's linked wallet and an owner on chain (SSA `6ac9dcc`, `063fad3`) |
| TM-35 | 21-09 (signer list and threshold from the chain), 21-13 (executed status and owner changes from the chain), 21-34 (signer bound to the caller and recovered from the Safe's hash) | SafeSnapshotServiceTest, ReceiptVerifierTest (SSA `57169ed`, `5dc5d53`), SignatureVerifierTest (`063fad3`) |
| TM-36 | 21-13 (with 21-07's factory slot) | ReceiptVerifierTest: a ProxyCreation log from the network's factory for the claimed address, plus code there (SSA `9fcd0aa`) |
| TM-38 | 21-18 and 21-22 | SignerAutocompleteScopeTest (SSA `883c3e4`), GroupSignerCandidatesTest (GT `d863a1b`) |
| TM-39 | 21-13 and 21-35 | JsonErrorBodyTest (SSA `917a0d0`, `20fcf0e`) |
| TM-43 | 21-37 | NextNonceTest (SSA `1ecbab7`), MembershipChangeNonceTest (GT `c831d42`) |

## Decision

Tom's decision, relayed by the orchestrator (Task 2, gate blocking-human).
The executor carries out only what the `Chosen:` line names.

Chosen: push-and-pr
PR: after 22.2 first slice

The options, each with its exact effect and its reversal cost:

| Option | What leaves the machine | What production gets | How to undo |
|---|---|---|---|
| `hold` | Nothing | Nothing changes | Nothing to undo |
| `pr-only` | One squashed commit (10 files) pushed to GitHub as `build/hub-code-97aadbe`, and a PR against main. Tom merges | After merge: a new `:latest` image with Open Social 13.1.0, the settings.php fix and the Phase 21 e2e test updates. Still the old Safe module code | Before merge: close the PR and delete the branch. After merge: a revert PR, or pin IMAGE_TAG to the previous build per instance |
| `push-and-pr` | `pr-only`, plus 206 (safe_smart_accounts) and 109 (group_treasury) commits pushed to drupal.org 1.0.x as fast-forwards, no tag | Same as `pr-only`. The new module code reaches production only after the lock follow-up | The drupal.org push can't be taken back: anyone may have fetched it. Fixes are new commits |
| `push-tag-and-pr` | `push-and-pr`, plus public `1.0.0-beta1` tags on both modules (or names Tom gives), and optionally group_treasury's `^1.0@beta` commit | Same as `push-and-pr`. Sites can now install the modules as releases | As `push-and-pr`. A tag can be deleted on drupal.org, but it was public, and a release node may already exist |

Extra answers needed:

- For `pr-only`, `push-and-pr` and `push-tag-and-pr`: open the PR now, or wait for 22.2's first slice (recommended: wait; see "Recommendation" above).
  Recorded as its own line, `PR: now` or `PR: after 22.2 first slice`. With "after", Task 3 does only the drupal.org part (if chosen) and records the PR as a follow-up: rebuild the branch from the newer hub main, then push and open it.
- For `push-tag-and-pr`: the two tag names (default `1.0.0-beta1` each) and "Constraint bump: yes" or "Constraint bump: no".

### What Tom chose, and how it was carried out (2026-11-07)

- **Tom's answer:** push to drupal.org, with no tag, on 2026-11-07. The orchestrator relayed it, and Tom also confirmed it directly to the 21-31 session.
- Recorded as `Chosen: push-and-pr` with `PR: after 22.2 first slice` (the orchestrator's ruling on the PR).
- No tags with the push itself. (Later the same day Tom asked for alpha releases: see § "First releases: 1.0.0-alpha1" below.) group_treasury's constraint bump stays a follow-up (follow-up 7).

**The drupal.org push was run outside this lane.**

- Who: the orchestrator, authenticated to drupal.org as `proofoftom` (Tom's key).
- From where: Tom's laptop, not desktop-dev. This lane holds no drupal.org key and pushed nothing.
- How: fast-forward only, no force, no tags. safe_smart_accounts first.
- What moved:

| Module | drupal.org 1.0.x before | drupal.org 1.0.x after |
|---|---|---|
| safe_smart_accounts | `9cb8e8128668c6ace74afc6790ba39c997e25775` | `4a3ee3f7b78e993d5d162873be82df450c57e555` |
| group_treasury | `57f1b62e60cc29a053280a2ab4f163a892e0adef` | `3d4fa12392e4f6bb2d799cd6744c61696ca5db3c` |

**This lane's re-check (desktop-dev, 2026-11-07T22:16Z):**

- `git ls-remote https://git.drupalcode.org/project/safe_smart_accounts.git refs/heads/1.0.x` prints `4a3ee3f7b78e993d5d162873be82df450c57e555`.
- `git ls-remote https://git.drupalcode.org/project/group_treasury.git refs/heads/1.0.x` prints `3d4fa12392e4f6bb2d799cd6744c61696ca5db3c`.
- `git ls-remote --tags` on both drupal.org URLs prints nothing. 0 tags.
- Read-only fetch, no remote added: `git -C repos/<module> fetch https://git.drupalcode.org/project/<module>.git +1.0.x:refs/remotes/drupal/1.0.x`. It moved `9cb8e81..4a3ee3f` and `57f1b62..3d4fa12`.
- Both pushed heads equal the clones' `21-real-reads` and the hub's `21-real-reads`.
- packages.drupal.org already serves them: `safe_smart_accounts~dev.json` and `group_treasury~dev.json` list `dev-1.0.x` at `4a3ee3f…` and `3d4fa12…`. The release files (`<module>.json`) return 404, as expected with no release.

**What the pushed heads add over the suite-run heads.**

- The suites in § Module state ran at `689c397` / `271427e`.
- The pushed heads are two docs commits later in each module:
  - safe_smart_accounts `68e114b`, `4a3ee3f`: CLAUDE.md, README.md, SERVICE_INTERFACES.md, USERGUIDE.md;
  - group_treasury `70cf379`, `3d4fa12`: CLAUDE.md, README.md.
- No code or test file changed. They fix the stale module docs that 21-VERIFICATION listed (the deleted `SafeApiService` and `SafeBlockchainService`, `TreasuryAccessibilityChecker` and the reconnect path).

**GitHub:** nothing pushed. The PR waits for 22.2's first slice (22.2-05). The orchestrator reviews and pushes it. The stale branch `build/hub-code-97aadbe` (`db465f2`) is not used; 21-47 builds the new one.

**Hub housekeeping:** the module hubs' `21-real-reads` already equal the pushed heads. Their `1.0.x` refs are the orchestrator's to bring up to date.

**Worktrees:** none left over. The plan's `build/21-brick-math-runtime` worktree was never made, and the scratch worktree for `build/hub-code-97aadbe` was removed in Task 1.

### First releases: 1.0.0-alpha1 (Tom's request, made by the orchestrator, 2026-11-07)

- Tom asked for alpha releases after the push. The orchestrator made them on 2026-11-07. This lane made no tag and no release node.
- This replaces D-20c's `1.0.0-beta1` plan: the first releases are `1.0.0-alpha1`.
- Annotated tags, each at exactly the pushed 1.0.x head:

| Module | Tag | Tag object | Points at |
|---|---|---|---|
| safe_smart_accounts | `1.0.0-alpha1` | `f8a16600f2b9ec261e2fc00f5e463337686b7e06` | `4a3ee3f7b78e993d5d162873be82df450c57e555` |
| group_treasury | `1.0.0-alpha1` | `1b8ddbb97631e9b370300ddde9aacdaf44210eac` | `3d4fa12392e4f6bb2d799cd6744c61696ca5db3c` |

- Checked by this lane with `git ls-remote https://git.drupalcode.org/project/<module>.git 'refs/tags/*'` (2026-11-07T22:21Z). Each module has exactly this one tag.
- Fetched read-only into `refs/remotes/drupal/tags/1.0.0-alpha1` in each clone, with no remote added.
- Release nodes:
  - https://www.drupal.org/project/safe_smart_accounts/releases/1.0.0-alpha1
  - https://www.drupal.org/project/group_treasury/releases/1.0.0-alpha1
- group_treasury's own composer.json still requires `drupal/safe_smart_accounts` `^1.0`. No `^1.0@beta` (or `@alpha`) commit was made; follow-up 7 stays open. A stability flag there would have no effect anyway (root-only, see § Release item).

**Standing ruling (orchestrator, 2026-11-07):**

- Tag the next alpha (`1.0.0-alpha2`, then `alpha3`…) at the end of each phase that changes these modules.
- Beta waits for three things: Phase 26, the live nightly (21-46), and a pilot.

## Lock bump (21-47)

Acted on: `Chosen: push-and-pr`, plus the orchestrator's alpha ruling (2026-11-07): pin `drupal/safe_smart_accounts:^1.0@alpha` and `drupal/group_treasury:^1.0@alpha`, resolving to `1.0.0-alpha1`.

### Targets

| Module | Locked version | Tag object | Tag commit (= drupal.org 1.0.x head) | Zip sha1 (lock and ftp.drupal.org) |
|---|---|---|---|---|
| safe_smart_accounts | `1.0.0-alpha1` | `f8a16600f2b9ec261e2fc00f5e463337686b7e06` | `4a3ee3f7b78e993d5d162873be82df450c57e555` | `9bc800356395918ee5ab999c346cc9bd9f20d940` |
| group_treasury | `1.0.0-alpha1` | `1b8ddbb97631e9b370300ddde9aacdaf44210eac` | `3d4fa12392e4f6bb2d799cd6744c61696ca5db3c` | `1cbd303f429daf0124fc9110dd7be39fb52a2904` |

- Tags fetched read-only into `refs/remotes/drupal/tags/1.0.0-alpha1` in each clone. No remote added.
- **The lock's `source.reference` is the tag name `1.0.0-alpha1`, not a SHA.** packages.drupal.org publishes tagged releases that way. The SHA check is done two other ways:
  - the tag peels to `4a3ee3f` / `3d4fa12` (`git rev-parse refs/remotes/drupal/tags/1.0.0-alpha1^{commit}`);
  - each release zip equals `git archive` of that commit, except `LICENSE.txt` and the packaging lines drupal.org adds to every `.info.yml` (`version: '1.0.0-alpha1'`, `project`, `datestamp`). Checked with `diff -r` on both zips.
- Both zips contain `tests/`.

### packages.drupal.org

- `~dev.json` listed `dev-1.0.x` at `4a3ee3f` / `3d4fa12` right after the push.
- `<module>.json` (releases): group_treasury listed `1.0.0-alpha1` from the first check (22:22Z). safe_smart_accounts stayed 404 until 23:21:47Z.
- The cause was a CDN negative cache: the 404 was a cache `HIT` with `age` counting from 22:21Z, while a cache-busting query already returned the release. No workaround was used; the lane waited for the cache to expire (about 60 minutes after the tag, the plan's own limit; the orchestrator's limit was about 30).

### What changed in fresh3

Two commits, both lock-only Composer runs (`--no-install --no-plugins`, php8.3, Composer 2.11.1, in the fresh3-p21 webserver image):

1. `1657a1cc`: composer.lock only. dev-1.0.x `f5593a6` => `4a3ee3f`, `80ee45e` => `3d4fa12`. Dry run: `Lock file operations: 0 installs, 2 updates, 0 removals`. Nothing else in the lock moved; content-hash unchanged. Made before the alpha ruling arrived.
2. `6e42acd4`: composer.json and composer.lock (orchestrator ruling). `^1.0` => `^1.0@alpha` for both. Lock: dev-1.0.x => `1.0.0-alpha1`. Dry run: `0 installs, 2 updates, 0 removals`.
   - Changed in the lock: the two package objects, `content-hash` (`4f1e6f49…` => `aa72a5f7…`), and two new `stability-flags` entries (`drupal/group_treasury: 15`, `drupal/safe_smart_accounts: 15`; 15 = alpha). The flags come straight from the `@alpha` constraint, like the content-hash.
   - Everything else is identical to the lock before 21-47 (jq -S compare with those three things removed).
   - `composer validate --no-check-publish --no-plugins` exits 0 (the two existing `-dev` pin warnings only).

Pins before and after:

| Module | Before 21-47 | After |
|---|---|---|
| safe_smart_accounts | dev-1.0.x `f5593a6` (2025-12-29) | `1.0.0-alpha1` (`4a3ee3f`) |
| group_treasury | dev-1.0.x `80ee45e` (2025-12-13) | `1.0.0-alpha1` (`3d4fa12`) |

Dry-run output: `gates/21-47-composer-dry-run.txt` (both runs).

### Suites on the 13.1 lock, from Composer's install

fresh3-p21 was refreshed to fresh3-work's lock (byte-identical): Open Social 13.1.0, core 10.6.21.

- The SSA and GT links to the clones were removed first, and the module dirs then deleted, so Composer installed the release zips fresh (dist, no `.git`). `diff -r` against the downloaded zips is empty. siwe_login stays linked to the lane clone.
- Suites ran on `html/modules/contrib/<module>/tests`, not on `repos/`.

| Suite | 21-31 (clones at `689c397` / `271427e`, OS 13.0.2) | 21-47 (1.0.0-alpha1 zips, OS 13.1.0) |
|---|---|---|
| safe_smart_accounts | OK, 722 tests, 11006 assertions | OK, 722 tests, 11006 assertions (`SSA_EXIT 0`) |
| group_treasury | OK, 217 tests, 7897 assertions | OK, 217 tests, 7897 assertions (`GT_EXIT 0`) |

- An earlier run on the dev-1.0.x source install (`1657a1c`, same commits) gave the same counts. It is kept in the session scratchpad only; the gates files hold the alpha1 run.
- Raw output: `gates/21-47-ssa-full.txt`, `gates/21-47-gt-full.txt`.
### The e2e suite on the locked code

E2E run (21-47): 20261107T233740Z passed (both networks, `tests/e2e/run.sh all`, exit 0)

- Before the build, each clone's HEAD was checked against the locked commit. Both are clean and equal: safe_smart_accounts `4a3ee3f` (tag `1.0.0-alpha1`), group_treasury `3d4fa12` (tag `1.0.0-alpha1`). No composer.json-only difference either.
- The site's SSA and GT links were removed under `flock -w 1800 tests/e2e/.state/fresh3-e2e.lock` (`rm --` on the two links only).
- `build.sh --reinstall` exited 0 (`gates/21-47-e2e-build.txt`, `BUILD_EXIT 0`, 99 s). Composer installed both `1.0.0-alpha1` zips, then build.sh relinked the clones.
- Checks after the build:
  - the site's `vendor/composer/installed.json`: both modules `1.0.0-alpha1`, zip sha1 `9bc8003…` and `1cbd303…`; Open Social 13.1.0, core 10.6.21;
  - links read `../../../repos/<module>` again;
  - the fixture module is off (no `safe_smart_accounts_rpc_fixture:` line in core.extension);
  - `check-entity-column-drift.php` prints OK.
- Site identity (`tests/e2e/.state/site-identity-fresh3-e2e.json`): fresh3 `6e42acd`, safe_smart_accounts `4a3ee3f`, group_treasury `3d4fa12`, siwe_login `e929122` (`git clone --shared`), installed 2026-11-07T23:25:27Z.
- **The one known difference from production:** siwe_login. The e2e site runs the lane clone at `e929122` (beta8 plus 7 commits; standing ruling). The lock pins `1.0.0-beta8`.

| Network | 20261107T194300Z (21-30 addendum) | 20261107T233740Z (21-47) |
|---|---|---|
| ethereum_sepolia | 15 pass, 1 skipped | 15 pass, 1 skipped (Playwright: 26 passed, 1 skipped) |
| base_sepolia | 15 pass, 1 skipped | 15 pass, 1 skipped (Playwright: 26 passed, 1 skipped) |

- The skipped step on each network is link (b), fork mode only, as before.
- No flake, no retry.

**Note for the next lock move.** On the first `composer install` after the lock moves, a lane that links SSA or GT fails with "The .git directory is missing". Remove the links first, as here. Today only fresh3-e2e and fresh3-p21 link them; fresh3-p222, fresh3-desk and fresh3-a11y have real directories. With a tagged release there is a second step in fresh3-p21: a source install switched to a tag stays a git checkout, so delete the real module dirs too if the suites must run on the release zip.

### Hub push and replay (21-47)

- Hub main had moved to `54a80f6` (22.2-15). Two plan stop rules fired before the push; the orchestrator ruled on both (2026-11-07):
  - `patches/gemini-provider-reset-content-parts.patch` changed on the hub (`9cb9232`, 22.2-15). Ruling: replay as-is, no rebuild or rerun. No Phase 21 module suite or e2e spec touches gemini_provider, the lanes deny server-side AI calls through settings.local.php, and the patch belongs to 22.2's evidence. **Identity difference:** fresh3-e2e and fresh3-p21 were built with the old patch.
  - `.planning/config.json` changed on the hub while dirty here. The working copy was a superset of the hub's version. Ruling: back it up, revert it for the replay, restore it after. sha256 before and after: `e1931552f5b031a28e6a166f2ae3667aa36f39d1d63da285a4d3e8fa5883b303` (match). It stays dirty and uncommitted.
- rebase-own.sh replayed the six local commits onto `54a80f6`, then the hub took a fast-forward push (`54a80f6..ce4df5a`).
- Old local SHA → hub SHA:

| Commit | Local | On hub main |
|---|---|---|
| lock dev-1.0.x | `1657a1c` | `9881816` |
| 21-31 alpha1 record | `1865ba9` | `4f51e60` |
| lock 1.0.0-alpha1 (`^1.0@alpha`) | `6e42acd` | `d2f72e4` |
| lock bump record, suites | `e0fa68d` | `c9e2102` |
| e2e run | `e465954` | `41ef92b` |
| resume point | `c59c7bc` | `ce4df5a` |

- The SHAs in the sections above, in the gates headers and in INDEX.md (`6e42acd`, `1657a1c`) are the pre-replay ones the runs saw. Their composer.json and composer.lock equal `d2f72e4`'s and `9881816`'s.
- Task 1's verify #1 passes (both lock entries are fetched tags). Task 2's verify #2 passes (the run is indexed, every step passed or skipped, the lock commit is on hub main).

### The GitHub PR (21-47 Task 3: skipped by ruling)

- The orchestrator will build one combined, code-only PR from hub main itself, after 22.2-05 lands (ruling 2026-11-07). This plan built no PR branch.
- A scratch branch was started (`build/hub-code-ce4df5a`, no commit, still at GitHub main `02655f6`) before the ruling arrived. It and its worktree were deleted unused. Nothing was pushed.
- GitHub main is still `02655f63fbeece0dc580eaa0fa1ec52776e33aeb` (`git ls-remote`), with the old pins `f5593a6` / `80ee45e`. Production gets the alpha1 code when the orchestrator's PR merges and the image rebuilds.
- 22.2-05 is not ticked in ROADMAP.md yet.
