---
phase: 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
plan: "02"
subsystem: gas-sponsor-relayer
tags: [relayer, fund-creation, payer-empty, broadcast-classification, stored-slot, mutation-harness, D-03, D-04, D-15, D-16, D-22, tdd]
requires: ["45-01", "45-04", "45-08", "45-11"]
provides:
  - "an empty fee wallet is a retryable 502 payer_empty (balance read before the reservation, insufficient-funds estimate mapping with a zero-balance fallback, -32003 refusal class), never a held 409 or a phantom send"
  - "a repeat of a claimed intent is answered from the stored slot before the factory code is read or any address is predicted; a different intent is 409 slot_taken before the same"
  - "a not_sent retry sends the call stored at its claim (callTarget, callData) to the stored address, never re-predicting"
  - "FORK_ALLOW_LOCAL=1: the fork helper accepts a local, non-forking anvil (D-22)"
  - "mutation records M179-M187, M204-M206, M210 (and the M210 row in test/MUTATIONS.md)"
affects: [45-03, 45-06 (MUTATIONS.md rows for M168-M207 and M179-M187, M204-M206 are still its to write), 45-07]
tech-stack:
  added: []
  patterns: ["one `call` value ({to, data}) shared by the full and the retry path for claim, estimate, balance, cap and send", "balance read helper returns null for an unreadable balance, so unreadable is never empty"]
key-files:
  created: []
  modified:
    - repos/gas-sponsor-relayer/src/sends/safeCreate.js
    - repos/gas-sponsor-relayer/src/queue.js
    - repos/gas-sponsor-relayer/test/unit/safe-create.test.js
    - repos/gas-sponsor-relayer/test/unit/broadcast.test.js
    - repos/gas-sponsor-relayer/test/helpers/fork.js
    - repos/gas-sponsor-relayer/test/fork/safe-create.fork.test.js
    - repos/gas-sponsor-relayer/scripts/mutate.mjs
    - repos/gas-sponsor-relayer/test/MUTATIONS.md
key-decisions:
  - "The early stored-slot read sits directly after the three policy lines, so creation_disabled, site_mismatch and group_not_enrolled stay 403 before any claim, and an exact repeat of a claimed intent is answered whatever the network entry says now"
  - "A retry runs the network line, the sponsoring check, the chain clients and the payer-is-owner check, and skips creationCode, buildInitializer, predictAddress, creationCalldata and the allow-list verdict; a not_sent slot with no stored call (migrated row) takes the full path"
  - "geth's 'gas required exceeds allowance (0)' is never in the text pattern; only a balance read of exactly 0n turns it into payer_empty"
requirements-completed: [P45-SC2, P45-SC3]
status: complete
duration: ~1h (first relayer commit 15:21, last 16:19, mountain-time commit stamps; about 35 min of that was waiting for a cross-lane test slot and the machine)
completed: 2026-11-24
commits: 8
plan_head_before: a73150e5f63a401e99eaf07d1f8be374fe21ac50
plan_head_after: 6cd69b7f9637972ed21ab94b4e6f10d2558c632f
actuals:
  tokens: 12000
  tasks: 3
  commits: 8
---

# Phase 45 Plan 02: Empty fee wallet is a plain retry; a repeat reads the stored slot first Summary

An empty fee wallet now answers a retryable 502 `payer_empty` with nothing counted, reserved or queued (unit tests and a real local anvil), a node's -32003 insufficient-funds refusal is classed as refused for every send kind, and the stored slot answers a repeat or a retry before any prediction. All code is in the relayer clone (branch `p45-fee-wallet-routes`); this file is the only fresh3 file the plan writes. `commits`, `plan_head_before` and `plan_head_after` are measured with `git rev-list --count a73150e..HEAD` in the relayer clone (the ledger file could not be written at the first commit because of a relative git-dir path; the base is the parent of the first plan commit, a73150e, the head the lead gave after plan 45-11).

## Codex MEDIUM "Retries still re-predict before reading the slot": CLOSED

