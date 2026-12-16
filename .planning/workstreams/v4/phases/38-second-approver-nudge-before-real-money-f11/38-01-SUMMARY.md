---
phase: 38-second-approver-nudge-before-real-money-f11
plan: 01
subsystem: group_treasury fund card
tags: [drupal, group_treasury, approver-nudge, F11, kernel-tests]

requires:
  - phase: 21-real-safe-reads-balances
    provides: the fund card, SafeSnapshotService, the live owner-change helpers in group_treasury.module
provides:
  - "ApproverNudge decision service (group_treasury.approver_nudge): reads only, writes nothing"
  - "approver_nudge card variable, printed right after the approvers list"
  - "group_treasury.approver_nudge config (enabled, member_page_routes) with schema"
  - "ApproverNudgeCardTest (21 tests)"
affects: [38-02 (Not now), 38-03 (set-up notice, D-11), later Community Safe card]

actuals:
  tokens: 8000
  tasks: 3
  commits: 3

tech-stack:
  added: []
  patterns:
    - "Decision service with three read-only collaborators; the person's write lives in a separate service (38-02)"
    - "Member page link chosen from config candidates: route exists, generates from the group alone, viewer may open"

key-files:
  created:
    - repos/group_treasury/src/Service/ApproverNudge.php
    - repos/group_treasury/config/install/group_treasury.approver_nudge.yml
    - repos/group_treasury/tests/src/Kernel/ApproverNudgeCardTest.php
  modified:
    - repos/group_treasury/config/schema/group_treasury.schema.yml
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/templates/group-treasury-fund.html.twig

key-decisions:
  - "The waiting state links the first live change, in nonce order, after which the projected approvers number two or more (walked as growing prefixes through _group_treasury_after_live_changes), never a swap that leaves one approver."
  - "memberPageUrl() generates each candidate URL with toString(TRUE) before checking access, so a route needing another parameter is skipped instead of breaking the card."
  - "No heading in the waiting state; the D-15 sentence is complete on its own."

patterns-established:
  - "Cache metadata for the nudge only grows: user.group_permissions context, safe_transaction_list tag, the config object, and the access/generated-URL metadata of any link."

requirements-completed: []

duration: 60min
completed: 2026-11-24
status: complete
commits: 3
plan_head_before: 3590ed32f768a5598288c4998156d6dfdce82686
plan_head_after: ee7a1250c683b4bf4eb57456bf8895bf4a02b732
---

# Phase 38 Plan 01: Second-approver nudge on the fund card Summary

**A manager of a one-approver group fund sees "Add a second person who can approve payments" under the approver list, with a "Choose a second approver" link to the first usable member page from config, and a "second approver is on the way" state that links the change that brings the second approver.**

## Performance

- **Duration:** about 60 min, most of it waiting on the machine-load rule between test runs
- **Tasks:** 3 of 3
- **Files:** 8 in the module repo (3 new, 5 modified), 837 insertions

## Accomplishments

- Tracer (Task 1): config, schema, service, service wiring, theme variable, view builder, template and kernel test, end to end. Managers see the nudge, members and two-approver funds do not, no RPC.
- Waiting state (Task 2): live (pending, unsent) additions are projected in nonce order; "See the change" opens the change that brings the second approver. A swap of the one owner, a re-add of the same owner and a replaced change keep the plain nudge.
- Link and gating (Task 3): `memberPageUrl()` over config candidates; text-only fallback with the help text always showing; `enabled: false`; permission-based (a custom role holding only `manage group_treasury` sees it); fresh and last-known reads show it with no messenger message; no-values, unknown-network and set-up sections do not.

## Task Commits (module repo `repos/group_treasury`, branch `p38-approver-nudge`)

1. Task 1 (tracer): `25d5ae1` feat(38-01): a manager of a one-approver fund sees the second-approver nudge (F11)
2. Task 2: `0153a6d` feat(38-01): the nudge says a second approver is on the way and links the change
3. Task 3: `ee7a125` feat(38-01): "Choose a second approver" opens the group's member page

## Test runs (literal result lines; all from the worktree root with the plan's command)

