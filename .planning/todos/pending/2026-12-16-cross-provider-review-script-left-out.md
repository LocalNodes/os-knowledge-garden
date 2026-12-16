---
created: 2026-12-16
title: The cross-provider review script and skill were left out after one fix round
area: tooling, review gate
source: agent-setup work 2026-12-16 (bundle in that session's scratchpad, agents-1216/review-script-1216.bundle)
---

A single script, `scripts/ops/cross-provider-review.sh`, with a test (69 checks passing) and a SKILL.md that calls it. It was meant to run Codex's built-in review read-only and fail closed. Codex's first read found three P1s. After one fix round, the confirm read rated all three as partly fixed and found a new HIGH: the script deletes any existing `snapshot/` folder inside `--out`. Under the publish bar the topic was cut, not read a third time.

Until it lands, run the review by hand with the command in `.planning/research/agent-setup-1216/REPORT.md`. Infinitary's Careful review, with a standing direction to wait for gpt-6.2-sol, is the other route. Before re-planning, check whether the Infinitary trial makes this script unnecessary.
