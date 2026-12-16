---
phase: 21-real-safe-reads-balances
plan: 28
subsystem: a11y, safe_smart_accounts, group_treasury, localnodes_web3
status: complete
tags: [a11y, axe, criterion-7, playwright, CHAIN-01, CHAIN-03]
requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-08 RPC fixture module; 21-40 lane site scripts; 21-26, 21-27, 21-32 and fixes 1 to 13 (the current screens)"
provides:
  - "tests/a11y: LN_A11Y_RESULTS_DIR in helpers/axe.ts; seed-treasury.php; helpers/treasury.ts; treasury.spec.ts (34 states); treasury-member.spec.ts (6 states)"
  - "a11y/: 40 axe results JSON files and README.md (0 serious, 0 critical on every state)"
  - "Fixes: status badge colours (fresh3 a235c8a); network radios' fieldset is a radiogroup (SSA 7ca27ff, GT c1c06ef)"
  - "fresh3-p21-a11y: built, fixture module on, scenario ok, registry entries back with their UUIDs, ready for 21-29"
affects: [21-29, 21-30, 21-31]
tech-stack:
  added: []
  patterns: ["fake EIP-1193 provider via addInitScript", "flowPanel.mount(...).setState(1) for panel first steps", "server-rendered lazy-builder preview injected for the loading state"]
key-files:
  created:
    - tests/a11y/seed-treasury.php
    - tests/a11y/helpers/treasury.ts
    - tests/a11y/treasury.spec.ts
    - tests/a11y/treasury-member.spec.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/a11y/README.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/a11y/axe-*.json (40)
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-28-radiogroup-red.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-28-link-radiogroup-red.txt
  modified:
    - tests/a11y/helpers/axe.ts
    - tests/a11y/playwright.config.ts
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/css/treasury.css
    - repos/safe_smart_accounts/src/Form/SafeAccountFormTrait.php
    - repos/safe_smart_accounts/src/Ui/SafeUi.php
    - repos/safe_smart_accounts/tests/src/Kernel/SafeAccountCreateFormTest.php
    - repos/group_treasury/src/Form/TreasuryLinkForm.php
    - repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php
key-decisions:
  - "Badge colours are a token-only rule in localnodes_web3/treasury (the theme layer the module CSS already points to); no new colour"
  - "The radiogroup role is added by a pre-render after core's own, so it lands on the fieldset only"
  - "Wallet panel errors come from 'Finish setting up the group fund' on the pending fund's page, so the run creates nothing"
  - "The loading state is the server-rendered skeleton injected in place of the card, because big_pipe is off"
metrics:
  started: 2026-11-07T11:12Z
  completed: 2026-11-07
estimate:
  tokens: 100000
actuals:
  tokens: 21000     # chars/4 over the diffs: tests/a11y (seed 15 KB, specs 23 KB, helper 3 KB, axe/config 1 KB), treasury.css 1 KB, SSA and GT code and tests 4 KB, README 9 KB; the 40 JSON files are generated
  tasks: 3
  commits: 9        # MEASURED: fresh3 own commits cb42c6a, a235c8a, be8a5c5, 68d364e plus this docs commit = 5 (the ledger range b31ce83..HEAD also holds other lanes' commits); SSA 415150a..7ca27ff = 2; GT 5b62332..c1c06ef = 2
plan_head_before: "fresh3 b31ce834ff422d40c462cca9d7365b4d00c9ee53; SSA 415150ac596f44f57af606ba98d6ec9d75225c0f; GT 5b62332ef00175e7e5d51531707c0ad45a1151b0"
plan_head_after: "fresh3 this docs commit; SSA 7ca27ff; GT c1c06ef"
---

# Phase 21 Plan 28: axe on every reachable group fund state Summary

**All 40 reachable states of T1 to T8, plus the three wallet panel errors, have 0 serious and 0 critical axe violations. Two real findings were fixed on the way: unreadable status badges, and an invalid ARIA attribute on the Network radios. The run also found a product bug that stops "Save approval settings" from saving when JavaScript is on. That one is reported, not fixed.**

## Commits

fresh3 main (pushed to the desktop hub):
1. `cb42c6a` test(21-28): Phase 21 a11y harness and first state (Task 1)
2. `a235c8a` fix(21-28): status badges take their token pairs (axe color-contrast)
3. `be8a5c5` test(21-28): Phase 21 a11y states (Task 2)
4. `68d364e` test(21-28): the unlink modal is audited once its fade-in has finished
5. this docs commit: the README, the 40 results files, the RED evidence and this SUMMARY (Task 3)

