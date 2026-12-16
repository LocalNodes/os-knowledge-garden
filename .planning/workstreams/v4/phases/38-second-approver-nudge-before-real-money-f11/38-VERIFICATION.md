---
phase: 38-second-approver-nudge-before-real-money-f11
verified: 2026-11-24T00:00:00Z
status: passed
score: 5/5 must-haves verified; area suite green on the final ref (lead re-run, below)
covered_files:
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-01-PLAN.md"
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-01-SUMMARY.md"
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-02-PLAN.md"
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-02-SUMMARY.md"
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-03-PLAN.md"
  - ".planning/workstreams/v4/phases/38-second-approver-nudge-before-real-money-f11/38-03-SUMMARY.md"
  - "tests/e2e/helpers/treasury.ts"
covered_digest: "v4:sha256:e661b0840fa12beb635c0f81126fd85d3c14538ba3b80b24e40b7b797402baa9"
behavior_unverified: 0
overrides_applied: 0
human_verification: []
owner_look_not_a_gate:
  - "Real-browser look of the nudge and Not now (BigPipe on) for the owner's later eye (H6); 38-VALIDATION Manual-Only says not a gate."
---

# Phase 38: Second-approver nudge before real money (F11) Verification Report

**Phase Goal:** An organizer whose group fund has only one person who can approve payments is nudged, never blocked, to add a second one: on the fund screen while practising, and on the set-up and link forms before a fund goes to real money.
**Verified:** 2026-11-24, module ref `c05df69b2b993a39edeb46715617115058eba26b` (base `3590ed3`), main repo commit `b2209f1f` for the e2e helper. A code-review fix round may still change code; this report covers that ref only.
**Status:** passed (lead re-verification on the final ref, see the last section)
**Re-verification:** No, initial verification.

Evidence rule: no test was run by the verifier (load limit). Every "test passes" claim is "from SUMMARY, re-run by lead on final ref pending". Code claims below are from reading `git -C repos/group_treasury diff 3590ed3 c05df69` and the files at c05df69.

## Goal Achievement

### Observable Truths (ROADMAP S1-S5)

