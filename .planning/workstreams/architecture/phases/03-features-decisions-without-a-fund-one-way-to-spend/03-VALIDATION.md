---
phase: "3"
slug: "features-decisions-without-a-fund-one-way-to-spend"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 3 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record, a mockup brief, a question file, hand-off notes), so every check is a repo-root shell check on those documents. Source: `03-RESEARCH.md` "Validation Architecture" (V1-V10).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `perl`, `test`, `git`, `find`) |
| **Config file** | none; Wave 0 writes `03-checks.sh` in this phase folder holding V1-V10 from `03-RESEARCH.md`, each check selectable by name (`bash 03-checks.sh V1`) |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/03-features-decisions-without-a-fund-one-way-to-spend/03-checks.sh quick` (V1-V4) |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/03-features-decisions-without-a-fund-one-way-to-spend/03-checks.sh all` (V1-V10) |
| **Estimated runtime** | ~2 seconds |

Fixed strings the documents must use so the checks are deterministic (from `03-RESEARCH.md`): the record file is `03-DECISION-RECORD.md` in this folder; ruling citations read `ID (MM-DD)`; paper-test rows begin `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, and web3-off rows `| <same name>, web3-off |`; requirement ids ```FEAT-01` to `FEAT-06`; owner questions not yet answered are written "not yet answered", never "open", on any line that names a ruled id. The scope check (V5) uses base `f6630a11` (branch head after the fast-forward to main at lane start) and ignores the untracked `.planning/workstreams/v4/.verification-ledger.json` and `.planning/workstreams/architecture/state.json`.

---

## Sampling Rate

- **After every task commit:** quick (V1-V4) once the record exists; V5 always.
- **After every plan wave:** full (V1-V10).
- **Before the phase is called planned-and-recorded:** full suite green, plus a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (G11 is a lead decision, not his).
- **Max feedback latency:** 5 seconds.

---

## Per-Task Verification Map

Filled by the planner per task. Expected shape:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 3-01-01 | 01 | 1 | FEAT-01..06 | — | N/A (documents only) | doc | `bash …/03-checks.sh V3` | ❌ W0 | ⬜ pending |
| 3-0x-0y | 0x | 1-2 | all | — | nothing outside the lane changed | repo | `bash …/03-checks.sh V5` | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `03-checks.sh` — V1-V10 from `03-RESEARCH.md` (Validation Architecture), each selectable by name
- [ ] `03-DECISION-RECORD.md` with the feature-matrix rows (six groups plus web3-off), the enforcement table, the stream list (`ActivityExploreVisibilityAccess`, `ActivityNotificationVisibilityAccess`, `ActivityRow`, `stream_profile`), spike cards S13, S14, S15, and a final `## Files written`
- [ ] `TODO-MAP.md` LAUNCH-GATE row; S13 in `V4-NOTES.md` and `BUILD-GUIDANCE-1124.md` (V6)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | For each `ID (MM-DD)` in the record, compare the quote with the row in `.planning/RULINGS-REGISTER.md` |
| Spike tags are no stronger than research gives them ([VERIFIED]/[CITED]/unverified) | FEAT-01..06 | judgement | Compare each spike card and fact with `03-RESEARCH.md` |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 5s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
