---
created: 2026-12-16
title: A wallet payment's fee cap has no margin over the network base fee, so it can wait minutes
area: money (safe_smart_accounts, wallet send path)
source: nightly wallet e2e investigation, run 49773718578 (2026-12-16)
---

In the live-Sepolia nightly, a payment sent from the wallet went through, but only after about 3 minutes. The transaction's maximum fee per gas was set with no headroom over the current base fee. When the base fee ticks up, the transaction waits until it falls back. Meanwhile the panel shows "We'll check again when you open this page."

Fix in `safe_smart_accounts`' send path: set the fee cap with the usual headroom (for example twice the latest base fee plus the priority fee, as common wallets do) and check it against a fresh fee estimate. This is money code, so the fix goes through a cross-provider review (Codex) before merge. It is not a pilot blocker: the payment does go through. On mainnet, though, a payment stuck for minutes reads as broken.
