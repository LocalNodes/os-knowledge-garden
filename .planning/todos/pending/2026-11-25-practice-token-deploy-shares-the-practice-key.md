---
created: 2026-11-25
title: The practice token's deploy job and the demo fund run use the same practice key under different run groups
area: .github/workflows/practice-token.yml (deploy job's concurrency group); the planned demo fund workflow
source: Codex read of the demo fund plans, 11-25 (rated LOW); not fixed, by the rule that same-instant findings are todos
severity: LOW
gate: none; test-network money only
---

Both jobs sign with the practice wallet. They sit in different concurrency groups, so two runs started in the same moment could use the same next transaction number and one would fail. Fix when either workflow is next touched: put the practice token's deploy job in the same group as the other practice-wallet jobs.
