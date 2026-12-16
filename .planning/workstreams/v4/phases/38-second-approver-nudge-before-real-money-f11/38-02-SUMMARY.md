---
phase: 38-second-approver-nudge-before-real-money-f11
plan: 02
subsystem: group_treasury fund card
tags: [drupal, group_treasury, approver-nudge, F11, dismissal, kernel-tests]

requires:
  - phase: 38-01
    provides: ApproverNudge decision service, approver_nudge card variable, group_treasury.approver_nudge config
provides:
  - "ApproverNudgeDismissals service (group_treasury.approver_nudge_dismissals): the nudge's only writes (user.data flag and tag invalidation)"
  - "TreasuryApproverNudgeForm: 'Not now' Form API POST, last child of the nudge in both states"
  - "Card cache metadata pinned: dismissal tag, safe_transaction_list, nudge config tag, user.group_permissions"
  - "ApproverNudgeDismissTest (7 tests)"
affects: [38-03 (set-up notice, D-11)]

actuals:
  tokens: 9000
  tasks: 2
  commits: 2

tech-stack:
  added: []
  patterns:
    - "One flag per person per fund (user.data approver_nudge_dismissed:<safe id>) covers both nudge states; per-person-per-fund cache tag on every card"
    - "Dismiss form built before the snapshot read, so its POST redirects before any chain read"

key-files:
  created:
    - repos/group_treasury/src/Service/ApproverNudgeDismissals.php
    - repos/group_treasury/src/Form/TreasuryApproverNudgeForm.php
    - repos/group_treasury/tests/src/Kernel/ApproverNudgeDismissTest.php
  modified:
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/tests/src/Kernel/TreasuryTabRenderTest.php
    - repos/group_treasury/css/treasury-tab.css
    - repos/group_treasury/CLAUDE.md

key-decisions:
  - "Dismissal storage is its own service; ApproverNudge.php is untouched and still writes nothing (D-02, overriding the research notes)."
  - "submitForm() re-checks 'manage group_treasury' on the server across the fund's groups and stores nothing (no redirect) when no group grants it; anonymous dismiss is a no-op (uid 0 is shared)."
  - "The dismissal tag is added to every card (not only manager cards) so cache metadata only grows."

patterns-established:
  - "Nudge form is built only when the nudge may show, before the refresh form and snapshot read, and is simply not printed if no nudge results."

requirements-completed: []

duration: 25min
completed: 2026-11-24
status: complete
commits: 2
plan_head_before: ee7a1250c683b4bf4eb57456bf8895bf4a02b732
plan_head_after: b2d529f2ffa8a17dd5e362a4e1c365e032716a27
---

# Phase 38 Plan 02: "Not now" on the second-approver nudge Summary

**"Not now" hides the second-approver nudge for one person and one fund in both the ask and waiting states, kept by a separate write-only service (user.data flag plus a per-person-per-fund cache tag), with the card's cache metadata pinned by tests.**

## Performance

- **Duration:** about 25 min
- **Tasks:** 2 of 2
- **Files:** 8 in the module repo (3 new, 5 modified), 554 insertions, 3 deletions

## Accomplishments

- `ApproverNudgeDismissals` holds `DISMISSED`, `dismissalTag()`, `isDismissed()` and `dismiss()`; anonymous visitors are never read or written.
- `TreasuryApproverNudgeForm` (id `group_treasury_approver_nudge_form`): default (never primary) "Not now" button, fund id a build argument, uid from the current user, server-side `manage group_treasury` check, redirect to `group_treasury.treasury`.
- `TreasuryViewBuilder`: new last constructor argument `?ApproverNudgeDismissals`; the dismissal tag is added to every card; a dismissed person's `may_nudge` goes FALSE; the form is rendered last in both states (after help in the ask state, after the "See the change" link or sentence in the waiting state).
- Tests prove: button in both states; per-person and per-fund isolation in both states; a newly linked fund asks again; member and anonymous submits store nothing and clear nothing; a dismissed card keeps its metadata; `testCardCacheability` now also asserts the member's dismissal tag, `safe_transaction_list`, `config:group_treasury.approver_nudge`, and contexts `user.group_permissions` and `url.query_args:refresh`.
- CSS spacing for the nudge and its form; module CLAUDE.md entries for ApproverNudge, ApproverNudgeDismissals and TreasuryApproverNudgeForm.

