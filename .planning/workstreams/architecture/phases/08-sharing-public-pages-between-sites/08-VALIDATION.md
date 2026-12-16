---
phase: "8"
slug: "sharing-public-pages-between-sites"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 8 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record and hand-off notes; no question file), so every check is a repo-root shell check on those documents. Source: `08-RESEARCH.md` "Validation Architecture" (V1-V13 plus `selftest`, run in the researcher's scratchpad; `selftest: caught 46 of 46`).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `awk`, `perl`, `python3 -I`, `git`) |
| **Config file** | none; Wave 0 writes `08-checks.sh` in this phase folder from the fenced block in `08-RESEARCH.md`, each check selectable by name, plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/08-sharing-public-pages-between-sites/08-checks.sh quick` |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/08-sharing-public-pages-between-sites/08-checks.sh all`, then `selftest` |
| **Estimated runtime** | ~3 seconds |

Fixed strings: see `08-RESEARCH.md` "Validation Architecture" (sections `## Register quotes`, `## Decisions carried` rows `| D-01 |`..`| D-16 |`, `## Conflicts` rows `| 1 |`..`| 8 |`, `## Corrections to earlier research`, `## Paper test` with eight rows including `| members-only or secret group |` and `| web3-off |`, `## What a source-site field on the citation touches`, `## The list row` with the ROW region and no "author" inside it, `## Pull and deletion sequence`, `## Embedding cost`, `## Route B` returning as a "new (c)", the legal section LQ-10..LQ-17 with "no legal conclusion", `## Files written`). ARCH-04 is written "closed as a working assumption, A"; AT Protocol never under the spitballing quote; the never-shared list names decisions, profiles, author names, attendee lists, vectors. The record amends CONTEXT D-01 and D-02 per their 11-24 notes. No question file is written. V9 base: set by the plans to the head after research is committed.

---

## Sampling Rate

- **After every task commit:** `quick` and V9. **After every plan wave:** `all`.
- **Before the phase is called planned-and-recorded:** `all` silent, `selftest` catching every planted case, plus a read-through of each ruling quote against `.planning/RULINGS-REGISTER.md`.

---

## Wave 0 Requirements

- [ ] `08-checks.sh` with V1-V13 and `selftest`
- [ ] `08-DECISION-RECORD.md` skeleton with the fixed headings and markers
- [ ] `V4-NOTES.md` and `TODO-MAP.md` carry the hand-off labels (D-16)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | compare each `ID (MM-DD)` with the register row |
| His riffs are listed, none turned into a rule; ARCH-04 never "ruled" | FED-A3 | judgement | read the riffs section |
| Licence questions LQ-10..LQ-17 carry no legal conclusion | FED-A2 | judgement | read the legal section |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
