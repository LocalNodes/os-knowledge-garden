---
created: 2026-11-08
title: OpenAI direct (drupal/openai) as a later bring-your-own option
area: ai
resolves_phase: 23
files:
  - html/modules/custom/localnodes_platform/modules/
closed: 2026-11-11
closed_note: "Closed, not done: folded into model-choice-later; see TRIAGE-1111.md row 22."
---

## Idea (Tom, 2026-11-08)

Offer OpenAI directly as a bring-your-own AI provider, through the drupal/openai provider module, beside Gemini and OpenRouter.

## Not now

It waits until the 23-42 model menu ships (orchestrator, 2026-11-08). When it is picked up:
- Run the package check on the provider module before any composer change.
- Check the privacy terms: retention, and whether data is used for training.
- Run the citation gate under the Tom ruling of 2026-11-08 (no unsupported claims, no misattribution, at most 20% loose, hedged Door 4).
- Gate the models with pooled runs.
- Add the passing models to the menu's list file.
