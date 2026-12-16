---
phase: "6"
slug: "funding-rounds-with-real-money"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 6 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record, the existing owner question file ARCH-12 brought in step, hand-off notes), so every check is a repo-root shell check on those documents. Source: `06-RESEARCH.md` "Validation Architecture" (V1-V13 plus `selftest`, already run in the researcher's scratchpad against a generated record and a record built from the research's own sections; `selftest: caught 19 of 19`).

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep`, `awk`, `perl`, `python3 -I`, `git`) |
| **Config file** | none; Wave 0 writes `06-checks.sh` in this phase folder from the fenced block in `06-RESEARCH.md`, each check selectable by name (`bash 06-checks.sh V1`), plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/06-funding-rounds-with-real-money/06-checks.sh quick` (V1-V6, V8) |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/06-funding-rounds-with-real-money/06-checks.sh all` (V1-V13), then `selftest` |
| **Estimated runtime** | ~3 seconds |

Fixed strings the documents must use so the checks are deterministic (from `06-RESEARCH.md`): the record is `06-DECISION-RECORD.md` in this folder; ruling citations read `ID (MM-DD)` with the register's first date and his words paraphrased; sections are exactly `## Register quotes`, `## Decisions carried` (rows `| D-01 |` ... `| D-19 |`), `## Conflicts` (rows `| 1 |` ... `| 14 |`), `## Paper test` (rows `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, `| web3-off |`), `## Corrections to earlier research`, `## Files written`; member wording sits between `<!-- WORDING:begin member -->` and `<!-- WORDING:end -->` (at least four) and `<!-- WORDING:begin web3off -->` (at least one), technical text inside them between `<!-- HOW:begin -->` and `<!-- HOW:end -->`; worked QF examples are `<!-- QFEX ... -->` comments that V12 recomputes. ARCH-02, ARCH-12 and ARCH-13 each get their own status line: ARCH-02 "closed as a working assumption, A"; ARCH-12 "not yet answered" on every line that names it; ARCH-13 "decided, option A". Every code citation carries "unverified, code reading" on the same line, and none is rated HIGH (V13). The record amends CONTEXT's stale D-01, D-05, D-16 and D-17 wording; it never pastes it. Hand-off labels in `V4-NOTES.md`, `TODO-MAP.md` and `BUILD-GUIDANCE-1124.md`: `GIFT-ROW`, `ROUND-PAYOUT-CLASS` (already in BUILD-GUIDANCE §2, 11-24), `COIN-REGISTRY`, `V4-251-FEE`, `S8-CARD`, `QF-VECTORS`, `COUNSEL-LIST`. Question file: the existing `~/Code/localnodes/lead-handoff/questions/ARCH-12-matching-pool-legal-view.md` (filed by the lead 11-24) is brought in step with the record; no second question file is written. The scope check (V9) uses base `6c612375` (this branch after research) and ignores the untracked `.planning/workstreams/v4/.verification-ledger.json` and `.planning/workstreams/architecture/state.json`.

---

## Sampling Rate

- **After every task commit:** `quick` and V9.
- **After every plan wave:** full (V1-V13).
- **Before the phase is called planned-and-recorded:** full suite silent and `selftest` catching every planted case, plus a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` and that no tag is stronger than research gives it.
- **Max feedback latency:** 5 seconds.

---

## Per-Task Verification Map

Filled by the planner per task. Expected shape:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 6-01-01 | 01 | 1 | ROUND-01..03 | — | N/A (documents only) | doc | `bash …/06-checks.sh V3` | ❌ W0 | ⬜ pending |
| 6-0x-0y | 0x | 1-3 | ROUND-02 | — | ARCH-12 one legal question, not yet answered, no second file | doc | `bash …/06-checks.sh V7` | ✅ (file exists) | ⬜ pending |
| 6-0x-0y | 0x | 1-3 | all | — | nothing outside the lane changed | repo | `bash …/06-checks.sh V9` | ❌ W0 | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `06-checks.sh` — V1-V13 from `06-RESEARCH.md` (Validation Architecture), each selectable by name, with `selftest`
- [ ] `06-DECISION-RECORD.md` skeleton with the fixed headings and WORDING/HOW markers
- [ ] `V4-NOTES.md`, `TODO-MAP.md`, `BUILD-GUIDANCE-1124.md` carry the hand-off labels (V11)
- [ ] `ARCH-12-matching-pool-legal-view.md` in step with the record (V7)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | all | wording comparison | For each `ID (MM-DD)` in the record, compare with `.planning/RULINGS-REGISTER.md` |
| No member wording promises the pool "cannot" be spent otherwise (F20 as narrowed by W21; D-03) | ROUND-01 | judgement | Read every WORDING region against D-03 |
| Counsel's questions are named with no legal conclusion | ROUND-02 | judgement | Read the counsel section and ARCH-12 |
| Tags are no stronger than research gives them ([VERIFIED]/[CITED]/unverified) | ROUND-01..03 | judgement | Compare each fact and the S8 card with `06-RESEARCH.md` |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 5s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
