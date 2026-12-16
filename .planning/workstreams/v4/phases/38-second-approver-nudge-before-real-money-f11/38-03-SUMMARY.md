---
phase: 38-second-approver-nudge-before-real-money-f11
plan: 03
subsystem: group_treasury set-up and link forms, fund tab copy
tags: [drupal, group_treasury, approver-nudge, F11, F20, copy-guard, kernel-tests]

requires:
  - phase: 38-02
    provides: group_treasury.approver_nudge config (enabled), nudge card and its dismissal
provides:
  - "FundNotices::beforeRealMoney(): non-blocking before-real-money suggestion on the set-up form, the wizard step and the link form"
  - "D-11 first-mention sentence fixed in five source places and four pins"
  - "NoVoteClaimCopyTest: guard against any member string claiming several people approve payments"
affects: []

actuals:
  tokens: 14000
  tasks: 3
  commits: 5

tech-stack:
  added: []
  patterns:
    - "Notice decides only from each offered network's isTestnet() flag and the nudge's enabled setting, with cacheability bubbled from both"
    - "Copy guard built on GuardScanner::userStrings() with a planted-tree proof, same shape as CopyRulesTest"

key-files:
  created:
    - repos/group_treasury/src/Ui/FundNotices.php
    - repos/group_treasury/tests/src/Unit/Guard/NoVoteClaimCopyTest.php
  modified:
    - repos/group_treasury/src/Form/TreasuryCreateForm.php
    - repos/group_treasury/src/Form/TreasuryLinkForm.php
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/tests/src/Kernel/TreasuryCreateFormTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryTabRenderTest.php
    - repos/group_treasury/CLAUDE.md
    - tests/e2e/helpers/treasury.ts

key-decisions:
  - "Wizard step gets the notice by inheritance (it calls parent::buildForm()); TreasuryWizardStepForm is untouched."
  - "The notice is an info alert with no role: a role of alert would read as a blocking error."
  - "The 'Needs @k of @n organizers to approve a payment.' line is left alone (D-18); the guard patterns do not match it."

patterns-established:
  - "A member-copy claim guard has no admin exemption: a visitor may read any string anywhere."

requirements-completed: [F11]

duration: 55min
completed: 2026-11-24
status: complete
commits: 5
plan_head_before: "module repo b2d529f2ffa8a17dd5e362a4e1c365e032716a27; main repo 249867d9"
plan_head_after: "module repo c05df69b2b993a39edeb46715617115058eba26b; main repo b2209f1f5e744b148e5457cb90ae2a66c983c425"
---

# Phase 38 Plan 03: Before-real-money suggestion and the true "who approves" sentence Summary

**The set-up form, wizard step and link form now suggest a second approver (without blocking anything) whenever a non-test network is offered, and no source string claims that several organizers approve payments any more, kept out by a new guard proven on a planted tree.**

## Accomplishments

- `FundNotices::beforeRealMoney(array $networks, ?Config $settings)` returns an info alert reading exactly "If this fund will hold real money, we suggest adding a second person who can approve payments before money goes in." with class `group-treasury-real-money-notice`, no role, no input and no confirm step. It shows only when `enabled` is not FALSE and any offered network has `isTestnet() === FALSE`; otherwise it renders nothing but still carries cache metadata (each network and the nudge config).
- Both forms set `$form['real_money_notice']` (weight -90) right after the test-network banner; the wizard step inherits it. No constructor changed, `TreasuryWizardStepForm` untouched.
- Fund card intro, set-up card intro, organizer empty state and both set-up form intros now say "The people your group chose approve each payment." after the shared-account sentence. `grep several organizers` over `repos/group_treasury/src` and `tests/e2e` is now 0.
- `NoVoteClaimCopyTest` (2 tests): `testPlantedClaimsAreReported` finds exactly the three planted hits (the old claim in `t()`, "Both must agree on every payment.", and the Twig "Two people have to approve each payment."), ignores a comment, the real k-of-n line and "Right now one person approves every payment from this fund."; `testModuleCopyMakesNoClaim` scans over 100 module strings and finds none.
- Guard proof on the real tree: temporarily putting the old claim back into one set-up form string made `NoVoteClaimCopyTest` fail; restored afterwards (file byte-identical to the committed one).
- Module `CLAUDE.md` lists `FundNotices`.

## Task Commits

Module repo `repos/group_treasury` (branch `p38-approver-nudge`):

1. Task 1: `8bd96b7` feat(38-03): set-up and link forms suggest a second approver before real money
2. Task 2: `64644ca` fix(38-03): the fund tab says the people your group chose approve each payment (F20)
3. Task 3: `65940b7` fix(38-03): the set-up form says who approves truthfully; a guard keeps the old claim out
4. `c05df69` docs(38-03): module notes list FundNotices

Main repo:

5. Task 3 (e2e helper): `b2209f1f` test(38-03): e2e helper follows the true set-up intro (F20)

The six follow-up todos were written and committed before execution by the lane lead (`d518c3a4`, `20fa38a2`); this plan wrote none.

## Test runs (literal result lines; plan's phpunit command, one process at a time)

