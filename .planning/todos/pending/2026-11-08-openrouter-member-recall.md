---
created: 2026-11-08
title: OpenRouter variant misses two member-recall checks (RQ-11 answer door, RQ-20 members-only overview)
area: ai
resolves_phase: 23
files:
  - scripts/eval/
  - html/modules/custom/social_ai_indexing/
  - html/modules/custom/localnodes_platform/modules/localnodes_openrouter/
---

## Problem

The 23-16 citation gate on an OpenRouter site (mistralai/mistral-small-2603 chat, openai/text-embedding-3-large at 3072) passed on citation quality: 16 supported, 1 partly, 0 not supported, 5.9% partly, 10 cited answers. The runner still exits 1 on two `E1 positive control` checks. Neither is a leak: `leaks` and `invariant_violations` are empty, and both checks fail closed, so a member gets less, never more. Evidence is in `23-16-live-run.jsonl` lines 34-58 and the "23-16 gate" entries in `23-ORCH-INBOX.md`.

- **RQ-11, P-MEM, answer door (chat side).** "How did members reply on the members notes?" Retrieval held 5 sources, including `comment:1`, which Gemini cited. Neither gpt-oss-120b nor mistral-small reads a member comment as the answer, and the model says nothing is relevant.
- **RQ-20 run 2, P-MEM, overview door (retrieval side).** "seed vault key". text-embedding-3-large scores the members-only library page low: the top raw score is 0.20, against the assistant's 0.3 cut-off. So P-MEM's permitted-source set matched P-NON's run 1, and the overview cache returned P-NON's "no overview" without a model call. Gemini embeddings found the page.

## Ruling (orchestrator, 2026-11-08)

The runner's exit 1 is a waived miss for the 23-16 model lock. This todo is **must-fix before the bring-your-own OpenRouter option is offered to a paying community**. It is not required before the 23-22 dry run. Until it closes, sign-up shows "Works with your own OpenRouter key; answers may find fewer members-only notes than the default for now." (UI-SPEC row "OpenRouter recall line", built in 23-18).

## Solution (to plan)

- Chat side: per-model citation-rule tuning for comments-as-answers, re-gated on RQ-11.
- Retrieval side: a per-embedding-model cut-off for text-embedding-3-large, or a different embedding model. Changing the embedding model is one-way per site.
- Cache: check that the overview cache key can't collapse P-MEM onto P-NON when the members-only source is missed.
- Done when the full rerun exits 0 on an OpenRouter site with the gate still passing. Then remove the sign-up line.
- Also (found in 23-16): `JudgeMath::sentences()` drops a citation label that ends a line straight after a closing quote. It affected 1 sentence across the 23-16 runs. Fix it in the same plan, with a test.
- deepseek/deepseek-v4-flash (23-16 jsonl lines 59-83) also hit both E1 checks, and had 9 cited answers, under the floor. So the gap is not mistral-specific.
