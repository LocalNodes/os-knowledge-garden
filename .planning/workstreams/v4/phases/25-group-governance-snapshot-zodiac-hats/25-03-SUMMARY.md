---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 03
subsystem: governance-test-tooling
status: complete
tags: [snapshot, safe-eip1271, ensv2, zodiac-reality, hats, github-actions, live-sepolia, d-24]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-02 tests/governance package (viem 2.57.10), lib/governance.mjs builders, smoke.mjs --fork
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-01 TA-2 (CI seed secret) and TA-3 (faucet funding), both answered 2026-11-08
provides:
  - smoke.mjs --live, the live D-08 path (Safe deploy, Safe-owned ENSv2 name, Reality template, Safe-signed settings, sequencer POST, full hub read-back)
  - .github/workflows/governance-smoke.yml, dispatch-only from main, SHA-pinned actions, the seed in one step's env
  - lib/hub-space.mjs (pure hub read-back comparison), lib/chain-time.mjs (block-time wait), lib/nonces.mjs (explicit nonce counter), with unit tests (53 tests)
  - 25-WAVE0-SMOKE.md, Result PASS, the D-24 hard stop cleared
  - Reality template id 130 on Ethereum Sepolia for 25-11 (reality_template_id)
affects: [25-10 onward (D-24 gate released), 25-11 reality_template_id, 25-27 judge (same workflow pattern), gas-sponsor-relayer hub reads]
tech-stack:
  added: []
  patterns:
    - pure comparison module plus thin network wrapper, so the hub verdict is unit-tested without the hub
    - wait on chain block time, never the wall clock, for commit-reveal ages
    - explicit per-account nonce counter read once from the pending count
    - live-network proof only inside a dispatch-only GitHub Actions job holding a throwaway testnet seed
key-files:
  created:
    - .github/workflows/governance-smoke.yml
    - tests/governance/lib/chain-time.mjs
    - tests/governance/lib/hub-space.mjs
    - tests/governance/lib/nonces.mjs
    - tests/governance/test/chain-time.test.mjs
    - tests/governance/test/hub-space.test.mjs
    - tests/governance/test/nonces.test.mjs
    - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-WAVE0-SMOKE.md
  modified:
    - tests/governance/smoke.mjs
    - tests/governance/README.md
    - tests/governance/package.json
    - .gitignore
decisions:
  - "The PR to GitHub was opened, reviewed and merged by the orchestrator (technical PR ruling 2026-11-07); this lane fixed review findings on hub main and the orchestrator rebuilt PR #56 from them each round."
  - "Nonces come from our own counter (pending count read once, then n, n+1, ...), not viem 2.57.10's nonceManager, which hands a fresh wallet nonce 0 repeatedly."
  - "The hub read-back compares the whole space with the signed settings: strategies and params, validation, quorum, period, the full safeSnap safes multiset, members as a set, onlyMembers, treasuries and symbol, and empty admins and moderators. Extras are rejected."
  - "The CI seed stays a repository secret rather than a protected Environment, because moving it needs Tom to re-enter the seed and the wallet is a throwaway on a test network; the job runs only when dispatched from main."
  - "Reality template id 130 on Ethereum Sepolia is the Zodiac default template that 25-11 records."
requirements-completed: [GOV-01, GOV-02]
metrics:
  duration: about 3 h elapsed (2026-11-07 23:11 to 2026-11-08 02:15, -0700), across several executor sessions and four review rounds
  completed: 2026-11-08
actuals:
  tokens: 22000
  tasks: 3
  commits: 38
plan_head_before: df03f7d750843c53ee8e73fed293b64897c0435b
plan_head_after: 30e4d104bb044cfa708bfde28fc11c91dc9f63ba
---

# Phase 25 Plan 03: Live Sepolia governance smoke (D-24 hard stop) Summary

A threshold-2 Safe on live Ethereum Sepolia owns a freshly registered ENSv2 name and signed its Snapshot space settings, the testnet sequencer accepted them and the testnet hub serves the space with network 11155111 and no admins, so the D-08 premise holds and the D-24 hard stop is cleared.

## What was built

