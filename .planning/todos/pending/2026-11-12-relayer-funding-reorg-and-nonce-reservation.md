---
created: 2026-11-12
area: pilot web3 (B6, fund-practice-relayer)
source: Codex B6 review, findings #1 and #2 (P2), .planning/phases/23-self-serve-onboarding/.review-diagnostics/codex-b6-relayer-funding.txt
gate: launch (pilot grade holds for practice sites on Sepolia test ETH)
---

# Relayer funding: reorg after "sent", a wallet-level nonce reservation, its own wallet, a record with no exit, an unchecked signed transaction, signing before the record

1. **Reorg after sent.** fund.mjs records `sent` on the first successful receipt. If that
   block is reorganised out, later runs answer `already_sent` with the relayer unfunded.
   Fix: record sent only once the receipt's block is at or below the `finalized` tag (Sepolia
   about 13 minutes; the job's 15-minute limit would need raising), or on an `already_sent`
   run check the receipt still exists and rebroadcast the stored raw transaction if not.

2. **No wallet-level nonce reservation.** Site A records nonce N but its broadcast never
   reaches the mempool; a run for site B then sees N unused and spends it, leaving A pending
   with `nonce_used_no_receipt` for a person. governance-judge.yml uses the same key under
   another concurrency group (`sepolia-test-wallet`). Fix: the sign-up app keeps one
   wallet-level "unresolved send" marker, and fund.mjs reconciles any unresolved site
   before signing for another. (Done for the judge overlap, orchestrator ruling 2026-11-12:
   fund-practice-relayer.yml is in the `sepolia-test-wallet` group, never cancelled; a dispatch
   can cancel a waiting judge run, which is re-dispatched.)

3. **A separate funding wallet.** The end state is a funding wallet with its own key, so funding
   and the judge never share a nonce at all. A new key is the founder's to create.

4. **A record with no exit.** A `stopped` record (`tx_reverted`) and a pending record stuck on
   `nonce_used_no_receipt` have no way out without a Redis hand edit, which the runbook
   forbids. Proposed fix: allow one new send for the site once the stored nonce is shown to
   have gone to another hash, with fund.mjs checking that other transaction on-chain itself
   (same sender, same nonce, a different hash, mined) rather than trusting a person's reading
   of a block explorer. For pilots nothing is built (orchestrator ruling 2026-11-12): test ETH
   goes to the relayer's public address by hand, or the practice site is provisioned again.

5. **The app checks only the signed transaction's format.** The pending write accepts `raw_tx`
   when it is hex of the right length, and `tx_hash` when it is 32 bytes; it does not decode
   them. It should decode the signed transaction and refuse it unless it goes to the stored
   relayer address, for exactly the fixed amount, on chain 11155111, with the recorded nonce,
   and keccak256 of it equals `tx_hash`. The sign-up app has no library that can do that
   (no keccak256, RLP or secp256k1; Node's crypto has no keccak256), so per the fix-round
   ruling no dependency was added now. Today fund.mjs is the only writer and builds all of
   these itself, and on reconcile it checks a stored transaction's signer, amount, hash,
   destination and nonce before rebroadcasting it. Fix at launch: add a small audited decoder
   (viem or @noble/hashes plus an RLP reader) to the app and check on write.
   (B6 independent read, sign-up side, MEDIUM, second half; the amount half is fixed: the app
   and its script accept exactly 0.1 test ETH.)

6. **fund.mjs signs before the pending record is written.** If the pending write fails (the
   app is down, or refuses), nothing is broadcast, but a later run signs again and may sign
   different bytes (a new fee). Only one transaction is ever broadcast for a site, since a
   transaction is broadcast only after its pending record is written, so nothing is lost;
   the cost is a signed transaction that was never used. Fix if it matters: ask the app for a
   reservation first, then sign, then write the signed bytes into that reservation.
   (B6 independent read, site side, LOW, todo only.)

Until then the runbook says: funding runs share the `sepolia-test-wallet` group with the judge,
a `nonce_used_no_receipt` or `record_stopped` line goes to the orchestrator, and such a record
is left alone (send test ETH by hand or provision the site again).