Task verify, per task:
- Task 1, `--filter ApproverNudgeCardTest`: first run `Tests: 3, Assertions: 95, Errors: 1` (test helper mixed two DOM documents), after the fix `OK (3 tests, 104 assertions)`
- Task 2, `--filter ApproverNudgeCardTest`: `OK (9 tests, 302 assertions)`
- Task 3, `--filter ApproverNudgeCardTest`: `OK (21 tests, 672 assertions)`

Acceptance and regression classes (one process at a time, run after Task 3 unless noted):
- TreasuryTabRenderTest: `OK (7 tests, 244 assertions)` (also after Task 1)
- NoMockNoLiteralTest: `OK (2 tests, 8 assertions)` (also after Task 1)
- CopyRulesTest: `OK (5 tests, 24 assertions)` (also after Task 1)
- MembershipChangeNonceTest (after Task 2): `OK (33 tests, 1044 assertions)`
- TreasuryStatesTest: `OK (13 tests, 444 assertions)`
- TreasuryReadStateTest: `OK (8 tests, 277 assertions)`
- NetworkNameVisibilityTest: `OK (9 tests, 345 assertions)`
- PageTitlesTest: `OK (2 tests, 19 assertions)`
- TreasuryUnlinkTest: `OK (7 tests, 273 assertions)`
- SafeAppLinkTest: `OK (17 tests, 496 assertions)`
- TreasuryPaymentsTest: `OK (19 tests, 832 assertions)`
- TreasuryRefreshTest: `OK (7 tests, 248 assertions)`
- TreasuryBalancesTest: `OK (10 tests, 381 assertions)`
- SocialGroupTreasuryInstallTest: `OK (2 tests, 40 assertions)`
- RouteMethodsGuardTest: `OK (2 tests, 4 assertions)`

Static checks: `git diff 3590ed3 --stat -- group_treasury.module` is one insertion, no deletions; `git diff 3590ed3 -- src/Controller/GroupTreasuryController.php` is empty; schema entry is the first line of the schema file.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] `config/install/` did not exist in the module**
- **Found during:** Task 1
- **Issue:** The module had no `config/install` directory, so the new config file's write failed.
- **Fix:** Created the directory with the new config file (the plan names that path).
- **Files modified:** `config/install/group_treasury.approver_nudge.yml`
- **Commit:** 25d5ae1

**2. [Rule 1 - Bug] Test helper compared nodes from two DOM documents**
- **Found during:** Task 1 first run (`Node from wrong document`)
- **Fix:** The heading query uses a `DOMXPath` over the nudge element's own document.
- **Commit:** 25d5ae1

### Other notes

- Test-first order: Task 1's test file was written together with the implementation, so there was no separate failing run before building; the first run did fail (on the helper bug above) and the three behaviors were then proven green. Tasks 2 and 3 likewise ran their tests once after writing both.
- Git author identity is not configured in the module repo; commits used `-c user.name/user.email` set to the main repo's identity (no config file changed).
- No existing manager-viewer test needed a selector change (TreasuryUnlinkTest, SafeAppLinkTest, TreasuryPaymentsTest, NetworkNameVisibilityTest all stayed green unedited).

## Auth gates

None.

## Known Stubs

None.

## Threat Flags

None: no new endpoint, auth path or schema beyond a config object; the nudge is gated by the group permission and the cache context `user.group_permissions`.

## Next

38-02 adds "Not now" (separate dismissal service, both states, the `approver_nudge` render array leaves room for a last child) and the full D-09 cache pin. 38-03 does the set-up/link-form notice and the D-11 sentence. Follow-up logged in the code: a sent-but-unconfirmed change is not live, so it shows the plain nudge (D-03 gap; 38-03's last task logs the todo).

## Self-Check: PASSED

- Files found: `ApproverNudge.php`, `group_treasury.approver_nudge.yml`, `ApproverNudgeCardTest.php` under `repos/group_treasury`.
- Commits found in the module repo: 25d5ae1, 0153a6d, ee7a125 (3 commits from `3590ed3`).
- STATE.md and ROADMAP.md untouched, per the lane override.
