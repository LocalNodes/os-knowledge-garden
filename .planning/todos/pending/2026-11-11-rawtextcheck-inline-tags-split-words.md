---
created: 2026-11-11
title: RawTextCheck - an inline tag inside a word hides an echoed tool output from E2
area: eval-tooling
gate: none (orchestrator, Q-1111-L, 2026-11-11)
---

Codex round 3 on 22.2-18 found this; it was accepted as LOW. `RawTextCheck::normalise()` (`html/modules/custom/social_ai_indexing/src/Eval/RawTextCheck.php`) replaces every HTML tag with a space. So `No re<strong>sults</strong> were found in content this person is allowed to see.` normalises to `... re sults ...`, and E2 misses the echo of the tool output `No results were found ...`.

Pick this up the next time `RawTextCheck` is touched:
- Add a RED case to `testMarkupDoesNotHideAToolOutput`.
- Drop inline tags (`strong`, `em`, `b`, `i`, `u`, `span`, `a`, `code`, `mark`, `sub`, `sup`) with no space, and keep a space for block tags (`p`, `br`, `li`, `div`, headings).
- Add a mutation for the new line to the sweep (`/home/dev/executor-runs/22.2/22.2-18-fix2-mutate.sh`).

Eval tooling only. The live guard is CitationGuardAgentRunner's identity check (22.2-17), which this case does not touch.
