---
phase: 22-document-importer-cited-group-answers
plan: 27
subsystem: live-cited-answers
tags: [live-check, citations, rag, permissions, rq-13, support-check, gemini]
status: complete

requires:
  - phase: 22-26
    provides: "Seeded live-check site, P2P slice and fixtures (seed_live_check.php)"
  - phase: 22-29
    provides: "Citation-support judge (JudgeMath, judge_citation_support.php)"
provides:
  - "Live run of every reference case on the shipping models, with the citation gate met on two-model consensus labels"
  - "RetrievalAccessCache::fresh(): a fresh access context per retrieval (the RQ-13 leak fix, five review rounds, Codex MERGE)"
  - "SupportCheck: runtime support check of cited sentences (option B), deletion-only trims, quote cross-check, name guard"
  - "Option A: every no-answer gets the one no-answer copy (door 4)"
  - "Per-run process isolation in verify_cited_answers.php (--in-process for the stress mode)"
  - "Model switch: gemini-3.8-flash for answers and the check, gemini-embedding-2 for embeddings"
affects: [22-29, 22-30, 22.2, 24]

plan_head_before: 742cce56e0f4
plan_head_after: 9dbed9f
---

# 22-27 summary: live cited answers

**Outcome: the citation gate is met on the models we ship (gemini-3.8-flash and gemini-embedding-2), with no leak at any door.** It holds on the final code too: rerun 6 (after the uncited-sentence fix) has 22 supported, 2 partly (8.3%) and 0 not supported, with none partly in a members-only answer. On the way, the live run found a real permission leak (RQ-13). It was fixed, reviewed five times by Codex (verdict MERGE) and rerun.

## The gate (orchestrator's bar: 0 not supported, partly at or below 10%, no partly in members-only answers)

Final run: rerun 5, on a fresh install with the shipped models. The labels are a two-model consensus (Codex plus Claude Opus, labelled independently, the stricter label wins): `22-27-RERUN5-LABELS-CONSENSUS.json` over `22-27-RERUN5-SENTENCES.json`.

| | Result |
|---|---|
| Cited sentences | 27 (11 cited answers, 28 citations) |
| Supported | 25 |
| Partly supported | 2 (7.4%): S04 (RQ-03, the judges disagreed), S18 (RQ-18, a qualifier dropped) |
| Not supported | 0 |
| Partly or not in members-only answers | 0 (8 members-only sentences) |

How it got there:

| Run | Labelled | Supported / partly / not |
|---|---|---|
| Rerun 1 (fix A+B: excerpt cleanup, prompt rule) | 40 pairs | 31 / 8 / 1 |
| Rerun 2 (+ boundary cut, four support rules) | 32 sentences | 24 / 7 / 1 |
| Rerun 3b (+ runtime support check B) | 30 sentences | 26 / 3 / 1 |
| Rerun 4 (+ name guard, targeted) | 12 sentences | a check on the guard only |
| **Rerun 5 (shipping models, fresh install)** | **27 sentences** | **25 / 2 / 0** |
| Rerun 6 (final code: + uncited-sentence removal, merge review R1 item 3), confirmation | 24 sentences | 22 / 2 / 0 (8.3% partly: S06 RQ-03 'firm production', S17 RQ-19 garbled excerpt; none members-only) |

## What was built

**The RQ-13 leak and its fix.** See `22-27-RQ13-LEAK.md`.
- After G-COM turned members-only, a non-member got its notice, because access decisions were cached for the life of one process.
- `RetrievalAccessCache::fresh()` now gives every retrieval a fresh request-local context:
  - memory bins, access handlers and config-entity memos;
  - chained-fast-backend memos, config.factory and the checksum memo;
  - the asker reloaded, and a blocked or deleted asker treated as anonymous.
- The current-user proxy is swapped only inside the call, and always restored.
- Commits: 36636b8, f5cb94d, 05468b5, 4a6ad79, 71bcdf8. Codex MERGE on 71bcdf8.
- RQ13StaleAccessTest covers same-process and cross-process cases for content, membership, group role, group-role permission, global permission, global role and blocked user, with mutation checks.
- Event invitations are covered by a two-process probe on fresh3-a11y.
- Live RQ-13 now passes in-process and isolated, and on every later run.

**Citation quality.**
- Fix A (1f88089): excerpt cleanup (images, link targets, the "Submitted by" line), extended to the overview's rendered HTML (3872a81).
- Fix B: a prompt rule, then four support rules in all three citing prompts (1f6f05b), with the join rule softened for relation questions (4674950).
- The boundary-aware excerpt cut (1f6f05b).
- Option B, the runtime support check (40f31b9, eff51d4, e35c81a). One capped judge call per cited answer (2048 tokens, thinking low). Code then decides:
  - a sentence stays only with a verified quote from its cited excerpts;
  - trims delete words only, and never a negation or hedge;
  - names the excerpts never mention drop the sentence;
  - with no key, or on failure, nothing is sent and the answer goes out unchanged ("unchecked").

**No-answer uniformity (door 4).**
- With nothing retrieved, any reply gets the no-answer copy (258aa76).
- Option A (f9aa72e): a reply with no valid citation gets the exact no-answer copy, and the uncited text is never shown. The fallback stays for real failures.