**Task 1, live mode of the smoke script (tracer, commit 09f4098).** `smoke.mjs --live` reads only its environment (`SMOKE_MNEMONIC`, `SMOKE_RPC_URL`, `SMOKE_EXPLORER_TX`, `SMOKE_HUB`, `SMOKE_HAT_ID`) and prints one `STEP` line per step: owner balances, the 2-of-2 Safe deploy with owners and threshold read back, the MockUSDC mint and approve, the ENS commit, the commit-age wait, the register with the Safe as owner and the owner read back, the Reality createTemplate with the id from LogNewTemplate, the settings, both owners' SafeMessage signatures checked by `isValidSignature`, the sequencer POST and the hub read-back. It ends with `SMOKE PASS` or `SMOKE FAIL <step>`, or `REFUSED <status> <body>` and exit 3 on a sequencer refusal. It never prints the mnemonic or a key. The fork run with anvil's public mnemonic and `SMOKE_HUB=off` printed SMOKE PASS.

**Task 2, the dispatch-only workflow (commit 6db97b9).** `governance-smoke.yml` triggers on `workflow_dispatch` only (input `hat_id`), has `permissions: contents: read`, a concurrency group and a 30-minute timeout. It pins `actions/checkout` v7.0.1 `3d3c42e5…` and `actions/setup-node` v7.1.0 `949feb24…` by full SHA, both older than 14 days and recorded in the README. It reads the Ethereum Sepolia RPC URL and explorer `tx_url` from localnodes_web3's registry YAML in a prior step, runs `npm ci --prefix tests/governance --ignore-scripts`, and passes `secrets.SYNPRESS_SEED_PHRASE` only in the env of the one live step. No artifact is uploaded. Both 21-46-style checks passed.

**Review fixes for PR #56 (commits 46d8859 to b220ee8).** Four Codex rounds, described below, added three pure modules with tests: `lib/hub-space.mjs` (`compareHubSpace`, `hubSpaceVerdict`), `lib/chain-time.mjs` (wait until the head block's timestamp is at least the commit block's timestamp plus 61) and `lib/nonces.mjs` (explicit per-account nonce counter). The job also gained `if: github.ref == 'refs/heads/main'`, and `.gitignore` un-ignores `tests/governance/vendor/` so the pinned `Arbitrator.bin` from 25-06 reaches a clean clone and `vectors.mjs --check` passes there.

**Task 3, PR, merge, live run and evidence.** The orchestrator opened PR #56 (`gov-smoke-wave0`) from GitHub's main, reviewed it with Codex until it answered MERGE, squash-merged it as `9fa8ee5f0829835936454680be17a4febb8e04b5` at 2026-11-08T09:04:39Z and dispatched run 42465627510. The run gave SMOKE PASS in 2 min 53 s. This lane wrote `25-WAVE0-SMOKE.md` from the run log and a fresh hub read made from desktop-dev (commit listed below). The evidence:
- Run https://github.com/LocalNodes/os-knowledge-garden/actions/runs/42465627510, head sha `9fa8ee5`.
- Safe `0x104c533758151051f35c8E59B05AC4707516f0Bd`, owners `0xc0eE95AE5a54b0AFa511c453459f4d29e22aA4c9` and `0xE6F18F6d6cB38a502e483e327eABA98c2195b67f`, threshold 2. Owner 1 held 0 wei before the run.
- ENS `ln-smoke-125b65.eth`, owner read back as the Safe.
- Six transaction hashes with Blockscout links (Safe deploy, mint, approve, commit, register, createTemplate).
- Reality template id 130.
- `isValidSignature` returned `0x1626ba7e`.
- Sequencer receipt `0xb048a154…4798`, IPFS `bafkreie5…ypa4`.
- The hub served the space about 0.26 s after the receipt, on the first read, with network 11155111, admins [], moderators [], members [], the hats strategy on hat 3758.1.1, quorum 1, period 600, the predicted Reality module `0xa2894eBadAB77B6c21fC5792d4f58fc531D9e9a0` in safeSnap, the Safe as the "Group fund" treasury and symbol VOTE.

The GitHub tree at `9fa8ee5` holds the same git blobs as hub main for all 25 `tests/governance/` files and the workflow, so the run tested exactly the lane's code.