| #  | Truth | Status | Evidence |
| -- | ----- | ------ | -------- |
| S1 | A person who can manage the group fund sees "Add a second person who can approve payments" on a one-approver fund's card with a way to choose a second approver; members never see it; two or more approvers show nothing | VERIFIED (code); tests from SUMMARY | `TreasuryViewBuilder::lazyCard()` sets `$may_nudge` only when `nudge->isEnabled()` and `$group->hasPermission('manage group_treasury', $this->currentUser)` (permission, not role; permission exists in `group_treasury.group.permissions.yml:21`). `ApproverNudge::state()` returns NULL unless the normalised owner list has exactly one entry. Heading string and "Choose a second approver" link (first route in config `member_page_routes` that exists, generates from the group alone and the viewer may open; text-only fallback) are in `approverNudge()`/`memberPageUrl()`. Rendered in the twig right after the approvers list. Tests: `testManagerSeesNudgeOnOneApproverFund`, `testMemberNeverSeesNudge`, `testTwoApproversShowNothing`, `testChooseLinkOpensFirstUsableRoute`, `testTextOnlyWhenNoRouteFits`, `testCustomRoleHolderSeesNudge`; ApproverNudgeCardTest `OK (21 tests, 672 assertions)` from 38-01/02/03 SUMMARY. |
| S2 | "Not now" hides it for that person and that fund only; a newly linked fund nudges again | VERIFIED (code); tests from SUMMARY | `ApproverNudgeDismissals` stores user.data `approver_nudge_dismissed:<safe id>` for `$viewer->id()` (the current user passed by `TreasuryApproverNudgeForm`, never input) and invalidates tag `group_treasury_approver_nudge:<uid>:<safe id>`; anonymous is a no-op. The flag hides both states (`may_nudge` goes FALSE before `state()` is called). The form re-checks `manage group_treasury` on the server and stores nothing otherwise. A new fund has a new safe id so it nudges again. Tests: `testNotNowHidesItForThatPersonAndFund`, `testNewlyLinkedFundNudgesAgain`, `testWaitingStateDismissalIsPerPersonAndPerFund`, `testMemberSubmitStoresNothing`, `testAnonymousDismissStoresNothing`, `testDismissedCardKeepsItsCacheMetadata`; ApproverNudgeDismissTest `OK (7 tests, 292 assertions)` from SUMMARY. |
| S3 | While a second approver is proposed but not yet in place, the nudge says so and links the change | VERIFIED (code); tests from SUMMARY | `state()` projects live owner changes (`_group_treasury_live_owner_changes` + `_group_treasury_after_live_changes`, no RPC) in nonce order and returns `waiting` with the first change after which two or more approvers stand. Card shows "A second approver is on the way. It takes effect once the current approver approves and sends the change." and a "See the change" link to `group_treasury.transaction_view` when the viewer may open it. Swaps of the one owner and re-adds keep the plain nudge. Tests: `testPendingAdditionShowsWaitingAndLinksTheChange`, `testReplacedAdditionShowsPlainNudge`, `testSwapOfTheOneOwnerShowsPlainNudge`, `testReAddOfSameOwnerShowsPlainNudge`, `testLowestNonceAdditionIsLinked`, `testSwapThenAdditionLinksTheAddition`. Known gap (sent-but-unconfirmed change shows the plain nudge) is accepted in D-03 and logged as todo `2026-11-24-p38-sent-approver-change-not-detected.md`. |
| S4 | The set-up and link forms show a non-blocking notice when the chosen network is not a test one; nothing on shipped test networks changes | VERIFIED (code); tests from SUMMARY | `FundNotices::beforeRealMoney()` builds an info alert (no `role`, no input, no confirm step) only when `enabled !== FALSE` and some offered network has `isTestnet() === FALSE`; wired in `TreasuryCreateForm` and `TreasuryLinkForm` at weight -90; the wizard step inherits via `parent::buildForm()` (`TreasuryWizardStepForm` diff is empty per 38-03 SUMMARY). The decision reads only `isTestnet()`, no name, id or address. `config/install` holds only `group_treasury.approver_nudge.yml` (`enabled`, `member_page_routes`); no network entity, no `is_testnet` there. Tests: `testRealMoneyNoticeOnNonTestNetwork`, `testNoRealMoneyNoticeOnTestNetworks`, `testRealMoneyNoticeFollowsEnabled`, `testRealMoneyNoticeDoesNotBlockLinking` (submits the link with the notice showing). TreasuryCreateFormTest `OK (22 tests, 1109 assertions)`, TreasuryLinkFormTest `OK (32 tests, 1354 assertions)` from SUMMARY. A red run (`FAILURES! Tests: 2, Assertions: 90, Failures: 2.`) is recorded for the new create-form tests with the form lines removed. |
| S5 | No member-facing text claims payments need several people (F20), and none uses wallet or chain words (F13, W1); web3-off sites untouched | VERIFIED for F20 and for all strings this phase adds; OPEN question on one pre-existing "wallet" clause (see Human Verification 1) | F20: the claim is gone from every source string (grep over `src`, templates, module, js, yml of the module finds no "several organizers/people/approvers" outside the guard test); replaced in the fund card intro, set-up card intro, organizer empty state and both set-up intros by "The people your group chose approve each payment."; e2e helper `tests/e2e/helpers/treasury.ts` follows (commit `b2209f1f`). New strings (nudge heading, body, waiting sentence, "See the change", "Choose a second approver", "Not now", the help line, the real-money notice) contain none of wallet/chain/network/token/Safe/signer/owner; `testNudgeCopyHasNoChainWordsOrPrimary` asserts this for both states. The help line says "making them an organizer" (allowed by D-20, a today-path hint only). Web3-off: only `localnodes_web3` depends on `group_treasury` (38-03 SUMMARY static check); no entrypoint change. Not met literally: `TreasuryCreateForm` non-sponsored intro still reads "...Choose who approves, then confirm it in your wallet." (pre-existing clause, kept on purpose, todo `2026-11-24-p38-u7-alert-wallet-word.md`). |

