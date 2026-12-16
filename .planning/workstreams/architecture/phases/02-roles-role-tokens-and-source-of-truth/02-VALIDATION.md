---
phase: "2"
slug: "roles-role-tokens-and-source-of-truth"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 2 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record, a mockup brief, a question file, hand-off notes), so every check is a repo-root shell check on those documents. Source: `02-RESEARCH.md` "Validation Architecture" (V1-V8).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `perl`, `test`, `git`, `find`) |
| **Config file** | none; Wave 0 writes `02-checks.sh` in this phase folder holding V1-V8 from `02-RESEARCH.md`, each check selectable by name (`bash 02-checks.sh V1`) |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/02-roles-role-tokens-and-source-of-truth/02-checks.sh quick` (V1-V4) |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/02-roles-role-tokens-and-source-of-truth/02-checks.sh all` (V1-V8) |
| **Estimated runtime** | ~2 seconds |

Fixed strings the documents must use so the checks are deterministic (from `02-RESEARCH.md`): the record file is `02-DECISION-RECORD.md` in this folder; ruling citations read `ID (MM-DD)`; paper-test rows begin `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, and web3-off rows `| <same name>, web3-off |`; requirement ids ``ROLE-01` to `ROLE-04`; owner questions not yet answered are written "not yet answered", never "open", on any line that names a ruled id. The scope check (V5) uses base `f6630a11` (branch head after the fast-forward to main at lane start) and ignores the untracked `.planning/workstreams/v4/.verification-ledger.json` and `.planning/workstreams/architecture/state.json`.

---

## Sampling Rate

- **After every task commit:** quick (V1-V4) once the record exists; V5 always.
- **After every plan wave:** full (V1-V8).
- **Before the phase is called planned-and-recorded:** full suite green, plus a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (G11 is a lead decision, not his).
- **Max feedback latency:** 5 seconds.

---

## Per-Task Verification Map

Filled by the planner per task. Expected shape:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 2-01-01 | 01 | 1 | ROLE-01..04 | — | N/A (documents only) | doc | `bash …/02-checks.sh V3` | ❌ W0 | ⬜ pending |
| 2-0x-0y | 0x | 1-2 | all | — | nothing outside the lane changed | repo | `bash …/02-checks.sh V5` | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `02-checks.sh` — V1-V8 from `02-RESEARCH.md` (Validation Architecture), each selectable by name; V5c reads the record's final `## Files written` list
- [ ] `02-DECISION-RECORD.md` with the fixed row labels, the lifecycle rows (joining, leaving, removal, lost wallet, drift) each naming who pays, spike cards S6, S9, S11, S12, and a final `## Files written`
- [ ] `V4-NOTES.md` and `TODO-MAP.md` carry the phase 2 items (V6)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | For each `ID (MM-DD)` in the record, compare the quote with the row in `.planning/RULINGS-REGISTER.md` |
| Spike tags are no stronger than research gives them ([VERIFIED]/[CITED]/unverified) | ROLE-01..03 | judgement | Compare each spike card and fact with `02-RESEARCH.md` |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 5s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