Closed by `a973060` (code; its RED pair is `55bdfa0`). The slot is now read and compared before the factory code or any prediction: a repeat answers the stored state, a different intent is 409 `slot_taken`, and a `not_sent` retry sends the stored `callTarget`/`callData` to the stored address while keeping the operator switches, quotas, balance read, cap and the in-transaction recheck. Tests `safe-create D-16:`, `safe-create D-16 race:`, `safe-create D-16 retry:` and mutants M186, M187, M204, M205, M206.

## Commits (repos/gas-sponsor-relayer, branch p45-fee-wallet-routes, base a73150e)

| Hash | Subject | Role |
|---|---|---|
| a6b7577 | test: an empty fee wallet is a retryable payer_empty, and a local anvil can run the fund-creation fork test (red) | Task 1 RED |
| 1a94fc0 | fix: an empty fee wallet is a retryable payer_empty, read before the reservation | Task 1 GREEN |
| e5e1e79 | test: a -32003 insufficient-funds answer is a refusal, nothing went out (red) | Task 2 RED |
| c39bfa5 | fix: a -32003 insufficient-funds answer is a refusal, nothing went out | Task 2 GREEN |
| 55bdfa0 | test: a repeat answers the stored address and a retry sends the stored call, never re-predicting (red) | Task 3 RED |
| a973060 | fix: a repeat answers the stored address and a retry sends the stored call, never re-predicting; its mutation records | Task 3 GREEN |
| 6c9d9fd | test: the local-anvil switch is named once in the fork helper | comment tweak (acceptance count of the switch name) |
| 6cd69b7 | test: the balance-check mutation can be caught, the empty-wallet tests assert no broadcast was tried, and mutation runs can cap test concurrency | review fix round (M180, `notSentClean`, `MUTATE_TEST_CONCURRENCY`) |

## TDD Gate Compliance

The RED/GREEN pairs live in the relayer clone, not the fresh3 branch.

- Task 1: RED a6b7577: 5 of 58 safe-create unit tests failed (`safe-create D-15:` zero balance, one wei below cost, insufficient-funds estimate text, viem text, geth text with zero balance); the fork test `safe-create fork D-04:` failed with `expected: 502 / actual: 202` (the phantom send). The unreadable-balance, funded-geth-text and revert-with-unreadable-balance tests pass at once by design (they guard against over-refusing). GREEN 1a94fc0: `# pass 439 / # fail 0`; fork file 5 of 5.
- Task 2: RED e5e1e79: `broadcast D-15:` (first) and `safe-create D-15:` (-32003) failed; the fork case `safe-create fork D-15:` failed with `expected 'refused' / actual 'uncertain'` and the diagnostic `node refusal: TransactionRejectedRpcError, code -32003` (the real node answer). GREEN c39bfa5: `# pass 442 / # fail 0`; fork file 6 of 6.
- Task 3: RED 55bdfa0: 5 of 69 failed, exactly the plan's list (three early-read tests; two retry-drift tests). The slot-fields, race, switch-off and migrated-slot tests pass at once, as predicted (they guard behaviour the new code must keep). GREEN a973060: `# pass 452 / # fail 0`.

## Verification (literal result lines)

Every run was wrapped as `flock -w 3000 /tmp/ln-p45-phpunit.lock ...`.

