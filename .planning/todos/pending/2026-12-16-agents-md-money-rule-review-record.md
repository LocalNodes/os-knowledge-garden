---
created: 2026-12-16
title: Review record for AGENTS.md's money rule (bb3c0b6d8 and its fix 29d31e369), and one wording point left
area: agent files, money gate
source: Codex (gpt-6.2-sol, OpenAI, reasoning high) reads of 2026-12-16 on desktop-dev; files in ~/executor-runs/accounts-release-1216/
status: open (one P3)
---

Review record (AGENTS.md "Changes that move money" counts as a money path):

- First read, af12e5736..bb3c0b6d8 at hub main bed77902f: VERDICT: NOT READY, two P1, two P2, two P3 (`codex-agents-bb3c0b6d8.md`). An earlier pair of Codex reads covered a draft of the same change (af12e5736..373aadfae, 373aadfae..e18222d6c), and the wording changed after them.
- Fix round: 29d31e369 (two reads of the candidate; P0/P1 block; recorded maintainer decisions; purpose decides plus the test-network spending workflows and treasury permissions; wording).
- Confirm read, bed77902f..29d31e369: VERDICT: MERGE. Both P1 and both P2 fixed, one P3 fixed, the skill-size P3 left as its own todo (2026-12-16-skills-over-24kb.md) (`codex-agents-confirm.md`).
- Tests: `scripts/ops/tests/compose-env.test.sh` on desktop-dev at 209e25d52: 158 passed, 0 failed (`compose-env-209e25d.txt`). Inside Codex's read-only sandbox it reported 155/3, the three from read-only temp storage and no Docker socket.

Left, below HIGH: the confirm read's new P3. "There is no third read" (AGENTS.md, the fix-round line) can be misread now that two candidate reads come first. Proposed wording: "After the confirm read there is no further read." Change it together with the next real edit of that section, with that edit's own cross-provider read, not alone.
