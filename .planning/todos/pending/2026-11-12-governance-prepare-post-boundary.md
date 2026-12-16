---
created: 2026-11-12
title: Keep voting preparation behind the appropriate request and proof boundary
area: governance / proven session
source: Job 80; t-proof-codex.md and fc governance reads
---

**MISMATCH — stored state:** `~/orch/t-proof-codex.md:19–23` says `SetupApprovals::prepare()` creates a Safe transaction and saves voting setup state. That differs from the recorded reason's description of preparation as read-only and changing nothing stored. The supplied `fc-safe_governance-wallet-codex.md` covers Cancel-removal tests; it gives no `prepare()` finding or corroborating line. No corresponding preparation finding was located in the supplied `fc-*-codex.md` reads. The reason below is recorded unchanged in substance, not treated as verified behavior.

## Problem

Voting setup preparation can be reached through GET, without a POST or a signature-proven session. The proof read says an unproven organizer can request `/group/{group}/votes/setup/messages` while setup is awaiting preparation, and that the controller calls `prepare()`. It says this saves setup state but does not itself move funds.

Source read on 2026-11-12: `~/orch/t-proof-codex.md:19–23`, finding 3, MEDIUM. Its file/line pointers are `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/ProofRoutes.php:85` and `composer.lock:7651`; the latter pins the dependency whose `SetupSignatureController::messages()` and `SetupApprovals::prepare()` the reader traced. The report supplies no line number for those two dependency methods, so none is invented here. The proof guard's GET exemption is identified in the same finding. This is a source-record discrepancy, not a new audit.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: state changes are covered by the proof-guard fix already in progress; the preparation step is regarded as read-only and changing nothing stored. Both parts of that reason are preserved here, alongside the MISMATCH above. This file does not declare the in-progress fix complete.

## Trigger and fix

Revisit this item when that proof-guard fix is collected: reconcile the preparation behavior with the recorded read-only premise. The outside read's proposed correction is a CSRF-protected POST requiring proof for preparation that writes, with GET kept read-only and the corresponding `safe_governance` change. No route, guard or module is changed by this filing.

The founder may reverse this.

## Correction, 2026-11-12 (orchestrator)

The MISMATCH above is right and the recorded reason was wrong: `SetupApprovals::prepare()` does write (it creates a Safe transaction and saves setup state). What makes this safe to leave for now is the proof-guard fix (`fix/proof-guard` `d3ff7a41`): the setup-messages route is listed in `ProofRoutes::PROOF_ON_READ`, so GET and HEAD on it need a session proven by a wallet signature. What remains is the correction the outside read proposed: move `prepare()` behind a CSRF-protected POST in the next `safe_governance` release, then drop the route from `PROOF_ON_READ`. This todo stays open until that release.