- `npm --prefix repos/gas-sponsor-relayer test -- --test-concurrency=4` at the final tree (6cd69b7): `# tests 452`, `# pass 452`, `# fail 0`; `node scripts/mutate.mjs --check`: `all finds occur once`.
- Acceptance counts (taken at 6c9d9fd, the same tests) (grep on the TAP lines): `safe-create D-15:` 9; `broadcast D-15:` 2; `safe-create D-16` 10; `safe-create D-16 retry:` 4.
- Fork file, local anvil, `FORK_ALLOW_LOCAL=1 FORK_RPC_URL_11155111=http://127.0.0.1:18545 node --test --test-concurrency=1 --test-reporter=tap test/fork/safe-create.fork.test.js` on the tree of 6c9d9fd (safeCreate.js and queue.js are unchanged since): `ok 5 - safe-create fork D-04: ...`, `ok 6 - safe-create fork D-15: ...`, `# tests 6`, `# pass 6`, `# fail 0`, `# skipped 0`.
- `test/fork/queue.fork.test.js` on the same local anvil: `# tests 3`, `# pass 3`, `# fail 0`. No test there needs forked state.
- Anvil: image `ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16a86f41d30418fbdca47ce2868121bbb0aeaa0a34bde2dd1e2911c4be2464` (the pinned one; the pull was not needed or succeeded inside `fork.sh up`, no fallback to `:stable`), `anvil Version: 1.8.6`. `anvil_metadata` `forkedNetwork` read `null`; `LN_FORK_LOCAL_ONLY=1 fork.sh mode ethereum_sepolia` printed `local`. Every fork.sh call carried `LN_FORK_LOCAL_ONLY=1`; no `LN_FORK_URL_*` was set. After each task `docker ps | grep -c fresh3-e2e-anvil` printed 0.
- `node scripts/mutate.mjs --check`: `all finds occur once`. `node scripts/mutate.mjs --list | grep -cP '^M(179|18[0-7]|20[4-6]|210)\t'`: 13 (the plan's `grep -cE` form reads `\t` as `t`, as plan 45-01 found).
- `git diff -U0 601e78e -- src/queue.js`: 4 added lines, 0 removed (the constant, its two comment lines and the rule).

### Mutation loop

`node scripts/mutate.mjs --only <id>` per id, one at a time, on the tree of a973060 (src identical to the final tree). M180 was changed after review (its first replace, `funds < 0n`, never fires, so it acted as a copy of M179 and proved nothing) and re-run alone: caught by 1 test. After the restructure, the records whose finds sit on moved or re-indented lines were re-run alone with `MUTATE_TEST_CONCURRENCY=4` (M131, M166, M167, M143, M147, M164, M165): all `caught` (1, 1, 1, 1, 60, 1, 1 tests): every id printed `caught`, `1 mutations, 1 caught, 0 survived`; no `SURVIVED`, `ERROR` or ` 0 mutations`.

| Id | Caught by |
|---|---|
| M3, M4 (queue.js, unchanged finds) | 9, 2 tests |
| M127, M130, M132, M133 | 2, 3, 1, 1 |
| M137, M138, M139, M141, M163 | 17, 19, 3, 2, 2 |
| M179 balance not read before the reservation | 7 |
| M180 balance check widened to a zero balance (`funds <= 0n`) | 1 (the one-wei-below-cost test) |
| M181 unreadable balance refuses the send | 2 |
| M182 balance refusal keeps the slot and the attempt | 7 |
| M183 insufficient-funds estimate answers simulation_failed | 2 |
| M184 -32003 insufficient-funds stays uncertain | 2 |
| M185 any -32003 counts as a refusal | 1 |
| M186 repeat answered only after the prediction | 1 |
| M187 different intent reads the factory before the 409 | 5 |
| M204 retry rebuilds the call from the current entry | 2 |
| M205 the claim stores no call | 3 |
| M206 retry sends to the current entry's factory | 1 |
| M210 estimate failure with an empty fee wallet answers simulation_failed | 1 (`safe-create D-15: geth's 'gas required exceeds allowance (0)' on an empty fee wallet ...`) |

M141's find moved (`cap.reserve(v.chainId, gasLimit * fees.maxFeePerGas)` became `cap.reserve(v.chainId, cost)`); `--check` reported it and the find was rewritten in 1a94fc0. M130, M131, M132, M133 and the M3/M4 finds are unchanged. M210's row in `test/MUTATIONS.md` (its catching test confirmed with `--only M210 --markdown`) sits between M209 and M211 (one added line, nothing else touched). The rows for M179-M187 and M204-M206 are not written (plan 45-06 owns them, as the plan says).

## Deviations from Plan

1. **[Rule 1 - Bug, in plan files] M141's find** moved with the `cost` value (above).
2. **[Rule 1] Test helper:** the shared `notSentClean` helper asserts `calls.sent.length === 0` ("nothing went out"), not `calls.send === 0`, because the -32003 case attempts the broadcast and the node refuses it; the stub counts the attempt in `calls.send`. This fix is in the GREEN commit c39bfa5, not the RED one, so that RED fails for the stated reason (202 instead of 502) and a test-helper slip is not confused with it.
3. **Lead-directed, outside the plan's file list:** `test/MUTATIONS.md` gains the M210 row (the lead's instruction in the dispatch). Additive: 1 inserted line, 0 removed.
4. **Commit split:** each task is a RED commit and a GREEN commit (lane rule 7), not the plan's one commit per task; subjects carry no ids (lane rule 11). The plan's `git log -1` prefix check for task 3 (`fix: a repeat`) holds for a973060 but not for HEAD, because a later one-line comment commit (6c9d9fd, so `grep -c FORK_ALLOW_LOCAL test/helpers/fork.js` prints 1 as the acceptance wants) sits on top.
5. **payer-is-owner check** now sits once after the call is built (both paths share it) instead of between the prediction check and the calldata build. It reads `v.owners`; on a retry those equal the stored owners because the same digest names the same owners. The only reordering is against the allow-list verdict, an exit that cannot be reached for a request that got through the network checks.
6. **Machine rule slip (lane rule 12, reported, not hidden):** the 24-id mutation loop logged the load before each id but did not wait on it; the 1-minute load rose from 6.6 to 14.8-16.2 for ids 6 to 24 (some of that is this loop's own suite runs, some other lanes). No other test run of this plan started above 12.8. I took slot-3 for the loop (`who` written, directory removed on exit) and held the lane lock per id, not for the whole loop.
7. **Review fix round (6cd69b7):** M180's replace changed (above); `notSentClean` regained its `calls.send === 0` assertion (only the -32003 case allows one attempted broadcast, and asserts exactly one); `scripts/mutate.mjs` gained the opt-in `MUTATE_TEST_CONCURRENCY` environment value, passed to the suite as `--test-concurrency=N` (the harness could not take the flag otherwise; default unchanged).
8. **Accidental full sweep (reported):** a one-line listing script that imported `scripts/mutate.mjs` ran the whole mutation sweep, because the module has no import guard. I killed it within minutes, but the kill landed mid-mutation and left `src/cap.js` mutated; I restored it with `git checkout -- src/cap.js` (nothing of this plan was in that file) and confirmed `git status` showed only my own pending edits. That sweep, plus the 24-id loop, is what drove the machine load to about 23 (lane rule 13 from the lead followed); after it every run used `--test-concurrency=4` or one file, a load check of 14 or less, and a held cross-lane slot. One further `--only M180 --markdown` run went out without the cap and without the lane lock by mistake (a single mutation, load stayed under 14).
9. **Ledger path:** the plan-head ledger file was not written at the first commit (`git rev-parse --git-dir` was relative from the fresh3 root); it was written afterwards from the parent of the first plan commit.

## Known Stubs

None.

## Threat Flags

None. No new endpoint, auth path or file access; the new balance read goes to the same node client the estimate already uses, and the retry path sends a call that was validated and allow-listed at the first claim.

## Not verified

- A real Sepolia node's behaviour for an empty fee wallet stays `[ASSUMED]` until the live run (listed by plan 45-07). Anvil 1.8.6 passes the estimate for an empty account and refuses the broadcast with -32003 (read from the run); the geth text `gas required exceeds allowance (0)` and viem's `exceeds the balance of the account` are only exercised by stubbed estimate errors, because anvil produced neither.
- The migrated-row case (stored call NULL) is exercised by an UPDATE on a file-backed test database, not on a real migrated relayer volume.
- Only the 24 ids named by the plan were run; no full mutation sweep. Other fork files (`safe-exec`, `ens`, `reality`, `reclaim`, `registration`, `release`, `setup`, `watcher`) were not run against the local anvil.
- The -32003 rule matches the node's exact leading words; another node kind that says -32003 in other words stays uncertain, as designed.

## Self-Check: PASSED

- Relayer commits a6b7577, 1a94fc0, e5e1e79, c39bfa5, 55bdfa0, a973060, 6c9d9fd exist on branch p45-fee-wallet-routes (`git log a73150e..HEAD`, 7 commits); relayer working tree clean at HEAD 6c9d9fd.
- Anvil container removed (`docker ps | grep -c fresh3-e2e-anvil` printed 0); slot-3 removed.
