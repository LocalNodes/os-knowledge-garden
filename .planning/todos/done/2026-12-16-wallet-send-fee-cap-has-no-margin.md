---
created: 2026-12-16
title: A wallet payment's fee cap has no margin over the network base fee, so it can wait minutes
area: money (safe_smart_accounts, wallet send path)
source: nightly wallet e2e investigation, run 49773718578 (2026-12-16)
status: cause proven 2026-12-16; fix on the accounts hub branch fee-cap-margin-on-alpha12 (fd5f14c), reviewed, not released (see below)
---

In the live-Sepolia nightly, a payment sent from the wallet went through, but only after about 3 minutes. The transaction's maximum fee per gas was set with no headroom over the current base fee. When the base fee ticks up, the transaction waits until it falls back. Meanwhile the panel shows "We'll check again when you open this page."

Fix in `safe_smart_accounts`' send path: set the fee cap with the usual headroom (for example twice the latest base fee plus the priority fee, as common wallets do) and check it against a fresh fee estimate. This is money code, so the fix goes through a cross-provider review (Codex) before merge. It is not a pilot blocker: the payment does go through. On mainnet, though, a payment stuck for minutes reads as broken.

## Cause, proven from chain data (2026-12-16)

- Run 49780716727 (failed at the 10-minute limit): the payment's send 0xa8d6abcb973c04557093d94690f7e8ca9c60ccd6328f99a512cb9d5c1e2b3e76 (type 2, wallet nonce 100) had maxFeePerGas = maxPriorityFeePerGas = 975,495 wei: the base fee of block 12349133 (975,493) plus 2 wei, which is what eth_gasPrice answers on Ethereum Sepolia (its eth_maxPriorityFeePerGas answers 2 wei). Sent at 11:07:52 UTC; the base fee was already 1,074,711 and 1,140,373 in the next two blocks and stayed above the cap (up to 1,610,877) until block 12349198 (958,462), where it was mined at 11:22:00: 14 minutes after the send, 8.7 minutes after the test gave up.
- Run 49773718578: the send 0x0b316b269223dd9a675233a0193218e5f20671d274f6d44ff11b8d64650cb8ed (nonce 97) had a cap of 965,679 = base fee of block 12348962 + 2 wei. It was mined in block 12348979 (10:33:36), the first block after the send whose base fee (958,753) was under the cap, 3 min 12 s after the send. The page's own check ended 10 s before that, so the panel showed "We'll check again when you open this page."
- Ruled out: never broadcast (three public RPCs and Blockscout held it pending), a nonce gap (latest nonce 100, pending 101, the send was nonce 100), the page not polling (run 49780716727 reloaded every 15 s and the send stayed unmined 8.7 minutes past the test), WaaP (the nightly signs with a MetaMask profile).
- Who set the fee: the module's sends carry no fee fields (protocol-kit's executeTransaction and ethers' JsonRpcSigner pass none, checked in the committed bundle and in ethers 6.16.0), so the wallet picks: maxFeePerGas = maxPriorityFeePerGas = eth_gasPrice. The test's own funding transfer, sent straight to the wallet with only from, to and value (0xf6bd43e254354e75b565fc90ebe1319253f54ffb164c774f74b4d468ad4f0130), has the same shape. Every earlier nightly send from that wallet does too.
- Twice the base fee plus the tip (1,950,988 wei) would have covered every base fee of the 14-minute wait.

## Fix built and reviewed, not released

