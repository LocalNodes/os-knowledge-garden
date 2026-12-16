---
phase: 21-real-safe-reads-balances
plan: 25
subsystem: safe_smart_accounts
status: complete
tags: [t8, shared-accounts-listing, profile-titles, u3, u31, u36, u38, no-rpc, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: ChainSnapshotStore::get; 21-11: NetworkRegistry::forAccount; 21-20: PaymentView status badges; SafeUi::shortId / inlineAlert / testNetworkBanner; 21-24: Approval settings (the card link target)"
provides:
  - "SafeAccountController::userAccountList: one plain card per account (Your shared account / Group fund for @group), the fund status badge, the approval sentence from local settings, the viewer's role, a Short ID"
  - "The listing reads the snapshot store only (no RPC). A card whose latest stored read failed says so; other cards render normally"
  - "The empty card, with Create shared account only for people who may create one"
  - "The Test network banner when any listed account is on a test network"
  - "Plain profile tab and route titles: Shared accounts, Create shared account, Approval settings, Propose a payment, Payment details"
affects: [21-26, 21-27, 21-29, 21-30, 21-32]

estimate:
  tokens: 70000
actuals:
  tokens: 15417      # chars/4: git diff 0d091b6..HEAD in repos/safe_smart_accounts (61669 chars)
  tasks: 2
  commits: 5         # MEASURED in repos/safe_smart_accounts: git rev-list --count 0d091b6..HEAD = 5 (fb43c2d, 4352966, 94db0b1, 2f12424 WIP, 23b5ff7 empty GREEN marker). fresh3: 66165da, a5de661 (RED evidence), plus this docs commit
plan_head_before: "repos/safe_smart_accounts 0d091b6239b1b85bab7d2b6c2313793c8321c814"
plan_head_after: "repos/safe_smart_accounts 23b5ff78fb7bad516da7159500defff176ab2a21; fresh3 (this docs commit)"

tech-stack:
  added: []
  patterns:
    - "A listing reads only the stored snapshot (read_at, last_error_at). It never calls EthRpcClient"
    - "An optional service from another module is used only when the container has it and it has the method (duck typing)"

key-files:
  created:
    - repos/safe_smart_accounts/tests/src/Kernel/SharedAccountsListTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-25-task1-red.{json,xml} + -console.txt
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-25-task2-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/src/Controller/SafeAccountController.php
    - repos/safe_smart_accounts/safe_smart_accounts.links.task.yml
    - repos/safe_smart_accounts/safe_smart_accounts.routing.yml

key-decisions:
  - "The card's approval sentence comes from the locally stored settings, which every successful read keeps current. The card adds Open it to see the latest."
  - "A failed latest read (last_error_at newer than read_at) shows Couldn't read this right now on that card only"
  - "The legacy personal and treasury card builders and the uncalled table-row builder were removed"
  - "Admin routes (/admin/...) keep their technical titles"

requirements-completed: []
---

# Phase 21 Plan 25: Shared accounts listing and plain titles (T8) Summary

**The profile tab is now "Shared accounts". It lists each account as a plain card from stored data only, with no chain call, and every personal page has a plain title.**

## Performance

- **Resumed:** 2026-11-06 on desktop-dev, from the shutdown state (Task 2 GREEN in WIP commit 2f12424).
- **Tasks:** 2 of 2.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads, pushed to the desktop hub):
1. `fb43c2d` test: shared accounts listing (21-25)
2. `4352966` feat: Shared accounts listing (U3, U31, U38, 21-25)
3. `94db0b1` test: plain profile tab and page titles (21-25)
4. `2f12424` WIP (21-25 shutdown): plain profile tab and page titles. This is the Task 2 GREEN change.
5. `23b5ff7` fix: plain profile tab and page titles (U36, 21-25). An empty commit. It names 2f12424 as the Task 2 GREEN, because 2f12424 was already pushed and is not rewritten.

fresh3 (main):
1. `66165da` Task 1 RED evidence
2. `a5de661` Task 2 RED evidence
3. the docs commit with this SUMMARY

## TDD Gate Compliance

Both REDs were recorded from the real run (`--log-junit`, in `tdd-red/`).

| Pair | RED (from the runner) | Why it failed | GREEN (from the runner) |
|------|-----------------------|---------------|-------------------------|
| Task 1 (`fb43c2d`) | `Tests: 10, Assertions: 198, Errors: 1, Failures: 7.` | The legacy listing: "Manage Safes" cards with role labels, network names, no snapshot labels, no empty card | 4352966 |
| Task 2 (`94db0b1`) | `Tests: 12, Assertions: 290, Failures: 2.` | The tab titles were still "Manage Safes" and friends; the list route had no `_title` | 2f12424 |

