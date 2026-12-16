---
created: 2026-11-11
title: A hashed send whose nonce another transaction took at finalized should stop waiting and say "Not sent. You can try again."
area: web3
gate: launch
source: Phase 25 25-29(i) tail, orchestrator ruling 2026-11-11 (25-ORCH-INBOX.md, "QUESTION: the not_sent follow-up has nothing to key on"), option (c)
---

## Problem

Since relayer round 2, a sponsored send that the relayer broadcast returns a 202 with its hash. It never becomes a hold. safe_governance (`start_hash`, `answer_hash`, `execute_hash`) moves to the reporting, safety_check or sending states, and SSA stores `blockchain_tx_hash` with status pending. Holds are created only for unknown outcomes with no hash, so the relayer's `not_sent` proof (gas_sponsor `sendStatus()`, `status: not_sent` with consumedBy and consumedBlock, given only after finalization) is never read. A hashed send whose nonce was taken by another transaction keeps waiting until the existing dropped and replaced handling settles it.

## Fix

In the hashed sending states, read `sendStatus($chain_id, $hash)`. Release to "Not sent. You can try again." only on a positive `not_sent` for the same chain and hash whose consumedBy is not one of the send's own hashes. NULL, pending, mined, any SponsorException, and a malformed answer all keep waiting, each with a test. Do it before launch. The orchestrator ruled it a new corner, outside the pilot (no money moves either way).