**Codex round 4 note (commit 30e4d10).** The hub-space fixtures used digit-only addresses, which have no letter case, so the "any case" tests could not catch a case-sensitive comparison. Three tests now use real EIP-55 addresses from the live run (the Safe, the Reality module, owner 1): a guard that each fixture differs from its lowercase and uppercase forms, signed checksummed against hub lowercase, and a signed lowercase member against a hub checksummed one. Mutation check: with the lowercasing removed from `lib/hub-space.mjs`, both new comparison tests fail (and one older test that lowercases the hats params JSON); the digit-only safeSnap and treasury "any case" tests still passed under that mutation, which confirms the gap Codex named. The file was restored with `git checkout`.

## The four Codex review rounds on PR #56

| Round | Verdict | Findings | Fixed in |
|---|---|---|---|
| 1 | FIX (Codex and the Claude API reviewer agreed) | (1) the ENS commit age used a 66 s wall-clock wait instead of block time; (2) the hub read-back checked only network and admins; (3) `vectors.mjs --check` failed with ENOENT on a clean clone because `vendor/reality/Arbitrator.bin` was not in the repo; (4) back-to-back sends after a lagging RPC could fail with "nonce too low"; (5) the job could run from any ref | 46d8859 (RED), 18f2098, 43eee2e, bfa92fe, ab7a50d, 65a9554; inbox 2895517 |
| 2 | FIX, two P2 | viem 2.57.10's nonceManager can return nonce 0 three times for a fresh wallet; `compareHubSpace` accepted extra safeSnap entries | 6bacbae (RED), e954bb9, 3314c93 (RED), e41b5d5; inbox 10c3aa8 |
| 3 | FIX, one P2 | `members` and `filters.onlyMembers` were neither queried nor compared, so an unsigned member or `onlyMembers: true` would pass; also compare `treasuries` and `symbol` when signed | 027c03e (RED), b220ee8; inbox 68fb52c |
| 4 | MERGE (incremental) | Minor note: the address fixtures are digits only | 30e4d10 (after the merge, lane only) |

Each RED test commit came before its fix. The orchestrator checked the Zodiac default template text against upstream `defaultTemplate.json` in round 1 (byte for byte equal) and the `Arbitrator.bin` sha256 against the pinned upstream file in round 2.

## Commits

| Commit | What |
|---|---|
| 09f4098 | feat: live mode of the smoke script, fork SMOKE PASS (Task 1) |
| 6db97b9 | feat: dispatch-only workflow with SHA-pinned actions (Task 2) |
| 8c98a4c | docs: Task 3 handoff to the orchestrator, phase stopped on TA-2 and TA-3 |
| b1cac07 | docs(25), orchestrator: TA-2 done, TA-3 funded, PR #56 round-1 review answer |
| 46d8859 | test: RED tests for the hub read-back comparison and the chain-clock wait |
| 18f2098 | fix: pure hub read-back comparison and chain-clock wait |
| 43eee2e | fix: smoke waits on block time, checks the whole hub space |
| bfa92fe | fix: un-ignore tests/governance/vendor |
| ab7a50d | fix: job runs only when dispatched from main |
| 65a9554 | fix: README documents the round-1 changes and the repository-secret choice |
| 2895517 | docs: inbox entry, round-1 fixes ready |
| 6bacbae | test: a lagging RPC must not hand out the same nonce twice |
| e954bb9 | fix: explicit nonces from our own counter |
| 3314c93 | test: safeSnap safes must equal the signed safes, extras included |
| e41b5d5 | fix: compare the whole safeSnap safes list |
| 10c3aa8 | docs: inbox entry, round-2 fixes |
| 027c03e | test: members, onlyMembers, treasuries and symbol must match |
| b220ee8 | fix: hub read-back compares members, onlyMembers, treasuries and symbol |
| 68fb52c | docs: inbox entry, round-3 fix |
| 30e4d10 | test: mixed-case address fixtures (round-4 note) |
| this commit | docs: 25-WAVE0-SMOKE.md, this summary, ROADMAP tick |

On GitHub, PR #56 landed as one squash commit, `9fa8ee5`.

**SHA note.** 25-ORCH-INBOX.md and the earlier `.continue-here.md` row cite b78324e and 85c4346 for Tasks 1 and 2. Those are the pre-rewrite SHAs: they are not ancestors of hub main. The same commits on hub main are 09f4098 and 6db97b9 (same messages, same author dates, identical trees for the touched paths).

