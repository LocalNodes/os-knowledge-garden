---
created: 2026-11-07
title: Mainnet review of the Reality.eth answer window and bond source (Tom decides)
area: governance
resolves_phase: before the first mainnet Group (after the Phase 25 Snapshot X spike)
files:
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-SX-SPIKE.md
  - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-FRAMEWORK-COMPARE.md
---

## Why

Phase 25 uses a short Reality.eth timeout and cooldown on testnet (D-16, D-27). The window is the delay members see between a vote passing and money moving. It is also when a wrong "yes" answer can be challenged. On testnet the relayer's wrong-answer watcher and the organizer alerts cover it. On mainnet it moves real money.

## Decide (Tom, after the Snapshot X spike result)

1. **Window length on mainnet:** the timeout and cooldown. Weigh how fast payments arrive against how long anyone has to challenge a wrong answer.
2. **Bond source and size:** the community's sponsor relayer pays every bond. Members never pay. How large a bond, and is the relayer's spend cap enough to cover bonds plus challenges?
3. **Or switch:** if the spike fires D-26 trigger (d), Snapshot X executes from the Safe with no oracle window, and this review becomes moot.

## Inputs

- `25-SX-SPIKE.md` results table.
- `25-FRAMEWORK-COMPARE.md`: the Reality module was last audited in 2021 and last released in 2022.

## Also before mainnet: relayer support for the batch SafeSnap shape (orchestrator, 2026-11-08, 25-13 ruling)
The Snapshot app writes payment proposals in the batch shape: safes[].txs[] = {hash, nonce, transactions[], mainTransaction}. The relayer's `moduleTransactions()` (repos/gas-sponsor-relayer/src/answer.js) reads only the sx shape, txs = [[{to, value, data, operation, nonce}]], and answers a batch-shape proposal with bad_plugin.
- In Phase 25 such proposals show a "won't be sent automatically" note (25-21 addendum).
- Before mainnet: teach `moduleTransactions()` the batch shape, using each batch's mainTransaction. Add a unit test from safe_governance's tests/fixtures/hub/proposal-final.json.
