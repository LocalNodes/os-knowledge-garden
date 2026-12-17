---
created: 2026-12-16
title: Codex's below-HIGH findings on the accounts alpha14 landing (two P2, one P3)
area: money (group_treasury fund set-up, fee service), tests (the walk)
source: Codex (gpt-6.2-sol, OpenAI) confirm read of land/accounts-alpha14, fd747afd7..e753c65df, 2026-12-16; verdict MERGE (P0 0, P1 0, P2 2, P3 1); desktop-dev ~/executor-runs/accounts-release-1216/codex-land-confirm.md
status: open, below HIGH; none holds the landing
---

1. **P2** (withheld from the public copy: an open money-safety finding).
2. **P2, the redeploy walk can pass without the payment action.** The cut's pages file (`tests/walk/cuts/accounts-alpha14.pages`) opens the Fund tab; the walk passes when it opens even if a ready payment's expected action is missing, and the payment checks used a fixture fee status. Codex's proposal: have the redeploy leg assert the organizer's and the member's actions on a ready payment, and check `/status` and one covered send on a keyed practice site (that second half is pending/2026-12-16-accounts-alpha14-owed-to-the-first-practice-redeploy.md).
3. **P3, the send detector misses an input's value.** `tests/walk/walk.spec.ts:440` sees "Cover the fee yourself" in a button's text but not in an input's `value`. alpha14 renders a button, so nothing is missed today. Codex's proposal: use the same matcher for both.