- **Tracer gate (Task 1):** no `gate` attribute, and the verify is automated only. Re-run, then expanded.

## Verification (copied from the runners)

All PHP runs on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh`.

| Check | Result |
|-------|--------|
| Full safe_smart_accounts suite on 2f12424 | `OK (587 tests, 8509 assertions)` |
| `SharedAccountsListTest` on 23b5ff7 (at least 6 tests, including the 403 case) | `OK (12 tests, 310 assertions)` |
| `grep -c 'title: "Shared accounts"'` links.task.yml | 1 |
| `grep -cE 'Manage Safes\|Create Safe Account\|View Transaction'` links.task.yml | 0 |

## The plan's must_haves

- **U36 titles:** tabs "Shared accounts", "Create shared account", "Approval settings", "Propose a payment", "Payment details". Route titles match; the create route keeps "Create a shared account". Paths, access and CSRF keys are unchanged.
- **U3, U38 cards:** "Your shared account" (links to Approval settings) or "Group fund for @group" (links to the group fund tab), the status badge, "Needs @k of @n people to approve a payment." with "Open it to see the latest.", the viewer's role, and a Short ID with "Copy ID for …".
- **No RPC (T-21-66):** the MockHandler history is empty after rendering.
- **UI-C 45/46:** a card whose latest stored read failed says "Couldn't read this right now". The other card does not.
- **U31 empty card:** "No shared accounts yet", the body sentence, and "Create shared account" only with create permission.
- **D-15:** no network name on the listing.
- **U39:** the Test network banner renders once when any account is on a test network. See Deviations for its position.
- **T-21-65:** a second user gets 403 on another user's listing, and the response has none of their cards.

## New user-facing strings (for the 21-29 copy review)

- "Shared accounts"
- "Accounts that need one or more people to approve each payment."
- "Your shared account"
- "Group fund for @group"
- "Needs @k of @n people to approve a payment."
- "Open it to see the latest."
- "Couldn't read this right now."
- "You approve payments"
- "You can propose payments"
- "Ready"; "Setup not finished"; "Setup didn't finish"
- "Copy ID for …"
- "No shared accounts yet"
- "A shared account holds money that needs one or more people to approve each payment."
- "Create shared account"
- The titles "Create shared account", "Approval settings", "Propose a payment" and "Payment details".

## Deviations from Plan

1. **`ddev drush cr` was skipped.** The lane (fresh3-p21) is a test runner with no installed site, so there is no cache to rebuild.
2. **The Test network banner can't sit above the theme h1.** It is the first item in the page content (weight -100). The h1 belongs to the theme's page title block, which renders before the content.
3. **group_treasury is detected by its service, not by moduleExists().** The controller uses `group_treasury.treasury_service` only when the container has it and it has `getGroupsForTreasury()`. This is the same duck typing 21-24 used, and it needs no group_treasury change.
4. **The test gives Ana 'manage own safe smart accounts'.** Her card title links to Approval settings only when she may open that page, so the test needs the permission to see the link.
5. **The fake group in the test has stub methods:** id(), label(), toUrl(), getMembers(), getMember() and bundle(). A fake treasury service returns it from getGroupsForTreasury(). The Kernel test does not boot the Group module.

## Reported bugs, not fixed here

- **For 21-32:** the `safe_accounts_cards` library is no longer attached to the listing. Its CSS has colour values, so 21-32 should delete it or move what's left to the theme.
- **For 21-32:** `group_treasury_preprocess_table` is dead code (nothing renders that table any more).
- **Deploying state (fixed after this plan, see 21-25-FIXES.md):** the no-JS deploySafe() moved `pending` to `deploying` with no tx hash, the JS update-status endpoint refused `deploying`, and the JS flow on a `deploying` account could deploy on chain and then get a 400.

## Steps skipped under the orchestrator's rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used; the docs commit is pathspec-only.
- `roadmap update-plan-progress 21`: not run (left to the orchestrator).

## Known Stubs

None.

## Threat Flags

None. The listing's access check (listAccess) is unchanged, and the listing makes no chain call.

## Self-Check: PASSED

- FOUND: SharedAccountsListTest.php, SafeAccountController.php, links.task.yml, routing.yml, tdd-red/21-25-task1-red.* and tdd-red/21-25-task2-red.*
- FOUND (ancestors of repos/safe_smart_accounts HEAD): fb43c2d, 4352966, 94db0b1, 2f12424, 23b5ff7; (ancestors of fresh3 HEAD): 66165da, a5de661