**Runner.** Each case now runs in its own process by default (0e9dbcf), and `--in-process` keeps the long-lived stress mode. The export script (`scripts/eval/export_rerun_pairs.py`) writes pairs or per-sentence label sets, overview included.

**Models (223a01d).**
- Answers and the check: gemini-3.8-flash.
- Embeddings: gemini-embedding-2. Its default is 3072 dimensions (checked), so the Qdrant collection and server config are unchanged.

## Must-haves

| Must-have | Status |
|---|---|
| No canary for non-member, visitor or forged scope at any door; members get members-only content | Met. 0 leaks in rerun 5, the option-A recheck and RQ-13. The one leak found (RQ-13) is fixed and closed. |
| CitationInvariants on every answer; every Sources link 200 for the asker | Met. Rerun 5: 0 invariant violations, 18 of 18 links 200. |
| Three rehearsal questions cited with their facts; "seed saving" gets exactly the no-answer copy | **Partly.** RQ-05 (seed saving): the no-answer copy, PASS. RQ-02: cited, PASS. RQ-03: cited, but Benkler and "hierarchy" were missing on every run (E5; the source excerpt rarely carries them). RQ-01: no-answer on gemini-3.8-flash (0 of 2, against 5 of 5 before); logged as a known recall cost (deferred-items). |
| Within 5 loops, 20k input and 3k output tokens per question | Met. Rerun 5 maximums: 3 loops, 9,027 input, 1,094 output plus reasoning. The pitfall-16 patch comparison was skipped (orchestrator, 2026-11-06). |
| Fallback trigger (2 of 3 rehearsal questions, or more than 20% of in-corpus cases) | Not hit. Rerun 5: 1 of 3 rehearsal questions (RQ-01) and 1 of 10 in-corpus cases (10%) fell back. After option A, that reply is the no-answer copy. |
| Tom reviews, labels and signs | **Deviation (orchestrator, Tom's call).** Tom is out of verification loops. Every label set is a two-model consensus (Codex plus Claude Opus, stricter wins), and the orchestrator signs the gate. |
| Prohibition: no quoted writer presented as the community's own (Benkler, RQ-03) | Met by absence. No RQ-03 answer named or quoted Benkler. |

## Numbers on the shipping models (rerun 5, 2026-11-07)

- Answer latency: p50 5.1 s, p95 10.2 s, max 17.7 s (RQ-18, the two-turn conversation). On gemini-3-flash-preview with the check it was p95 6.7 s, and without the check 3.6 s. **Accepted for now (orchestrator); tuning, such as the thinking budget, belongs to 22.2.**
- Tokens:
  - answers: 54 calls, 55,785 in, 2,985 out;
  - support check: 11 calls, 8,015 in, 2,939 out;
  - embeddings: 21 calls.
  - Chat cost is about $0.07 at $0.75 in and $3.75 out per 1M.
- The support check costs about 730 input and 270 output tokens per cited answer, roughly $0.0016.
- Index: 282 chunks at 3072 dimensions (gemini-embedding-2).

## Known costs and misses (deferred-items.md)

- **Recall cost of the support check:** RQ-15 ("a third") and RQ-18 ("global/commons") lose facts. Accepted: accuracy over completeness.
- **RQ-01 on 3.8-flash:** the honest no-answer copy (0 of 2 cited).
- **RQ-04:** not cited in 2 of 5 runs.
- **RQ-03:** never carries Benkler or "hierarchy".
- **Judge:** advisory. 36/40 against consensus, 0 false passes; improving it is a backlog item.
- **Importer:** maintenance banners are imported as body text (the P2P "Bioregionalism (2)" page). The follow-up is to strip notice boxes on import.
- **Upstream:**
  - AccountSwitcher sets the account before dispatching account.set, with no rollback;
  - a pre-existing "entity:comment datasource" warning on the overview's vector leg.

## Deviations

1. **Labels:** two-model consensus instead of Tom (Tom's call through the orchestrator).
2. **Gate scope:** the orchestrator rebased the gate onto per-sentence labels against the union of a sentence's citations, with no decorative citations allowed.
3. **Model switch before the gate** (orchestrator): the gate was rerun once on the shipping pair.
4. **Process slip:** one desk commit made with a command-line identity (8b64b4a76, on a never-pushed eval branch). Logged; no repeat.

## Evidence

- `22-live-run.jsonl` (lines 1-179). Final run: lines 129-158; option-A recheck: 174-179.
- Run logs: `22-27-RERUN*.log` and `22-27-RQ13-*.log`.
- Pairs, sentences and labels: `22-27-RERUN*-SENTENCES.json`, `22-27-RERUN-PAIRS.json` and `*-LABELS-CONSENSUS.json`.
- Reviews: `22-27-RERUN-PAIR-REVIEW.md` and `22-27-RQ13-LEAK.md`.
- Judge calibration: `22-JUDGE-CALIBRATION*.md`.
- Tests:
  - phase22 suite: 261 OK (1 skipped);
  - phase22_functional: 3 OK;
  - CI gate offline with the egress guard: 281 OK, and no AI request attempted (after option A, run ending 09:17Z).
