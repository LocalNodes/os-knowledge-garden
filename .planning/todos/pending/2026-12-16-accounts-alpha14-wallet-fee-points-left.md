---
created: 2026-12-16
title: The wallet fee cap that shipped in accounts alpha14 leaves four points open
area: money (safe_smart_accounts wallet send path, group_treasury fund set-up, the nightly)
source: Codex reads of the fee cap (feecap r2) and of the release merge f21b3a2..3f6ee19, 2026-12-16
status: open, below HIGH (Codex P2 or not rated); none blocks a cut
---

safe_smart_accounts 1.0.0-alpha14 gives a payment, a settings change and the fund set-up sent from a member's wallet a fee cap of twice the latest base fee plus the network's suggested tip (todo done/2026-12-16-wallet-send-fee-cap-has-no-margin.md). Left open:

1. **The padded cap can be more than the wallet holds** (Codex P2 on the merge, `js/transaction-manager.js:519-520`). A wallet with enough for the payment's fee at today's base fee but not at twice it gets a refusal where it would have sent before. Codex's proposal: fall back to the wallet's own fees when the padded cap is not affordable.
2. **A suggested tip of zero is used as a tip** (Codex P2 on the merge, `js/wallet.js:534-540`). Some networks answer `eth_maxPriorityFeePerGas` with 0; the cap is then twice the base fee with no tip. Codex's proposal: treat 0 as no suggestion (no fee fields, the wallet picks).
3. **The fee quote can age during a slow server check** (Codex P2, feecap r2, open since fd5f14c). The fees are read before the server's send check; the 2x cap covers five blocks of the largest base fee rise. Proposal: read again after a slow check.
4. **Other wallet sends still leave the fee to the wallet:** group_treasury `js/treasury-deployment.js` (the wallet-paid fund set-up; it can use `Drupal.safeWallet.sendFees()` once it requires accounts alpha14), and the nightly's own funding transfer (`tests/e2e-live/live-sepolia.e2e.ts`, "fund it from the wallet"). WaaP: unverified whether it honours page-given fee fields; only a live send shows it.

Evidence: desktop-dev `~/executor-runs/accounts-release-1216/codex-merge-f21b3a2..3f6ee19.md`, `~/executor-runs/feecap-1216/`.
