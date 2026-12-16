---
created: 2026-11-25
area: relayer src/feeAccount.js simulate(); README POST /send/safe-exec
source: Codex's fresh second pass on 45-17 with the Gemini brief (.chief-reviews/p45-plan17-codex-second-pass.md, 0 HIGH, 1 MEDIUM, 1 LOW); the laptop lead allowed no further round on 45-17
---
# Codex's second pass on 45-17: one MEDIUM, one LOW

1. **MEDIUM: a simulation with no data, or data that does not decode, counts as a failing send.** `simulate()` in `src/feeAccount.js:66` returns `'fails'` when `eth_call` returns no data or `decode` throws. That gives 409 `simulation_failed`, a held answer, where only a typed revert or a decoded `false` should. An unsettled check should be the retryable 502 (`simulation_unavailable` or `fee_estimate_failed`). It never gives payer_empty: a check that fails never says the fee account is empty.
   **Fix.** Return `'unknown'` for missing data and for a decode that throws; keep `'fails'` for a decoded `false` only. Add one case each, before and after the reservation, on safe-exec (the only caller with a decoder), with a mutation record.
2. **LOW: two README sentences under `POST /send/safe-exec` are loose.**
   - It says `simulation_unavailable` means nothing was "sent or reserved", but that branch reserves and then gives the reservation back. Say "nothing was sent and no reservation remains".
   - It says an unreadable balance lets the send go on. That holds after a successful estimate; after a failed one it is `fee_estimate_failed`. Say so.
