---
created: 2026-11-11
source: orchestrator ruling in 25-ORCH-INBOX.md ("relayer faa70c31 verified; 22.1-16 is done, start the merge")
area: safe_smart_accounts payment page, safe_governance
gate: LAUNCH (not this publish)
---

# The payment page describes safe_governance's own batches in plain words

Since 22.1-16 (SSA 1b13cf2), a payment with operation 1 (delegate call) is a contract call, so a safe_governance batch's payment page says "This runs a contract call we can't describe." and shows the target address and raw function code. That is the ruling working (fail to the honest default) and it ships in this publish.

Wanted: for safe_governance's own known batches (the MultiSend batch a passed vote builds), the payment page says what the vote approved, the amount and the recipient, in plain words. Unknown calls keep the current text.

- Built test-first, with its own Codex gate.
- Do not build it in the Phase 25 publish.
