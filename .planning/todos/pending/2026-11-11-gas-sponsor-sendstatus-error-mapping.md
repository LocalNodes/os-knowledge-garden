---
created: 2026-11-11
title: gas_sponsor sendStatus() maps every read failure to Unavailable, keeping NULL for send_not_found
area: web3
gate: launch
source: Codex gas_sponsor dedupe review, cc3d437..dedupe (25-REVIEWS.md, 2026-11-11), tagged LAUNCH under the orchestrator's pilot-grade ruling
---

## Problem

Codex [LAUNCH] [MEDIUM] src/SelfHostedRelayer.php:334: `sendStatus()` inherits the shared HTTP error mapping. On a status read, a 403 or a 404 other than `send_not_found` throws Refused, 409 Conflict, 429 CapReached and 503 NotConfigured. The design said every read failure is Unavailable, because a read sends nothing.

## Fix

Map read failures to Unavailable, keep NULL for a 404 `send_not_found`, and update the tests that assert the inherited mappings. Do it before launch. It costs no money in a pilot: callers only read state with it.
