---
phase: "7"
slug: "directory-and-organisation-record"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 7 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record and hand-off notes; no question file), so every check is a repo-root shell check on those documents. Source: `07-RESEARCH.md` "Validation Architecture" (V1-V13 plus `selftest`, run in the researcher's scratchpad; `selftest: caught 32 of 32`).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `awk`, `perl`, `python3 -I`, `git`) |
| **Config file** | none; Wave 0 writes `07-checks.sh` in this phase folder from the fenced block in `07-RESEARCH.md`, each check selectable by name, plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/07-directory-and-organisation-record/07-checks.sh quick` |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/07-directory-and-organisation-record/07-checks.sh all`, then `selftest` |
| **Estimated runtime** | ~3 seconds |

Fixed strings (from `07-RESEARCH.md` Validation Architecture): the record is `07-DECISION-RECORD.md`; sections `## Register quotes`, `## Decisions carried` (rows `| D-01 |` ... `| D-18 |`), `## Conflicts` (rows `| 1 |` ... `| 12 |`), `## Paper test` (six group rows plus `| web3-off |`, each with "listed" or "draft" or "nothing", "claim" and "link"), `## Corrections to earlier research` (naming PITFALLS, FEATURES, ARCHITECTURE and "directory skeleton"), `## Places a non-public group's name must not appear`, a legal section with `LQ-1` ... `LQ-9` and the sentence "no legal conclusion", last `## Files written`. Markers: WORDING member (at least four) and web3off, HOW, LABELS, CREDIT (every "By " line says "as printed"), CLAIM (says "their team"). G13 is written only "his choice, working assumption C". Hand-off labels (V11): `DIR-V4-DAO`, `DIR-TODO-MAP`, `DIR-MA-LINE`, `DIR-03-NOTE`, `DIR-G6-PHASE8`, in the record and in a lane note. Every code citation says "unverified, code reading" on its line. The record amends CONTEXT's D-06, D-09, D-11, D-12 and conflict 11 per research; it never pastes them verbatim. No question file is written (the legal read is attached to the garden-first line in `questions/INDEX.md`). V9 base: the branch head after this file is committed (the plans set `BASE`).

---

## Sampling Rate

- **After every task commit:** `quick` and V9. **After every plan wave:** `all`.
- **Before the phase is called planned-and-recorded:** `all` silent, `selftest` catching every planted case, plus a read-through of each ruling quote against `.planning/RULINGS-REGISTER.md`.

---

## Wave 0 Requirements

- [ ] `07-checks.sh` with V1-V13 and `selftest`
- [ ] `07-DECISION-RECORD.md` skeleton with the fixed headings and markers
- [ ] `V4-NOTES.md`, `TODO-MAP.md`, `MILESTONE-ASSUMPTIONS.md` and the 03-CONTEXT note carry the labels (V11)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | compare each `ID (MM-DD)` with the register row |
| No entry state is called ruled; the states read "his, working assumption" | DIR-02 | judgement | read the states section |
| Counsel's legal questions carry no legal conclusion | DIR-02 | judgement | read LQ-1..LQ-9 |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
