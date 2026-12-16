---
phase: "9"
slug: "end-state-paper-test-and-hand-off"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-24"
---

# Phase 9 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. This phase delivers documents (a decision record, four lane hand-off files, insert-only notes; no question file), so every check is a repo-root shell check on those documents. Source: `09-RESEARCH.md` "Validation Architecture" (V1-V12 plus `selftest`; the plans extend it to V1-V13 and 47 planted cases). **Nothing was run during research or planning** (machine over its load limit; no test runs of any kind): the script is a design, and the first execution task runs it and fixes it.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | shell (`grep -E`, `awk`, `perl`, `git`) |
| **Config file** | none; Wave 0 writes `09-checks.sh` in this phase folder from the fenced block in `09-RESEARCH.md`, each check selectable by name, plus `selftest` printing `selftest: caught N of N` |
| **Quick run command** | `bash .planning/workstreams/architecture/phases/09-end-state-paper-test-and-hand-off/09-checks.sh quick` |
| **Full suite command** | `bash .planning/workstreams/architecture/phases/09-end-state-paper-test-and-hand-off/09-checks.sh all`, then `selftest` |
| **Estimated runtime** | ~5 seconds (not measured) |

Fixed names: see `09-RESEARCH.md` "Fixed names the plans must use", with the lead's overrides of 2026-11-24 (after the laptop lead's answers): ARCH-03's status phrase is "answered by F7, F2 and F1" (the community's fee wallet by default; the organiser's own wallet as an advanced choice; members never made to pay; sentence A), and ARCH-06's is "closed as a working assumption" (the lead's reading of the owner's 11-24 words, register F21), never "ruled". BASE: the executor records `git rev-parse HEAD` just before phase 9's first commit and writes it into the script (V9), because phases 1-8 execute between planning and phase 9. CAP: the record's own `Date:` header; the script never reads the system clock; quoted outside dates (at least `2026-12-09`) are exempt.

---

## Sampling Rate

- **After every task commit:** `quick` and V9. **After every plan wave:** `all`.
- **Before the phase is called planned-and-recorded:** `all` silent, `selftest` catching every planted case, the eight `NN-checks.sh all` re-run after the stale-text notes are inserted and stamped in `09-RECORD-CHECK.md`, plus the manual list below.

---

## Wave 0 Requirements

- [ ] `09-checks.sh` with V1-V13 and `selftest` (47 planted cases, per 09-01), run and fixed (first real run)
- [ ] `09-DECISION-RECORD.md` skeleton with the fixed headings and fill markers
- [ ] BASE recorded in the script before phase 9's first commit

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Each quoted ruling matches the register word for word | criterion 4 | wording comparison | compare each `ID (MM-DD)` with the register row by id |
| Each grid cell's ids hold against the executed record | TEST-01 | judgement (D-02) | re-read each cell against the phase record |
| No gap hidden as a decision (a research seed cited as a decision) | TEST-01 | cannot be grepped | read cells backed by FEATURES or deferred items |
| Hand-off order respects the research's flagged dependencies | TEST-02 | judgement | read build order against `09-RESEARCH.md` 7.3 |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
