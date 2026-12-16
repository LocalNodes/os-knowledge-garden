---
created: 2026-11-09
title: The relayer reserves and settles the total OP-stack fee (L1 data fee plus operator fee) on Base chains
area: relayer / money path
source: Codex round 3 HIGH #4, orchestrator ruling (25-ORCH-INBOX.md), Phase 30
files:
  - repos/gas-sponsor-relayer/src/cap.js
  - repos/gas-sponsor-relayer/src/queue.js
  - repos/gas-sponsor-relayer/src/sends/pipeline.js
  - repos/gas-sponsor-relayer/config/networks.json
---

## Problem
The relayer's reservations and settlement count execution gas plus value only. On OP-stack chains (Base Sepolia, Base), the wallet also pays the L1 data fee and the operator fee. viem computes the total in `op-stack/actions/estimateTotalFee.js`, and receipts carry `l1Fee`. So the actual spend can exceed the day or month cap.

## Interim (Phase 25)
Sponsoring on chain 84532 is refused with `chain_not_sponsored` (round-3 fix #4).

## Fix (Phase 30)
Reserve with the total fee estimate (execution + L1 + operator, plus a margin), and recheck it on each bump. Settle from the receipt's execution cost plus `l1Fee` and the operator fee. Re-enable 84532, with tests against an OP-stack fork.
