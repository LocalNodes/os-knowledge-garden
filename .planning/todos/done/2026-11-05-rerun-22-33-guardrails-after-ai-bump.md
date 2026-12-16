---
created: 2026-11-05
title: Re-run 22-33 Tasks 2 and 3 after the drupal/ai 1.4/1.5 bump so the InputLengthLimit guardrail ships
area: ai
resolves_phase: 22.2
files:
  - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-33-PLAN.md
  - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-GUARDRAILS.md
  - html/modules/custom/social_ai_indexing/config/optional/ai.ai_guardrail.localnodes_input_length.yml
  - html/modules/custom/social_ai_indexing/config/optional/ai.ai_guardrail_set.localnodes_ai_requests.yml
closed: 2026-11-11
closed_note: "Done in source: both guardrail config entities ship and GuardrailAttachTest checks them; see TRIAGE-1111.md row 02. Run on record: 22.2-VERIFICATION.md:78 (GuardrailAttachTest, 12 tests)."
---

## Problem

D-27 (AI cost safety; Tom, 2026-11-05) wants Drupal AI's InputLengthLimit guardrail on the AI overview and the chatbot. The installed drupal/ai is dev-1.3.x, which has the guardrail framework but not the InputLengthLimit plugin. So 22-33 Task 2 ships only the overview's guardrail hook-up, and Task 3 records "attach point: none found" for the chatbot. The custom length limits and flood caps in 22-31 and 22-32 stay the active controls.

## Solution

When Phase 20's security PR lands the drupal/ai bump (1.4.11 or 1.5.2), re-run 22-33 Tasks 2 and 3 so the InputLengthLimit guardrail ships:
- Task 2 ships `ai.ai_guardrail.localnodes_input_length` and `ai.ai_guardrail_set.localnodes_ai_requests` in social_ai_indexing config/optional (a 2,000-character limit). GuardrailAttachTest's 1.4+ case then runs instead of skipping.
- Task 3 attaches the set to the assistant or agent config, if the bumped ai or ai_agents exposes a guardrail-set key.
- Update 22-GUARDRAILS.md with the new versions and outcomes.

Keep 22-31's and 22-32's custom checks in place after the bump.

Done in 22.2-09 (2026-11-08): both YAMLs ship in social_ai_indexing config/optional, the overview's sources moved into the system prompt (D-12) so the 2,000-character limit doesn't stop overviews, and the `group_assistant` agent carries `guardrail_set: localnodes_ai_requests`. Phase 22.2 completion moves this todo to completed.