**Score:** 5/5 truths verified in code; 0 behavior-unverified by the verifier's own rule (state transitions in S2 and S3 each have a named kernel test; results are from SUMMARY, not re-run by the verifier).

### Specific checks requested

| Check | Result | Evidence |
| ----- | ------ | -------- |
| D-01: owners from the snapshot, never `_group_treasury_chain_owners` | PASS | `grep chain_owners` over the module diff: no hit. `lazyCard()` passes `$result->record['owners']` and `['threshold']` into `ApproverNudge::state()`; `normalizeOwners()` lowercases and de-duplicates locally. Shown when `hasValues()` (fresh or last known); `testLastKnownReadStillShowsNudge` asserts no messenger message (from SUMMARY). |
| D-02: `ApproverNudge` writes nothing | PASS | Class reads config, entity storage (via the module's read helpers) and the route provider; no `set`, `save`, `delete`, invalidation or messenger call. Writes are in `ApproverNudgeDismissals` only. 38-02 SUMMARY records `git log ... src/Service/ApproverNudge.php` has no 38-02 commit. The helpers it calls (`_group_treasury_live_owner_changes`, `_group_treasury_known_chain_nonce`) only query and read the stored snapshot. |
| D-20: no organizer=approver logic | PASS | No code path checks, grants or names an organizer role. Module diff mentions "organizer" only in the help-text string and docblocks stating it is not logic. Visibility is `manage group_treasury` permission; the link comes from config route names. |
| Member never sees nudge | PASS | Permission gate in `lazyCard()` before the form is built or `state()` runs; `testMemberNeverSeesNudge`; `testMemberSubmitStoresNothing` for the POST. |
| Dismissal per person per fund, both states | PASS | See S2. |
| Banned words in new member-visible strings | PASS | See S5. The only member-visible "wallet" is the pre-existing set-up intro clause. |
| No non-test network in `config/install` | PASS | `config/install` contains one file (`group_treasury.approver_nudge.yml`); `grep` for network/testnet in it is empty. Kernel tests flip `is_testnet` on a fixture instead. |
| No `hook_update_N` added | PASS | Module diff adds no `hook_update`; `group_treasury.install` is not in the diff (existing 9001-9003 are unchanged). |
| `NoVoteClaimCopyTest` proven to fire | PASS (from SUMMARY; not re-run) | Test file (read): `testPlantedClaimsAreReported` writes a scratch tree with the old claim in `t()`, "Both must agree...", a Twig "Two people have to approve...", plus decoys (comment, k-of-n line, "Right now one person approves...") and `assertSame`s exactly three hits; `testModuleCopyMakesNoClaim` asserts more than 100 strings scanned and zero violations. 38-03 SUMMARY records the real-tree proof: old claim planted back in a real set-up string gave `FAILURES! Tests: 2, Assertions: 3, Failures: 1.`, restored byte-identical. `GuardScanner::userStrings` covers `t()`, `new TranslatableMarkup`, Twig `|t` and `{% trans %}`, so the view-builder strings are in scope. |

### Required Artifacts

| Artifact | Expected | Status | Details |
| -------- | -------- | ------ | ------- |
| `src/Service/ApproverNudge.php` | decision service | VERIFIED | 194 lines, substantive, wired (services.yml, `TreasuryViewBuilder`) |
| `src/Service/ApproverNudgeDismissals.php` | "Not now" storage | VERIFIED | wired (services.yml, view builder, form) |
| `src/Form/TreasuryApproverNudgeForm.php` | POST form | VERIFIED | built through `FormBuilder` in `lazyCard()`; fund id a build argument |
| `src/Ui/FundNotices.php` | before-real-money notice | VERIFIED | called once in each of `TreasuryCreateForm` and `TreasuryLinkForm` |
| `config/install/group_treasury.approver_nudge.yml` + schema | defaults | VERIFIED | schema entry present; keys `enabled`, `member_page_routes` |
| `templates/group-treasury-fund.html.twig`, `group_treasury.module` theme var | `approver_nudge` | VERIFIED | variable declared, printed after the approvers list |
| Tests (ApproverNudgeCardTest, ApproverNudgeDismissTest, NoVoteClaimCopyTest, edits to Create/Link/TabRender tests) | coverage | VERIFIED present | results from SUMMARY |

### Key Link Verification

| From | To | Via | Status |
| ---- | -- | --- | ------ |
| `TreasuryViewBuilder::lazyCard` | `ApproverNudge::state` | snapshot `record['owners']`, `threshold` | WIRED |
| `TreasuryViewBuilder` | `ApproverNudgeDismissals::isDismissed` / `TreasuryApproverNudgeForm` | `may_nudge` and `getForm()` before the snapshot read | WIRED |
| `TreasuryApproverNudgeForm::submitForm` | `ApproverNudgeDismissals::dismiss` | current user + permission re-check | WIRED |
| `TreasuryCreateForm` / `TreasuryLinkForm` | `FundNotices::beforeRealMoney` | `array_values($networks)` + `config(ApproverNudge::CONFIG)` | WIRED |
| waiting nudge | `group_treasury.transaction_view` | `Url::fromRoute` with the change id, access-checked | WIRED |

### Data-Flow Trace (Level 4)

| Artifact | Data | Source | Real data | Status |
| -------- | ---- | ------ | --------- | ------ |
| nudge state | owners, threshold | `SafeSnapshotService::current()` record | yes | FLOWING |
| waiting state | live owner changes | `safe_transaction` entity query via module helper | yes | FLOWING |
| real-money notice | `isTestnet()` | `safe_network` config entities offered by the form | yes | FLOWING |
| dismissal | flag | `user.data` | yes | FLOWING |

Cache metadata (D-09): the card adds `user.group_permissions`, tag `safe_transaction_list`, the per-person-per-fund dismissal tag and the nudge config dependency; only grows. `testCardCacheability` pins these (from SUMMARY).

### Behavioral Spot-Checks and Probes

Skipped by instruction (no test or site process may run). Step 7c: no probes declared in the plans.

### Requirements Coverage

| Requirement | Source | Status | Evidence |
| ----------- | ------ | ------ | -------- |
| F11 (register row, no REQUIREMENTS.md ID) | 38-01..03 | SATISFIED in code | S1-S4 |
| F20 (true wording) | 38-03 | SATISFIED | S5 |
| F13/W1 (plain words) | 38-01, 38-03 | SATISFIED for new strings; one pre-existing clause open | S5 |
| F16 (network-agnostic, no non-test network in config) | 38-03 | SATISFIED | config/install check |

No orphaned requirement IDs.

### Anti-Patterns Found

None blocking. No TBD/FIXME/XXX in the added files (diff scan). The sent-but-unconfirmed change gap is documented in the `state()` docblock and a todo, so it is not an unreferenced debt marker. Minor note: the "Not now" form is built for every manager card with `may_nudge`, even when no nudge results (two approvers); it is then simply not printed. Harmless.

### Human Verification Required

1. **S5 wallet clause (scope decision).** The set-up form's non-sponsored intro still says "confirm it in your wallet". Pre-existing, kept on purpose and recorded as a todo; S5's roadmap text says "none uses wallet or chain words". Accept the narrower reading or request a one-clause fix (cheap, same file, same plan area).
2. **Browser check of "Not now" and placement** as described in the frontmatter.
3. **Lead action (not a human test):** re-run the regression suite once on the final ref and append the literal result lines; every test result above is from the SUMMARYs.

### Gaps Summary

No FAILED truths, no missing artifacts, no broken links. Nothing blocks phase 38 from a code standpoint. Status is `human_needed` only for (1) the S5 wallet-clause scope decision and (2) one real-browser check of "Not now" and the card look, plus the pending lead test re-run on the final ref.

---

_Verified: 2026-11-24, module ref c05df69_
_Verifier: Claude (gsd-verifier)_

## Lead re-verification on the final ref (2026-11-24)

**Final refs:** module `group_treasury` `08ff254` (branch `p38-approver-nudge`, base `3590ed3`); main repo `p38-approver-nudge` (e2e helper `d1b80c13`).

**What changed after the verifier's read of c05df69:**
- `9a28810` removes "then confirm it in your wallet" from the non-sponsored set-up intro (owner ruling F1, no user gas; CONTEXT D-21). This resolves the S5 wording item above: S5 is met with no deferral for strings phase 38 touched.
- `08ff254` (test only) narrows the new guard to the intro element. The first version scanned the whole page and also matched older strings, so it failed with or without the fix. Proven red on a planted "Then pay from your wallet." (`Tests: 1, Assertions: 48, Failures: 1.`, failing at the new assertion alone), then green.
- Older own-wallet wording that phase 38 did not build (progress panel, `SafeUi::feeNote`, the no-account alert, the non-sponsored own-wallet deploy path) stays in todo `2026-11-24-p38-u7-alert-wallet-word.md`. The chief confirmed it is out of this lane.

**Area suite, one class at a time.** Source at `9a28810` is identical to `08ff254`; only the test file differs.

```
RED-guard rc=1 load=51.04 :: Tests: 1, Assertions: 46, Failures: 1.
TreasuryCreateFormTest rc=1 load=51.67 :: Tests: 22, Assertions: 1095, Failures: 1.
ApproverNudgeCardTest rc=0 load=52.07 :: OK (21 tests, 672 assertions)
ApproverNudgeDismissTest rc=0 load=52.02 :: OK (7 tests, 292 assertions)
NoVoteClaimCopyTest rc=0 load=52.02 :: OK (2 tests, 3 assertions)
TreasuryTabRenderTest rc=0 load=51.79 :: OK (7 tests, 249 assertions)
TreasuryRefreshTest rc=0 load=38.10 :: OK (7 tests, 248 assertions)
TreasuryStatesTest rc=0 load=21.32 :: OK (13 tests, 444 assertions)
TreasuryBalancesTest rc=0 load=15.71 :: OK (10 tests, 381 assertions)
TreasuryReadStateTest rc=0 load=14.09 :: OK (8 tests, 277 assertions)
TreasuryPaymentsTest rc=0 load=12.88 :: OK (19 tests, 832 assertions)
TreasuryUnlinkTest rc=0 load=16.64 :: OK (7 tests, 273 assertions)
NetworkNameVisibilityTest rc=0 load=14.64 :: OK (9 tests, 345 assertions)
SafeAppLinkTest rc=0 load=12.10 :: OK (17 tests, 496 assertions)
TreasuryLinkFormTest rc=0 load=11.60 :: OK (32 tests, 1354 assertions)
SocialGroupTreasuryInstallTest rc=0 load=11.55 :: OK (2 tests, 40 assertions)
MembershipChangeNonceTest rc=0 load=12.99 :: OK (33 tests, 1044 assertions)
CopyRulesTest rc=0 load=12.99 :: OK (5 tests, 24 assertions)
NoMockNoLiteralTest rc=0 load=12.99 :: OK (2 tests, 8 assertions)
PageTitlesTest rc=0 load=13.23 :: OK (2 tests, 19 assertions)
RouteMethodsGuardTest rc=0 load=13.23 :: OK (2 tests, 4 assertions)
TreasuryCreateFormTest (re-run on 08ff254) :: OK (22 tests, 1111 assertions)
```

The RED-guard line and the first TreasuryCreateFormTest line come from the page-wide guard that `08ff254` replaced. The re-run above is the result on the final ref.

**Reviews:** the plan read used both reviewers, with one fix round. The code read was Codex only: 0 HIGH, 0 MEDIUM, 0 LOW on `c05df69`. Codex confirm reads: `9a28810` 0/0/0 and `08ff254` 0/0/0. The 08ff254 read says its earlier "not vacuous" call on the page-wide guard was wrong, and that sponsored mode is covered by `SponsoredFundCreationTest:208-210`. Gemini was out of quota, so a Gemini pass is owed; the chief runs it on the merged ref.

**Not run:** Playwright e2e (the helper text change was checked statically only) and a real-browser click of "Not now" (owner's look, not a gate).
