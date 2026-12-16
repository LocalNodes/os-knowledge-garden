---
phase: 22-document-importer-cited-group-answers
plan: 29
subsystem: ai-evals-and-monitoring
tags: [judge, calibration, health-report, dblog, ci, egress-guard, e4, e11]
status: complete

requires:
  - phase: 22-27
    provides: "Live cited answers and the label sets the judge is calibrated on"
provides:
  - "scripts/judge_citation_support.php + src/Eval/JudgeMath.php: citation-support judge with a deterministic quote cross-check (results and calibration modes)"
  - "scripts/ai_health_report.php: AI-SPEC §7 metrics over our own log events, exit 1 on a breach; dblog a dependency"
  - "scripts/ci/phase22-evals.sh + scripts/ci/ai-egress-guard.sh; build-image.yml waits for the gate set; phase22-nightly.yml runs the full set"
  - "answer_summary token fields; the overview logs answer_summary too"
affects: [22-27, 22-30, 22.2]
---

# 22-29 summary: judge, health report, CI gate

**Outcome:** all three tasks are done.
- The judge works and is calibrated, and it is **advisory**: it hasn't met the trust bar. So the 22-27 gate was measured on two-model consensus labels instead, as the orchestrator ruled.
- The health report runs on real data.
- The CI gate runs offline and is guarded against any AI egress.

## Task 1: citation-support judge (E4)

- **What it does:** one call per cited sentence (judge model `models/gemini-3.6-flash`, deliberately not the answering model) returns structured JSON. JudgeMath then checks every quote against the excerpt the model saw (verbatim, with whitespace, markup and curly quotes folded) and downgrades support the excerpt doesn't hold. It has a results mode (recall, precision, uncited count) and a calibration mode.
- **Bugs found in the first live calibration** (3 of 23):
  - a bare "1" label (fixed in 1cc99c0);
  - markdown links in quotes (fixed in 6a7bd2b).
- **Calibration:**
  - On the v2 labels: 12 of 23, 0 false passes, 4 passes on partly-labelled pairs (`22-JUDGE-CALIBRATION.md`).
  - Against the consensus labels of 40 rerun pairs: 36 of 40, 0 false passes, 3 partial passes, exactly the pairs where the two labelling models disagreed (`22-JUDGE-CALIBRATION-RERUN.md`).
- **Verdict: advisory.** The bar is 0 false passes, 0 partial passes and at least 90% agreement. Kappa can't be computed: there are too few "not supported" labels.
- **Where it went:**
  - Its zero-false-pass property and quote cross-check now power the runtime support check in 22-27 (option B), with a code-side name guard on top.
  - Improving the judge (a tighter rubric or a stronger model) is a backlog item.

## Task 2: health report and dblog

- `ai_health_report.php` reads answer_summary, permission_abort, guard_fallback and import_summary for a window, and prints each metric against its AI-SPEC §7 threshold (00353d4).
- answer_summary carries token fields, and the overview logs it too (731d7f4). The support-check fields (support_check, sc_*) were added in 22-27.
- dblog is a dependency, and it's enabled on the fresh install.
- Live run on fresh3-desk after rerun 5 (`22-29-HEALTH-LIVE.txt`): no breach.
  - 41 answers, p50/p95 4.6 s / 9.0 s.
  - Fallback rate 19.5%, all no_valid_citations. That's from before option A; those replies are now the no-answer copy.
  - About $2.85 per node per month at this load, at $0.75 / $3.75 per 1M.
- Prices now follow gemini-3.8-flash (223a01d).

## Task 3: CI

- `phase22-evals.sh`, run per module directory with an absolute config path:
  - the gate set (all Phase 22 Unit tests plus the smallest Kernel set that proves the release blockers) gates the image build (3bde242);
  - the full set runs nightly and doesn't block.
- `ai-egress-guard.sh` points provider hosts at a black hole and fails the job on any AI request (proof: `22-29-GUARD-PROOF.txt`).
- Run locally, offline (`--network none`, guard armed), after the support check went in:
  - gate: 278 tests OK, no AI request attempted;
  - full set: 520 OK, no AI request attempted.
- The support check makes no outbound call without a key (eff51d4), which is why those runs are clean.
- The GitHub run time stays unmeasured until the orchestrator pushes. It's about 150 s locally.

## Deviations

1. **No human labels (Tom's call):** the calibration labels are two-model consensus (Codex plus Claude Opus, stricter wins). v1 was superseded, because it showed labellers text the model never saw (`22-29-PROGRESS.md`).
2. **Advisory judge:** the 22-27 gate does not depend on it (orchestrator).
3. **CI change:** the push and the first GitHub run are the orchestrator's, at merge.

## Evidence

- `22-29-PROGRESS.md`, `22-29-EVIDENCE.txt`, `22-29-GUARD-PROOF.txt`, `22-29-HEALTH-LIVE.txt`
- `22-JUDGE-CALIBRATION.md`, `22-JUDGE-CALIBRATION-run1-labelbug.md`, `22-JUDGE-CALIBRATION-RERUN.md`
- The label sets: `22-29-LABEL-SET-v2.json`, `22-29-LABELS-CONSENSUS-v2.json`