Red proof (new tests, form lines temporarily removed): `--filter 'TreasuryCreateFormTest::testRealMoney'` gave `FAILURES! Tests: 2, Assertions: 90, Failures: 2.` (no notice built); the form lines were restored from a scratch copy.

Task 1:
- TreasuryCreateFormTest: `OK (22 tests, 1109 assertions)`
- TreasuryLinkFormTest: `OK (32 tests, 1354 assertions)`
- CopyRulesTest: `OK (5 tests, 24 assertions)`
- NoMockNoLiteralTest: `OK (2 tests, 8 assertions)`

Task 2:
- TreasuryTabRenderTest: `OK (7 tests, 249 assertions)`
- TreasuryLinkFormTest: `OK (32 tests, 1354 assertions)`
- TreasuryStatesTest: `OK (13 tests, 444 assertions)`

Task 3:
- NoVoteClaimCopyTest: `OK (2 tests, 3 assertions)`
- NoVoteClaimCopyTest with the old claim planted back in a real set-up string: `FAILURES! Tests: 2, Assertions: 3, Failures: 1.`
- TreasuryCreateFormTest: `OK (22 tests, 1109 assertions)`
- CopyRulesTest: `OK (5 tests, 24 assertions)`

Phase-gate classes after all commits:
- ApproverNudgeCardTest: `OK (21 tests, 672 assertions)`
- ApproverNudgeDismissTest: `OK (7 tests, 292 assertions)`
- TreasuryRefreshTest: `OK (7 tests, 248 assertions)`
- TreasuryBalancesTest: `OK (10 tests, 381 assertions)`
- TreasuryReadStateTest: `OK (8 tests, 277 assertions)`
- TreasuryPaymentsTest: `OK (19 tests, 832 assertions)`
- TreasuryUnlinkTest: `OK (7 tests, 273 assertions)`
- NetworkNameVisibilityTest: `OK (9 tests, 345 assertions)`
- SafeAppLinkTest: `OK (17 tests, 496 assertions)`
- SocialGroupTreasuryInstallTest: `OK (2 tests, 40 assertions)`
- MembershipChangeNonceTest: `OK (33 tests, 1044 assertions)`
- PageTitlesTest: `OK (2 tests, 19 assertions)`
- RouteMethodsGuardTest: `OK (2 tests, 4 assertions)`

Static checks: `FundNotices::beforeRealMoney` count is 1 in each form; the notice sentence appears once in `FundNotices.php`; `git diff 3590ed3 -- src/Form/TreasuryWizardStepForm.php` is empty; "several organizers" is 0 in `src`, `TreasuryViewBuilder.php`, the controller and `tests/e2e/helpers/treasury.ts`; the new sentence is 2 in the view builder, 1 in the controller, 2 in the create form, 1 in the e2e helper; six `2026-11-24-p38-*.md` todos exist; web3-off inert checks: one `group_treasury:group_treasury` dependent info file (localnodes_web3), 0 `group_treasury` in `localnodes_platform.info.yml`, `docker/entrypoint.sh` unchanged since 97678bad; `grep -rl is_testnet repos/group_treasury/config` prints nothing. The e2e helper change is text only; Playwright was not run, as instructed.

## Deviations from Plan

### Auto-fixed Issues

None needed for Rules 1-3.

### Other notes

- **Test-first:** the implementation file and forms were written before the tests, then the form lines were temporarily removed to show the new kernel tests fail (red), then restored (green). The guard test's planted case is its own red proof, and a second proof on the real tree is above.
- **Added commit:** `c05df69` (module `CLAUDE.md` entry for `FundNotices`) is not named in the plan; the module is ours and its notes list every service and form, so I added it.
- **Existing wording kept as the plan's table says:** the non-sponsored set-up intro still ends "Choose who approves, then confirm it in your wallet." That wallet clause already existed and is on the lane's U7 todo (the set-up intro's wallet clause), not changed here. The new notice and new sentence use no wallet, chain, network, token or Safe word.
- **Machine load:** the gate used the integer part of the 1-minute load, so TreasuryReadStateTest started at 10.74 (just over 10) and CopyRulesTest at 10.35; both passed, no run waited more than a minute for load.
- The module repo has no git identity; commits used per-command `-c user.name/user.email`, no config changed. STATE.md, ROADMAP.md and the verification ledger were not touched or staged.

## Auth gates

None.

## Known Stubs

None.

## Threat Flags

None. T-38-11 to T-38-13 are covered: the notice is render-only with no role, input or validator and the link form still links with it showing (`testRealMoneyNoticeDoesNotBlockLinking`); it names no network (it reads only `isTestnet()`); and `NoVoteClaimCopyTest` keeps the false sentence out.

## Self-Check: PASSED

- Files found: `repos/group_treasury/src/Ui/FundNotices.php`, `repos/group_treasury/tests/src/Unit/Guard/NoVoteClaimCopyTest.php`.
- Commits found: module repo 8bd96b7, 64644ca, 65940b7, c05df69 (4 commits from b2d529f); main repo b2209f1f (1 commit from 249867d9).
- STATE.md and ROADMAP.md untouched, per the lane override.
