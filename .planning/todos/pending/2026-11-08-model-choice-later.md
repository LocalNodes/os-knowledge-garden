---
created: 2026-11-08
title: Model choice later, with self-hosting (model menu, speed metric, new candidates, OpenAI direct, local models)
area: ai
resolves_phase: the self-hosting and local-models placeholder phase (orchestrator, 2026-11-08; the phase number is set in the ROADMAP)
files:
  - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-MODEL-GATE.md
  - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-RULINGS-1108.md
---

## Why parked (Tom, 2026-11-08)

Gemini is the default and it works. Model choice will be revisited with self-hosting and local models, so this shouldn't become a rabbit hole in Phase 23. OpenRouter was set from the zero-spend re-score under the Tom citation rule of 2026-11-08, with no further model runs.

## Parked items

- **The model menu at sign-up (was plan 23-42, now deferred).** An organizer with their own key picks a main model and a backup from the gate-passing list for their provider. That list is a single source file the gate writes. The provisioning workflow passes both choices. Tests cover:
  - a model off the list is refused server-side;
  - the backup must differ from the main model.
- **Speed metric in the gate.** Record the time to the full answer, plus time to first token where the stream gives it, with p50 and p90 per model. Selection rule: the fastest passing model with p50 under about 8 s is the primary, with the cheaper one breaking a tie.
- **New candidates to gate:** `openai/gpt-6-luna`, `deepseek/deepseek-v4.1-flash-1017` and `z-ai/glm-5.3-flash`. Run 3 pooled runs each under the new rule, with ZDR pins, a low-effort qualifying check and speed recorded.
- **OpenAI direct** (drupal/openai): see todo `2026-11-08-openai-direct-provider-option.md`.
- **Local models on the RTX 3090 (desktop-dev)**, for self-hosted communities.

## Evidence so far

- `23-MODEL-GATE.md`: the first wider gate, the narrowed pins, the low-effort check, the pooled re-gate, and the re-score under the Tom rule.
- The jsonl and labels files in the phase folder.
- What we learned: one 25-question run is noise-level, so judge on pooled runs. The OpenRouter router spreads calls across every host in a pin, so narrow pins to control cost.

- **The note under every backup answer** (Tom's model ruling, item 4): "Answered by our backup assistant because the main one was busy." It is parked here because the OpenRouter choice is hidden: no model passed the re-score, so no OpenRouter site has a usable backup, and Gemini sites have no backup until 22.2-09 reports.
- **Re-score result (2026-11-08, Tom rule):** no model passes. mistral-small fails on 3 misattributions; without them its 18.5% partly share would pass. glm-5.3 fails only on Door 4 RQ-05, with 2 answers presented as answers. qwen3.8-27b fails on misattributions and Door 4. deepseek-v4-flash fails the floor. See 23-MODEL-GATE.md, "Re-score under the Tom ruling".

- **Gemini backup model (22.2 end-of-phase eval, 2026-11-09; parked here by orchestrator ruling):**
  - **Provisional backup: `models/gemini-3.7-flash`.** 3 pooled runs on the final 22.2 code. Provisional single-labeller numbers: 0 zero-tolerance hits, 0 leaks, 0 misattributions, partly 4 of 71 (5.6%). Cited answers 29 pooled, against a floor of 30 (run 3 had 8 against 10). Tokens about equal to 3.8-flash (217,239 in / 16,459 out).
  - **Ruled out: `models/gemini-3.5-flash-lite`.** It hit the loop guard about 5 times a run, used about 1.5 times the calls and about 6 times the reasoning tokens, had a partly share of 20.6% with one partly sentence in a members-only answer, and ran out of quota after about 200 calls in a day.
  - No official labels exist for these two files, by orchestrator ruling. The files are in `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/`: `22.2-EOP-37flash-*`, `22.2-EOP-35lite-*`, and `22.2-EOP-POOLED-MANIFEST-PROVISIONAL.json`. WINDOWS 52 closes as "deferred to Phase 37".

## Folded in on 2026-11-11 (todo triage)

- `gemini-35-flash-lite-citation-gate` (closed): 3.5-flash-lite was rejected; if it is reconsidered, it must pass the citation gate before any paying site uses it.
- `openai-direct-provider-option` (closed): a direct OpenAI provider is one of the options to weigh here, not a separate job.
