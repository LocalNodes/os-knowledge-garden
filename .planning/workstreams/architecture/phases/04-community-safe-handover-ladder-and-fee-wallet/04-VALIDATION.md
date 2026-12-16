---
phase: "4"
slug: "community-safe-handover-ladder-and-fee-wallet"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 4 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record with the handover ladder, spike cards, hand-off notes), so every check is a repo-root shell check on those documents. Source: `04-RESEARCH.md` "Validation Architecture" (V1-V12; its script ran against a synthetic good record and caught 17 of 17 planted cases; the plans extend it to V1-V13 with `selftest: caught 20 of 20`, V13 flagging any fee paid from a member's own wallet (F1); that proves the checks, not the record).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `awk`, `perl`, `git`) |
| **Config file** | none; Wave 0 writes `04-checks.sh` in this phase folder from the block in `04-RESEARCH.md`, each check selectable by name, plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/04-community-safe-handover-ladder-and-fee-wallet/04-checks.sh quick` (V1, V1b, V2, V3, V4, V4b, V9, V13) |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/04-community-safe-handover-ladder-and-fee-wallet/04-checks.sh all`, then `bash .planning/workstreams/architecture/phases/04-community-safe-handover-ladder-and-fee-wallet/04-checks.sh selftest` |
| **Estimated runtime** | ~2 seconds |

Fixed strings the documents must use so the checks are deterministic (from `04-RESEARCH.md`): the record file is `04-DECISION-RECORD.md` in this folder; ruling citations read `ID (MM-DD)` dated from the register (H4 accepts either of its two dates) and his own words (column 3) quoted verbatim; paper-test rows sit between headings `### 9.1 ` and `### 9.2 `, begin `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, `| single group |`, each with `| <same name>, web3-off |`; ladder rows `| L1 |` to `| L7 |` and in-batch rows `| L6.n |` in the research table's column order (owners, count, threshold, who signs, enforcer); member wording in marked blocks; spike headings `### Spike S4`, `### Spike S16` to `### Spike S20`, each with its five field lines; a final `## Files written`. ARCH-03, ARCH-07 and ARCH-08 are not yet answered: every line of the record naming one says "(not yet answered)" (V4b is strict). F32 is never called open. Notes: `V4-NOTES.md` carries `approveHash` and `one atomic batch` (merged NEST-01 / step 28 text), `BUILD-GUIDANCE-1124.md` carries `S16` (already true since the lead's guidance revision on 11-24). The scope check (V5) uses base `da95853d` (hub main, to which this branch was fast-forwarded on 11-24 night) and ignores the untracked `.planning/workstreams/v4/.verification-ledger.json` and `.planning/workstreams/architecture/state.json`.

---

## Sampling Rate

- **After every task commit:** quick once the record exists; V5 always.
- **After every plan wave:** full (V1-V12).
- **Before the phase is called planned-and-recorded:** full suite silent and `selftest` catching every planted case, plus a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` and that no tag is stronger than research gives it.
- **Max feedback latency:** 5 seconds.

---

## Per-Task Verification Map

Filled by the planner per task. Expected shape:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 4-01-01 | 01 | 1 | CSAFE-01..04 | — | N/A (documents only) | doc | `bash …/04-checks.sh V3` | ❌ W0 | ⬜ pending |
| 4-0x-0y | 0x | 1-2 | CSAFE-02 | — | no ladder step can lock the fund; host never an owner | doc | `bash …/04-checks.sh V8` | ❌ W0 | ⬜ pending |
| 4-0x-0y | 0x | 1-2 | all | — | nothing outside the lane changed | repo | `bash …/04-checks.sh V5` | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `04-checks.sh` — V1-V12 from `04-RESEARCH.md`, each selectable by name, with `selftest`
- [ ] `04-DECISION-RECORD.md` with the fixed row labels and `## Files written`
- [ ] `V4-NOTES.md`: merged NEST-01 / step 28 text (`approveHash`, `one atomic batch`), spike cards S4, S16-S20, hand-offs (V6)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | For each `ID (MM-DD)` in the record, compare the quote with `.planning/RULINGS-REGISTER.md` |
| The ladder's in-batch order is the one research derived (adds first, end threshold, removals in chain order with `prevOwner` = the first-added group) | CSAFE-02 | a text model, not a run; S4 proves it | Compare the L6.n rows with `04-RESEARCH.md` "Batch derivation" and keep the S4 card |
| Tags are no stronger than research gives them ([VERIFIED]/[CITED]/unverified, code reading) | CSAFE-01..04 | judgement | Compare each fact and spike card with `04-RESEARCH.md` |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 5s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
