---
phase: 21-real-safe-reads-balances
plan: 36
subsystem: safe_smart_accounts
status: complete
tags: [d-25, treasury-reader, read-only, typed-values, assistant-seam, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: SafeSnapshotService current()/refresh(), SnapshotResult, BalanceSet; 21-20: PaymentState::evaluate(), PaymentView::status(); 21-33: TokenAmount"
provides:
  - "Service safe_smart_accounts.treasury_reader (TreasuryReaderInterface): snapshot() and payments(), plain PHP in and out"
  - "Value objects AccountSnapshot, BalanceLine, PaymentLine"
  - "Kernel TreasuryReaderTest: 17 tests, run with no request on the stack"
affects: [21-26, 21-27, 21-29, 21-32, phase-22-assistant]

estimate:
  tokens: 50000
actuals:
  tokens: 10360      # chars/4: git diff e541395..HEAD in repos/safe_smart_accounts (41441 chars)
  tasks: 2
  commits: 4         # MEASURED in repos/safe_smart_accounts: git rev-list --count e541395..HEAD = 4 (c82a0c3, 13fb02f, fd4ae34, 4f1a2d7). fresh3: 8b5fe8c (RED evidence), plus this docs commit
plan_head_before: "repos/safe_smart_accounts e5413951bcb06f3eede020e39cbea858273f160e"
plan_head_after: "repos/safe_smart_accounts 4f1a2d79d192353b99b359bf1217051c0370c95c; fresh3 (this docs commit)"

tech-stack:
  added: []
  patterns:
    - "A non-web read seam: entity interfaces and scalars in, typed value objects out; no request, form, render array or translated label"
    - "One status logic: the seam maps PaymentState::evaluate() and computes nothing itself"

key-files:
  created:
    - repos/safe_smart_accounts/src/Service/TreasuryReaderInterface.php
    - repos/safe_smart_accounts/src/Service/TreasuryReader.php
    - repos/safe_smart_accounts/src/Value/AccountSnapshot.php
    - repos/safe_smart_accounts/src/Value/BalanceLine.php
    - repos/safe_smart_accounts/src/Value/PaymentLine.php
    - repos/safe_smart_accounts/tests/src/Kernel/TreasuryReaderTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-36-task{1,2}-red.{json,xml} + -console.txt
  modified:
    - repos/safe_smart_accounts/safe_smart_accounts.services.yml

key-decisions:
  - "The interface's docblock states the three rules: no writes beyond the snapshot cache, no keys, and no access check (the caller checks access)"
  - "payments() takes the payment's amount in the network's native currency, the same way PaymentView does, so it needs the network registry"
  - "A payment with no nonce goes last in 'pending' (the database sorts NULL first)"

requirements-completed: []
---

# Phase 21 Plan 36: The read-only treasury interface (D-25) Summary

**One read-only service now gives a caller with no web request a fund's balances, owners, threshold and payments as typed values. The next phase's assistant can use it as is.**

## Performance

- **Done:** 2026-11-07 on desktop-dev, lane fresh3-p21.
- **Tasks:** 2 of 2.
- Three orchestrator fixes ran first (21-25 fixes 4 to 6). They are in 21-25-FIXES.md, not here.

## Task Commits

repos/safe_smart_accounts (branch 21-real-reads, pushed to the desktop hub):
1. `c82a0c3` test: read-only treasury interface (D-25, 21-36)
2. `13fb02f` feat: read-only treasury interface, snapshot half (D-25, 21-36)
3. `fd4ae34` test: pending and recent payments through the read-only treasury interface (D-25, 21-36)
4. `4f1a2d7` feat: read-only treasury interface, payments half (D-25, 21-36)

fresh3 (main):
1. `8b5fe8c` RED evidence for both tasks
2. the docs commit with this SUMMARY

## What it does

**snapshot($account, $refresh = FALSE)** returns an AccountSnapshot:
- the read state (fresh, read_failed, chain_mismatch, not_safe, network_unknown);
- `current`, TRUE only when the state is fresh;
- the owners in EIP-55, in chain order;
- the threshold and the chain nonce (as a decimal string);
- one BalanceLine per asset, native first;
- the read time, the error time, the network id and whether it's a test network.

It goes through SafeSnapshotService. So the 60 s cache and the 15 s Refresh minimum both apply.

**A failed read is never a zero.**
- After a failed read, the values are the last known ones, and `current` is FALSE.
- A Safe that was never read has no values at all: no owners, NULL threshold, no balances.
- A balance that couldn't be read has a NULL amount and an error code.

**payments($account, $which, $limit)** returns a list of PaymentLines.
- `'pending'` means awaiting action. These are the needs your approval, waiting for approvals, waiting for an earlier payment, ready and waiting for confirmation statuses. They come oldest nonce first, so the next payment to send leads.
- `'recent'` means everything else: sent, failed, cancelled and replaced. They come newest first.
- The limit is 1 to 50. Anything else throws InvalidArgumentException.
- Each line has the exact amount as a TokenAmount, the recipient, the description, the status key, approvals, approvals needed, next in line, the blocking payment, and the times and transaction hash.
- Every status comes from PaymentState::evaluate(), the same logic the payment pages use. The reader computes no status of its own and never reads the chain nonce.

**What it doesn't do:**
- It writes nothing of its own. The only stored effect is the snapshot cache, the same one the group fund tab's own read updates.
- It holds no key. It has no method that proposes, signs, sends, links or edits.
- It does no access checking. The caller must check that the person may see the account first. The interface's docblock says so (T-21-95).

## TDD Gate Compliance

Both REDs were recorded from the real run (`--log-junit`, in `tdd-red/`).

| Pair | RED (from the runner) | Why it failed | GREEN |
|------|-----------------------|---------------|-------|
| Task 1 (`c82a0c3`) | `Tests: 9, Assertions: 63, Errors: 9.` | The service didn't exist (ServiceNotFoundException), after setUp emptied the request stack | `13fb02f` |
| Task 2 (`fd4ae34`) | `Tests: 17, Assertions: 293, Errors: 6, Failures: 4.` | payments() didn't exist; the interface had only snapshot(); the bad arguments threw Error, not InvalidArgumentException | `4f1a2d7` |

- **Tracer gate (Task 1):** no `gate` attribute, and the verify is automated only. Re-run, then expanded.

**Mutants** (each restored, file byte-identical after):
- the amount built through a float: the exact-amount test fails;
- no newest-first sort for 'recent': the recent test fails;
- next in line worked out by the reader itself: the pending test fails.

## Verification

All PHP runs on desktop-dev, lane fresh3-p21, through `p21-phpunit.sh`.

| Check | Result |
|-------|--------|
| TreasuryReaderTest after Task 1 (at least 6 tests) | `OK (9 tests, 195 assertions)` |
| TreasuryReaderTest after Task 2 (at least 11 tests) | `OK (17 tests, 348 assertions)` |
| Full safe_smart_accounts suite on 4f1a2d7 | `OK (623 tests, 9210 assertions)` |
| Full group_treasury suite on ed980c3 (after this plan) | `OK (174 tests, 6854 assertions)` |
| The web-types grep on the interface, service and value objects | nothing printed |
| The payments() grep (no chain or nonce read, no own next-in-line, no float) | nothing printed |
| `grep -c safe_smart_accounts.treasury_reader` services.yml | 1 |
| `grep -c payment_state` services.yml | 3 |
| phpcs (Drupal, DrupalPractice) on the 7 changed files | clean |

## The plan's must_haves

- **D-25:** one service, `safe_smart_accounts.treasury_reader`, behind TreasuryReaderInterface, with snapshot() and payments() as specified.
- **Plain PHP:** a reflection test checks the interface has only those two methods, takes no Request, form state or array, and returns AccountSnapshot and array.
- **No writes, no keys:** the test checks the entity counts are unchanged and the only RPC methods used are eth_chainId, eth_getCode, eth_call and eth_getBalance.
- **No zeros for failures:** the read_failed, never-read and reverting-token tests.
- **One status logic:** each line's status equals `PaymentView::status($tx, $safe, NULL)['key']`, across all 9 status kinds but needs_your_approval (which needs a viewer).
- **No request:** every test empties the request stack in setUp and asserts it's empty.
- **No access check:** stated in the interface's docblock.

## New user-facing strings (for the 21-29 copy review)

None. The interface has no translated text by design. The two exception messages ("Payments are 'pending' or 'recent'." and "The limit must be 1 to 50.") are for developers.

## Deviations from Plan

1. **Task 1's interface had only snapshot().** Task 2 added payments(). So no commit has a stub that throws.
2. **TreasuryReader takes a fourth argument, the network registry.** A payment's amount is in the network's native currency, and the registry gives its decimals and symbol. PaymentView does the same.
3. **The value objects are `final class` with readonly properties**, like SnapshotResult, not `final readonly class`. They behave the same.
4. **The test puts the popped requests back in tearDown().** The test kernel's tearDown cleans up the request's session, and without a request it raises a deprecation.
5. **The exact-amount test writes the wei value straight to the column.** The decimal field rounds the value on save (see the bug below). The test checks the reader's own path is exact.
6. **The tracer test uses a hand-built native balance of 0.52 ETH**, not the 0-balance fixture. That way the amount can't pass by being zero.
7. **A payment whose stored value can't be read as base units is left out.** The field doesn't allow that, so it can't happen. The reader never makes up a zero.
8. **`ddev drush cr` and the /user/login curl were skipped.** The lane (fresh3-p21) is a test runner with no installed site.

## Reported bug, not fixed here (needs a ruling)

**A payment's amount is changed when it's saved.** `safe_transaction.value` is a core `decimal(28,0)` field. Its preSave() runs `round()`, which turns the value into a float. Only 14 significant digits survive.
- Example: 1234567890123456789012 wei is saved as 1234567890123500000000 (rounded up).
- Most typed amounts have few significant digits, so they're safe. An amount like 0.123456789012345678 ETH, or a "send everything" of an odd balance, changes silently.
- The approvers then sign, and the Safe sends, the changed amount. It can be more than was proposed.
- A fix needs a field change: for example a string field for the wei value, or a decimal field type that skips the float. That changes the entity schema, so it needs the orchestrator's ruling.

## Steps skipped under the orchestrator's rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used; the docs commit is pathspec-only.
- `roadmap update-plan-progress 21` was run (ROADMAP had no other uncommitted change): 35/46.

## Known Stubs

None.

## Threat Flags

None. The new service is reachable only from PHP; no route exposes it in Phase 21 (T-21-95).

## Self-Check: PASSED

- FOUND: the 6 created source and test files, services.yml, tdd-red/21-36-task1-red.* and tdd-red/21-36-task2-red.*
- FOUND (ancestors of repos/safe_smart_accounts HEAD): c82a0c3, 13fb02f, fd4ae34, 4f1a2d7; (ancestor of fresh3 HEAD): 8b5fe8c
