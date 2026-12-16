---
created: 2026-11-25
title: Send-hold plan: four points left after the bounded round (for the chief)
area: safe_smart_accounts send attempts (39-07, 39-08 plans); safe_governance runners
source: Codex scoped confirm of the plan at lane 74d84c02, .chief-reviews/vfr-send-hold-plan-scoped-confirm.md: "Verdict: not fixed (4)"
severity: HIGH (Codex's second-pass rating; plan reading, no run)
gate: before 39-07 is built, or the chief's word
---
1. H2: the no-id report guard's test does not prove the no-id rule (the replay guard alone keeps it green). The test must mutate each guard separately.
2. H3: a send stored before the update can be cleared by the existing receipt checks before anything adopts it into an attempt; adoption must happen wherever a stored hash is first read (receipt check included), not only in take() and the cron pass.
3. H4: the strict way past an unbindable reverted send relies on createNonceFiller(), which makes nothing when no later payment exists; the do-nothing payment at N must be made directly.
4. H5: an organizer's release can land between storeUnknown() answering "still open" and the sender writing its hold; storing the unknown outcome and the hold must be one conditional write (all three senders).
First-red tests for each: 39-SEND-HOLD-PLAN-INDEX.md, "Left open after the bounded round".
