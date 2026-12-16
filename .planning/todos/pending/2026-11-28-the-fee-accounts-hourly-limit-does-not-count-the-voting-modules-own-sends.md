---
created: 2026-11-28
title: The fee account's hourly limit does not count the voting module's own sends
area: the send-again plan (hub branch send-again-plan, unit 2, the limit); safe_governance's own send path
source: Codex, the confirm read of the send-again plan (worktree voted-fund-refusal, .chief-reviews/send-again-plan-codex-confirm.md and send-again-plan-left-after-the-fix-round.md); from reading, no run
severity: MEDIUM (the reviewer's rating); accepted as a known limit for practice sites on 2026-11-28: one extra small test-network fee
---

The community's fee account pays at most three sends of one payment in any 60 minutes, the first included. The plan counts only sends made through the payment page. The voting module's own runs send their payments by another path the count does not see, so a voted batch payment could get a fourth fee-account send in the hour.

Not checked by a run: whether such a payment can be sent again from the payment page at all.

Before real money: either count the voting module's sends in the same limit (a change in the voting module), or show by a run that the case cannot happen.