## Task Commits (module repo `repos/group_treasury`, branch `p38-approver-nudge`)

1. Task 1: `1c1f2de` feat(38-02): "Not now" hides the second-approver nudge for that person and fund
2. Task 2: `b2d529f` test(38-02): the nudge dismissal is per person and per fund, and the card cache is pinned

## Test runs (literal result lines; plan's phpunit command, one process at a time, load checked before each run)

Task 1 verify:
- `--filter ApproverNudgeDismissTest` (all 7 tests present while developing): `OK (7 tests, 292 assertions)`; with only Task 1's 2 tests as committed: `OK (2 tests, 89 assertions)`
- PageTitlesTest: `OK (2 tests, 19 assertions)`
- ApproverNudgeCardTest: `OK (21 tests, 672 assertions)`
- TreasuryRefreshTest: `OK (7 tests, 248 assertions)`

Task 2 verify:
- ApproverNudgeDismissTest: `OK (7 tests, 292 assertions)`
- TreasuryTabRenderTest: `OK (7 tests, 249 assertions)`
- CopyRulesTest: `OK (5 tests, 24 assertions)`

Remaining verification classes (after both commits):
- TreasuryStatesTest: `OK (13 tests, 444 assertions)`
- TreasuryReadStateTest: `OK (8 tests, 277 assertions)`
- TreasuryPaymentsTest: `OK (19 tests, 832 assertions)`
- TreasuryUnlinkTest: `OK (7 tests, 273 assertions)`
- NetworkNameVisibilityTest: `OK (9 tests, 345 assertions)`
- SafeAppLinkTest: `OK (17 tests, 496 assertions)`
- NoMockNoLiteralTest: `OK (2 tests, 8 assertions)`
- RouteMethodsGuardTest: `OK (2 tests, 4 assertions)`

Static acceptance checks: `grep -c group_treasury.approver_nudge_dismissals group_treasury.services.yml` = 2; `git log --format=%s -- src/Service/ApproverNudge.php | grep -cF "(38-02)"` = 0; `git status --short -- src/Service/ApproverNudge.php | wc -l` = 0; `TreasuryApproverNudgeForm::class` in the view builder = 1; `group_treasury_approver_nudge_form` in the form = 1; CSS `group-fund-card__nudge` count 4; CLAUDE.md `ApproverNudge` count 3, `ApproverNudgeDismissals` 1; `user.group_permissions` in TreasuryTabRenderTest 1.

## Deviations from Plan

### Other notes

- Test-first: tests and implementation were written together, then run once (all green on the first run), so there was no separate red run. Same approach as 38-01.
- All seven tests were written in one pass; to keep one commit per task, Task 1's commit carried the file with its two tests and Task 2's commit added the other five, as the plan splits them.
- One regression run (TreasuryRefreshTest) started with the 1-minute load at 11, just above the 10 limit; it passed and no further runs started above 10.
- Git author identity is not configured in the module repo; commits used per-command `-c user.name/user.email` (no config changed).
- No existing manager-viewer test needed a selector change.

No Rule 1-3 fixes were needed.

## Auth gates

None.

## Known Stubs

None.

## Threat Flags

None. The new POST is covered by the plan's threat register (T-38-06 to T-38-10): the form token is the CSRF check, the fund id is a build argument, the person is the current user, permission is re-checked on the server, and the redirect is a fixed route.

## Self-Check: PASSED

- Files found under `repos/group_treasury`: `src/Service/ApproverNudgeDismissals.php`, `src/Form/TreasuryApproverNudgeForm.php`, `tests/src/Kernel/ApproverNudgeDismissTest.php`.
- Commits found in the module repo: 1c1f2de, b2d529f (2 commits from ee7a125).
- STATE.md and ROADMAP.md untouched, per the lane override.