repos/safe_smart_accounts, 21-real-reads (pushed):
1. `219baa2` test: the network radios' fieldset is a radiogroup (RED)
2. `7ca27ff` fix: the network radios' fieldset is a radiogroup

repos/group_treasury, 21-real-reads (pushed):
1. `6eb8510` test: the link form's network fieldset is a radiogroup (RED)
2. `c1c06ef` fix: the link form's network fieldset is a radiogroup

## The site

- **fresh3-p21-a11y**, built by `LN_SITE_PROJECT=fresh3-p21-a11y bash tests/e2e/site/build.sh` (121 s, exit 0).
- Clean `site:install social`, then localnodes_platform and localnodes_web3, from committed HEADs.
- Identity at the final run: fresh3 `68d364e`, SSA `7ca27ff`, GT `c1c06ef`, siwe_login `e929122` (`git clone --shared`). Installed 2026-11-07 11:14:48 UTC.
- **D-18 guard check:** exit 0 before the build and exit 0 again after it (`D18_EXIT=0` both times). Only then: `drush en safe_smart_accounts_rpc_fixture -y`.
- `node_modules` in the site dir is a symlink to fresh3-work's. Nothing was installed.
- **Free disk:** 38 GB before the build (39,541,484 KB available), 37 GB after (38,356,724 KB). 37 GB at the end.
- **Kept for 21-29** (ruling): not deleted.

## Results