- safe_smart_accounts hub branch fee-cap-margin-on-alpha12, from the published 1.0.0-alpha12: 46f2321 (tests), bcbd5ed (fix), fd5f14c (review fix round). Drupal.safeWallet.sendFees() gives a payment, a settings change and the wallet set-up a fee cap of twice the latest base fee plus eth_maxPriorityFeePerGas (ethers 6.16.0 getFeeData() rule; viem uses 1.2 times the base fee). No fields, so the wallet picks as before, when the network has no base fee, the wallet suggests no tip, a read fails, or the reads take over 5 s. The fees are read before the server's send check.
- Codex (gpt-6.2-sol, read-only), as given: 1.0.0-alpha12..bcbd5ed "patch is incorrect" with three P2 and no P0/P1 (a fee read that never answers could hold the send; a 1 gwei fallback tip could be too low on some networks; the read sat between the server's answer and the send), all fixed in fd5f14c. Confirming review bcbd5ed..fd5f14c: one P2, no P0/P1, and no overall verdict (no "correct", no MERGE); the P2 is open below. "Below HIGH" is my reading of Codex's P-levels. Without a MERGE the release delegation's gate is not met either: a second reason, with the numbering below, that nothing was released.
- Tests (JS and Unit on fd5f14c; the full Kernel run on bcbd5ed, since fd5f14c changes only js/ and tests/js/; the Kernel classes that read js/ rerun on fd5f14c: OK, 185 tests): JS 105/105 (the new tests fail on the old code; removing the margin, the deadline or the order each turns tests red); PHPUnit Unit 280 OK, guard tests included; Kernel 910 of 914 pass, the other 4 are one data-provider test (SigningDetailsTest) that needs ext-gmp, which no local test image has; it errors the same way on plain alpha12, and this fix changes no PHP; phpcs finds nothing on a changed line (the files' existing counts are unchanged).
- The three commits cherry-pick cleanly onto hub 1.0.x (alpha13) and fee-release-accounts (f21b3a2); the JS suite passes on both.

## Why it is not released (needs a decision)

- The brief assumed alpha9 was the last tag and alpha10 the next. drupal.org already has 1.0.0-alpha10, alpha11 and alpha12; alpha13 is a hub-only tag (e95fff4); alpha14 is the number the held fee release expects (voting asks for ^1.0.0-alpha14).
- The site lock is on accounts alpha9 and composer.json allows ^1.0.0-alpha5@alpha, so taking any release with this fix moves the site from alpha9 to alpha12 or later: the separate site cut with its own walk and the fee image pin (261201-9y5 SUMMARY).
- Suggested: carry the three commits in the next accounts release (cherry-pick onto fee-release-accounts) and let the site cut raise the lock. The nightly cannot show the fix until the lock moves.

## Open, below HIGH

- Fee quote age: the fees are read before the server's send check, so a slow check (or a member who leaves the wallet prompt open) ages the quote. The 2x cap covers five full blocks of the largest base fee rise (12.5% each; a sixth passes 2x) before the send could wait again. A refresh after a slow check is the reviewer's suggestion.
- group_treasury js/treasury-deployment.js sends the wallet-paid fund set-up with no fee fields (same pattern); it can use Drupal.safeWallet.sendFees() once it requires an accounts release that has it.
- gas_sponsor / gas-sponsor-relayer: the relayer sets its own fees (viem estimateFeesPerGas, 1.2 times the base fee plus the tip) and bumps them; not this bug.
- WaaP: unverified whether the WaaP wallet honours page-given fee fields; only a live send shows it.
- The nightly can still wait on a send even after this ships: its own funding transfer (tests/e2e-live/live-sepolia.e2e.ts, the "fund it from the wallet" step, eth_sendTransaction with only from, to and value) leaves the fee to the wallet and waited 3 minutes in run 49780716727 (sent 11:04:22, mined 11:07:24); and its fund set-up goes through group_treasury's treasury-deployment.js (above). Neither is fixed here.
- Evidence (review outputs, Kernel log, chain numbers): desktop-dev ~/executor-runs/feecap-1216/.

Shipped 2026-12-16 in safe_smart_accounts 1.0.0-alpha14 (drupal.org), in the site lock with the accounts cut; the points left open are in pending/2026-12-16-accounts-alpha14-wallet-fee-points-left.md.
