P2 assistant: when the assistant's answer call fails, a member must see the fallback text, never raw tool text or their own question back.
---
created: 2026-11-28
title: A failed assistant answer shows the fallback text, never raw tool text or the question
area: the group assistant's answer path (social_ai_indexing) and its patches
source: the two plans left open when the Open Social 13.1 upgrade phase was closed for the new roadmap (22.2-17 and 22.2-18 in the old roadmap)
severity: not rated here (the old plans carry the detail)
gate: before the pilot group asks the assistant for a recorded outcome
---

The upgrade to Open Social 13.1 is built and the site runs it. Two plans of that phase were never built and are kept here so they are not lost with the old roadmap:

1. A failed answer call gets the fallback copy. The guard passes on only the rewritten message, so raw tool output or the member's question can never be shown as the answer.
2. The model's role mapping is done on copies (a further patch), the evaluation compares answers with the tool outputs, and one live question plus the full regression run prove the fix.

The plan files are in `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/` (22.2-17-PLAN.md and 22.2-18-PLAN.md). The new roadmap's "Find the record" part uses the assistant for cited outcomes, so this is worth doing before the pilot.