**Commit count note.** `commits: 38` is the measured count of `plan_head_before..plan_head_after` (df03f7d..30e4d10). Twenty of them are this plan's (the table above, without the final docs commit); the rest are other Phase 25 plans (25-04 to 25-09 docs ticks and resume-table updates) and Phase 23 commits that landed on hub main in the same span.

## Verification run

- Task 3 verify (from the plan, verbatim): exit 0. `Result: PASS` present, 7 distinct 64-hex hashes (6 transactions plus the sequencer receipt), threshold 2, `"admins": []`, network 11155111, the template id, the run URL, and no `os-knowledge-garden-25-smoke` worktree in `git worktree list`.
- `cd tests/governance && npm test`: 53 tests, 53 pass, 0 fail (50 before the round-4 fixtures).
- `node tests/governance/vectors.mjs --check`: `vectors OK (11 files)`.
- Acceptance: the evidence file names the merged PR and the run URL; the two owners read back are distinct; owner 1's balance before the run is recorded as 0 wei.
- No secret or masked value is copied into the evidence file; the mnemonic and the checkout token appear there only as "masked".

## Deviations from Plan

**1. [Ruling] Task 3 steps 1 to 3 were the orchestrator's.** The plan had the executor open the PR from a worktree, review, merge and dispatch. Under the 2026-11-07 technical-PR ruling and the lane rule that nothing reaches GitHub from this lane, the orchestrator cut the branch, ran the reviews, merged and dispatched. This lane fixed findings on hub main and recorded the result. No worktree was created in this lane, so there was none to remove.

**2. [Rule 1 - Review findings] Three more library modules and their tests.** `lib/hub-space.mjs`, `lib/chain-time.mjs` and `lib/nonces.mjs`, plus `test/*.test.mjs` and the `npm test` script, are not in the plan's file list. They are the fixes for Codex rounds 1 to 3 (table above), each test-first.

**3. [Rule 1 - Review finding] `.gitignore` exception.** `!/tests/governance/vendor/` lets the pinned `Arbitrator.bin` (added by 25-06) reach a clean clone, so `vectors.mjs --check` passes in CI and on the PR branch.

**4. [Round-4 note] Mixed-case fixtures after the merge.** Commit 30e4d10 is on hub main only. GitHub main does not have it yet; it changes tests only and can ride the next PR.

## Auth gates

None in this lane. TA-2 (the CI seed secret) and TA-3 (faucet funding) were Tom's and were answered before the live run.

## Known Stubs

None. `smoke.mjs --live` is no longer a stub.

## Deferred Issues

- The sequencer STEP line prints `relayer [object Object]` because the receipt's relayer field is an object. Cosmetic; the receipt was accepted.
- The hub poll loop ignores GraphQL `errors`, so a broken query would wait 3 minutes and report "the hub did not serve the space". The query is valid today and the live read answered first time.
- The CI seed is a repository secret, not a protected Environment (decision above).

## Threat Flags

None beyond the plan's threat model. TM-64 (seed only in one step's env, dispatch only, no artifacts, nothing printed), TM-65 (actions pinned by SHA and age-checked), TM-66 (admins [], moderators [], members [] confirmed live and by a fresh read), TM-67 (merged only by the orchestrator after Codex MERGE) and T-25-SC (`npm ci --ignore-scripts` from the 25-02 lockfile: 13 packages, 0 vulnerabilities) all held in the run.

## Handoff notes

- 25-11: write `reality_template_id: 130` into localnodes_web3's ethereum_sepolia third-party settings.
- The D-24 hard stop is cleared; 25-10 onward may start.
- Next GitHub PR from this area should carry 30e4d10.

## Self-Check: PASSED

- Files exist: `.github/workflows/governance-smoke.yml`, `tests/governance/lib/{chain-time,hub-space,nonces}.mjs`, `tests/governance/test/{chain-time,hub-space,nonces}.test.mjs`, `25-WAVE0-SMOKE.md`.
- Commits are ancestors of HEAD: 09f4098, 6db97b9, 46d8859, 18f2098, 43eee2e, bfa92fe, ab7a50d, 65a9554, 6bacbae, e954bb9, 3314c93, e41b5d5, 027c03e, b220ee8, 30e4d10.
