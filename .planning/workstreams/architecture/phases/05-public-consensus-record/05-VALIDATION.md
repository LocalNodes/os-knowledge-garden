---
phase: "5"
slug: "public-consensus-record"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 5 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record, two owner question files, hand-off notes), so every check is a repo-root shell check on those documents. Source: `05-RESEARCH.md` "Validation Architecture" (V1-V11, already run in the researcher's scratchpad against a good record, a trial record and about 30 planted bad cases).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `awk`, `perl`, `git`) |
| **Config file** | none; Wave 0 writes `05-checks.sh` in this phase folder holding V1-V11 from `05-RESEARCH.md`, each check selectable by name (`bash 05-checks.sh V1`), plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/05-public-consensus-record/05-checks.sh quick` (V1-V6) |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/05-public-consensus-record/05-checks.sh all` (V1-V11), then `selftest` |
| **Estimated runtime** | ~2 seconds |

Fixed strings the documents must use so the checks are deterministic (from `05-RESEARCH.md`): the record file is `05-DECISION-RECORD.md` in this folder; ruling citations read `ID (MM-DD)` with the first date of the register's date cell, and each ruling's first 50 characters appear verbatim; sections are exactly `## Paper test`, `## Reconciliation`, `## Files written`; paper-test rows begin `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, web3-off rows `| <same name>, web3-off |`, plus `| private group |`; reconciliation rows `| D-05 |`, `| D-07 |`, `| D-13 |`; member-facing wording sits between `<!-- WORDING:begin member -->` and `<!-- WORDING:end -->` (at least three) and `<!-- WORDING:begin web3off -->` (at least one), technical text inside them between `<!-- HOW:begin -->` and `<!-- HOW:end -->`; owner questions not yet answered are written "not yet answered", never "open". Hand-off labels in `V4-NOTES.md` and `BUILD-GUIDANCE-1124.md`: `SITE-ID-PER-ROW`, `EXPORT-MOVE-SALT`, `DOWNLOAD-PAGE`, `S1-CARD`, `S5-CARD`. Question files: `~/Code/localnodes/lead-handoff/questions/ARCH-10-*.md` and `ARCH-11-*.md` with the headings `## The plain fact`, `## What you already said`, `## Options`, `## Recommendation` and at least one `(register <row>)`. The scope check (V9) uses base `da95853d` (hub main, to which this branch was fast-forwarded on 11-24 night) and ignores the untracked `.planning/workstreams/v4/.verification-ledger.json` and `.planning/workstreams/architecture/state.json`.

---

## Sampling Rate

- **After every task commit:** V1-V6 and V9 once the record exists; V9 always.
- **After every plan wave:** full (V1-V11).
- **Before the phase is called planned-and-recorded:** full suite silent and `selftest` catching every planted case, plus a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (D19's row is his question plus "Lead's decision on that": never "he ruled").
- **Max feedback latency:** 5 seconds.

---

## Per-Task Verification Map

Filled by the planner per task. Expected shape:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 5-01-01 | 01 | 1 | REC-01..04 | — | N/A (documents only) | doc | `bash …/05-checks.sh V3` | ❌ W0 | ⬜ pending |
| 5-0x-0y | 0x | 1-2 | ARCH-10, ARCH-11 | — | question files exist with the four headings | doc | `bash …/05-checks.sh V7` | ❌ W0 | ⬜ pending |
| 5-0x-0y | 0x | 1-2 | all | — | nothing outside the lane changed | repo | `bash …/05-checks.sh V9` | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `05-checks.sh` — V1-V11 from `05-RESEARCH.md` (Validation Architecture), each selectable by name, with `selftest`
- [ ] `05-DECISION-RECORD.md` skeleton with the fixed headings and WORDING/HOW markers
- [ ] `V4-NOTES.md` and `BUILD-GUIDANCE-1124.md` carry the hand-off labels (V11)
- [ ] `ARCH-10-*.md` and `ARCH-11-*.md` in `~/Code/localnodes/lead-handoff/questions/` (V7)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word beyond its first 50 characters | all | wording comparison | For each `ID (MM-DD)` in the record, compare the quote with the row in `.planning/RULINGS-REGISTER.md` |
| The proves / does-not-prove paragraph promises nothing the anchor cannot give (F20) | REC-02 | judgement | Read the paragraph against `05-RESEARCH.md` "Anchor facts" and CONTEXT D-09 |
| Tags are no stronger than research gives them ([VERIFIED]/[CITED]/unverified) | REC-01..04 | judgement | Compare each fact and spike card with `05-RESEARCH.md` |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 5s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