- Final run: `40 passed (1.3m)`, on the committed code above.
- Every state: 0 serious, 0 critical, 0 moderate, 0 minor (inside the scope `#block-socialblue-content` + `h1`; the modal's own `.ui-dialog`).
- The per-state table, the methods and the hand-off are in `a11y/README.md`.

| Group of states | States | Serious | Critical |
|-----------------|--------|---------|----------|
| T1 organizer (filled, last-known, never read, wrong network, one token failed, refresh refused, loading, setup not finished, setup didn't finish, network not set up, empty, unlink modal) | 12 | 0 | 0 |
| T1 member (empty, filled, setup not finished) | 3 | 0 | 0 |
| T3 (empty, format error, read failed, no networks) | 4 | 0 | 0 |
| T4 (group form, personal form, receipt panel step 1, two no-networks) | 5 | 0 | 0 |
| T5 (empty, error, member) | 3 | 0 | 0 |
| T6 (approver, ready for the organizer, waiting after reload, approval panel, send panel, member) | 6 | 0 | 0 |
| T7 (settings, failed save) | 2 | 0 | 0 |
| T8 (steward with a failed read, member empty) | 2 | 0 | 0 |
| Wallet panel (no wallet, refused, wrong network) | 3 | 0 | 0 |
| **Total** | **40** | **0** | **0** |

## Fixes made

1. **Status badges were unreadable** (color-contrast, serious, 1.11:1).
   - Every payment and fund badge had the theme's white text on a light grey fill.
   - The module marks each badge with its variant class only (21-20), and nothing in the theme layer coloured them yet (a carried item).
   - Fix: token-only rules in `localnodes_web3/css/treasury.css`. Each variant takes the `--ln-*` pair `ln-tokens.css` already gives `.badge-*`: attention = amber with dark text, success, danger, neutral. No new colour.
   - fresh3 `a235c8a`.
2. **The Network radios had an invalid ARIA attribute** (aria-allowed-attr, critical, on T3 and T4).
   - Drupal core puts `aria-required="true"` on a required radios fieldset. ARIA allows it only on a radiogroup.
   - Fix: a pre-render after core's own adds `role="radiogroup"` to the fieldset. The radios themselves are untouched, and it's still announced as required.
   - safe_smart_accounts: `SafeUi::preRenderRadiogroup()`, used by `SafeAccountFormTrait::buildNetworkField()` (personal and group set-up). RED `219baa2`, GREEN `7ca27ff`.
   - group_treasury: TreasuryLinkForm builds its own radios, so it uses the same pre-render. RED `6eb8510`, GREEN `c1c06ef`.
   - **Note:** GT `c1c06ef` calls a method new in SSA `7ca27ff`. The two ship together (GT requires `drupal/safe_smart_accounts ^1.0`).

## TDD evidence (the two module fixes)

| Pair | RED (from the runner) | GREEN |
|------|-----------------------|-------|
| SSA radiogroup (`219baa2`) | `Tests: 22, Assertions: 409, Failures: 1` (`'radiogroup'` expected, `''` actual) | `7ca27ff`: OK (22 tests, 411 assertions) |
| GT link form radiogroup (`6eb8510`) | `Tests: 31, Assertions: 1283, Failures: 1` (same) | `c1c06ef`: OK (31 tests, 1285 assertions) |

Evidence: `tdd-red/21-28-radiogroup-red.txt`, `tdd-red/21-28-link-radiogroup-red.txt`.

## Verification

| Check | Result |
|-------|--------|
| Task 1 verify 1 (treasury.spec.ts on the site) | Covered by the final run: all treasury.spec.ts tests pass |
| Task 1 verify 2 (`axe-treasury-filled.json` exists; Phase 22's smoke spec with an empty `LN_A11Y_RESULTS_DIR`) | JSON present; smoke `2 passed` (its axe test is Phase 22's expected failure); the site's Phase 22 result file restored with `git checkout -- .planning` |
| Task 1 acceptance: `grep -c LN_A11Y_RESULTS_DIR tests/a11y/helpers/axe.ts` | 3 |
| Task 2 verify (`--list`, treasury lines >= 40) | 40 |
| Task 3 verify 1 (both specs) | `40 passed (1.3m)` |
| Task 3 verify 2 (hand-off) | Passes with one substitution (see deviation 4): fixture module enabled (`moduleExists` = 1), scenario `ok`, both registry UUIDs equal the backup's, README has the table |
| SSA Kernel: SafeAccountCreateFormTest, SafeUiRenderTest | OK (22 tests), OK (31 tests) |
| GT Kernel: TreasuryLinkFormTest, TreasuryCreateFormTest | OK (31 tests), OK (19 tests) |
| Full suites (SSA 7ca27ff, GT c1c06ef, on fresh3-p21) | safe_smart_accounts `OK (690 tests, 10262 assertions)`; group_treasury `OK (211 tests, 7754 assertions)`; vitest tests/web3 `125 passed (125)` (no JS changed) |
| phpcs on the changed files | No new findings. SafeUi.php is clean. The remaining ones are older lines (SafeAccountFormTrait.php line 22 and 480 to 603 comments; TreasuryLinkForm.php 149 and 460, which were 148 and 453 before this plan's lines) |

## New user-facing strings (for 21-29's copy review)

None. The fixes change colours and an ARIA role only.

## Deviations from Plan

1. **[Rule 3] Another lane edited tests/a11y at the same time.** At the precondition check the harness was clean. Later, a Phase 22 lane had uncommitted changes in `playwright.config.ts` (it added `titles.spec.ts` to the same `STEWARD_SPECS` line) and six other specs.
   - I didn't touch their hunks. My two spec names are on their own lines (`STEWARD_SPECS.push(...)`, `MEMBER_SPECS.push(...)`).
   - My fresh3 commits were made through a private git index (HEAD plus only my files; for the config, HEAD plus only my three lines). So no other lane's change went into them, and the shared index and working tree stayed as they were.
2. **[Rule 3] One file beyond the plan's list:** `tests/a11y/helpers/treasury.ts` (drush, scenario and snapshot helpers shared by both specs).
3. **[Instruction] build.sh touched the e2e lane's state.** `build.sh` ends with `fork.sh connect all`. The e2e lane's two anvil containers were running, so they joined `ddev-fresh3-p21-a11y_default`, and `.network` in `tests/e2e/.state/forks-run.json` was rewritten to that network.
   - I disconnected both anvils from my network at once. They stay on their own networks.
   - I didn't edit the JSON. Only `fork.sh status` reads that field, and the e2e lane's next connect rewrites it.
4. **[Rule 3] `drush pml` can't see the fixture module.** The module is `hidden: true`, and Drush 13's `pml` leaves hidden modules out. So the plan's Task 3 check `pml ... | grep safe_smart_accounts_rpc_fixture` can never pass. I checked with `moduleExists()` instead. See open decision 2: the same blind check guards the live run.
5. **Wallet panel errors come from "Finish setting up the group fund"** on the pending fund's own page (safe-deployment.js), not from "Set up group fund". With JavaScript, "Set up group fund" first saves a pending fund by AJAX (fix 11), so the run would create funds and not repeat cleanly. The panel and its error copy are the same.
6. **Loading skeleton: the fallback method.** `big_pipe` is not enabled on the distribution, so the card's skeleton never streams. The spec injects the server-rendered preview in place of the card (README). See open decision 3.
7. **T7 failed save needs a workaround for a product bug.** The spec removes the in-flight marker before pressing Save. See open decision 1.
8. **T8 for the member is the empty state.** The listing shows a person's own accounts and the funds they approve for; a plain member has neither.
9. **"Setup didn't finish" is the no-address variant** ("No group fund was created on the public record."), as the plan's seed line says. The other variant ("We couldn't confirm the group fund was set up.", when an address is still claimed) is reachable but wasn't in the plan's list, so it isn't audited.
10. **The unlink modal is audited after its fade-in.** The first run read its colours mid-animation (2.1 to 2.6:1). Settled, it has no finding.
11. **T8 steward failed once in the first full run.** The Old card didn't show its failed read. Rerun alone, and in the final full run, it passed. I couldn't reproduce it, so I left the test strict (no extra cache clearing).
12. **A seed bug, fixed in the seed:** the first seed stored `salt_nonce` as a string, and `getSaltNonce(): int` threw a 500 on approval settings. Not a product bug.

No conflict with fixes 1 to 13 or the "Fund" tab: the specs audit the current screens and current copy.

## Open decisions (for the orchestrator)

1. **Product bug: "Save approval settings" never saves when JavaScript is on.** (Severity: high.)
   - `safe-configuration-manager.js` `handleConfigurationSubmit()` disables the button inside the submit event (`flowPanel.inFlight`).
   - A disabled submitter isn't sent, so the post has no `op`. Drupal then takes the form's first button: the first "Remove ‹name›" (or "Add another organizer").
   - Result: nothing is saved, no message shows, and the first approver row disappears from the form. Traced on the site: the triggering element was `signers][additional_signers][0][remove]`.
   - The other in-flight handlers (transaction-form.js, treasury-forms.js) already defer with `setTimeout(0)` for exactly this reason.
   - Recommendation: fix it now in the main lane, test-first (a vitest that the submitter's value is still in the posted form data, or that `inFlight` runs after the submit task), before 21-30's run.
2. **The fixture module's off-check is blind.** Its README tells 21-29 and 21-30 to confirm it's off with `drush pml | grep rpc_fixture`. Because the module is hidden, that prints nothing even while it's on.
   - Recommendation: check with `drush php:eval 'echo (int) \Drupal::moduleHandler()->moduleExists("safe_smart_accounts_rpc_fixture");'` or `drush config:get core.extension module.safe_smart_accounts_rpc_fixture`, and fix the README.
3. **big_pipe is off on the distribution.** The group fund card's lazy builder therefore renders inside the page response. The page waits for the chain read (up to 8 s per RPC address), and the skeleton (T1 Loading) is never shown.
   - Options: enable `big_pipe` in localnodes_platform, or accept and update 21-UI-SPEC T1 "Render".
4. **build.sh on fresh3-p21-a11y attaches the e2e chains** (deviation 3). Suggest `fork.sh connect` only for fresh3-e2e. build.sh belongs to the e2e lane, so I didn't change it.
5. **Teardown after 21-29:** if the anvils are attached to `ddev-fresh3-p21-a11y_default` again, disconnect them before `ddev delete`, or the network removal can fail.

## Steps skipped under the lane rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used. Commits are pathspec-only, or made through a private index (deviation 1).
- ROADMAP had no other uncommitted hunk, so `roadmap update-plan-progress 21` was run. It ticked 21-28 and also 21-45 (its SUMMARY exists) and wrote 42/46. 21-45 was unticked again by hand, so Phase 21 reads **41/46**.
- One WINDOWS.md entry added (#36, deviation): the T7 failed-save workaround, so the Save bug stays visible at ship time.
- Pushes went to the desktop hub only. When the hub had moved, my own commits were replayed on it (rebase-own.sh).

## Known Stubs

None.

## Threat Flags

None. The fixes change CSS and one ARIA role. The fixture module stays on fresh3-p21-a11y only, which is a local DDEV site (D-18 checked).

## Self-Check

## Self-Check: PASSED

- FOUND: a11y/README.md, 40 `a11y/axe-*.json` files, `tdd-red/21-28-radiogroup-red.txt`, `tdd-red/21-28-link-radiogroup-red.txt`, `tests/a11y/seed-treasury.php`, `tests/a11y/helpers/treasury.ts`, `tests/a11y/treasury.spec.ts`, `tests/a11y/treasury-member.spec.ts`.
- FOUND (fresh3 HEAD ancestors): cb42c6a, a235c8a, be8a5c5, 68d364e.
- FOUND (SSA HEAD ancestors): 219baa2, 7ca27ff.
- FOUND (GT HEAD ancestors): 6eb8510, c1c06ef.
