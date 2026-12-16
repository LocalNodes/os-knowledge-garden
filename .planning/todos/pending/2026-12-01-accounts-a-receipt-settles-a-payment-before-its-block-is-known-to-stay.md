priority: P1 | cluster: accounts

# Accounts: a receipt settles a payment for good before its block is known to stay in the public record

Release hold for the smaller fee release. From reading and one probe, 2026-12-01. Rated MEDIUM by both Codex reads of the accounts release branch (.chief-reviews/fee-release/accounts-codex-first.md item 1, accounts-codex-second.md item 2); money keeps its rating.

At e87ec79 (unchanged on the release branch), `ReceiptVerifier::execution()` returns CONFIRMED on a receipt with status 0x1 that carries the payment's ExecutionSuccess. Nothing reads the receipt's block number or hash, or compares them with a safe or finalized block. `ReceiptStatusUpdater` then marks the payment executed, and executed rows are never checked again. A probe on a kernel fixture (not kept; ~/executor-runs/fee-release/canonical-probe.txt) shows: verdict confirmed, status executed, hash kept, reads eth_chainId, eth_getTransactionReceipt, eth_call, eth_getCode only, and the send check answers 400 "already executed".

How it would happen: a member sends a test payment, the network includes it, the site marks it Sent, and a block reorganisation then drops it. The page keeps saying Sent while the fund's number is unused. Unlikely on a pilot of a few dozen people on a test network; no attacker needed.

To close needs a product rule first: how settled a block must be before a payment is final (the network's "finalized" tag, "safe", or a number of confirmations) and what the page says meanwhile. No threshold has been given. Then: read the receipt's block against that rule, keep the payment pending until it holds, and add a fixture where a matching receipt and event come with a block that is not yet final, or replaced, and the payment stays open with no resend allowed.

## 2026-12-01: what the configured endpoints supply (read-only check, approved)

All five configured endpoints (Sepolia: Pocket, publicnode; Base Sepolia: Pocket, publicnode, sepolia.base.org) answered latest, safe and finalized without credentials in three samples over seven minutes.
- Sepolia: safe 7-13 min and finalized 13-19 min behind latest.
- Base Sepolia: safe 1-4 min and finalized 17-23 min behind latest.

Base Sepolia endpoints sometimes disagreed by one step, so a fallback URL can answer an older safe or finalized block: take the comparison from one answer.

Not seen: behaviour under load, outage or a reorganisation, and whether a tag ever moves backwards on one endpoint.

Evidence: ~/executor-runs/fee-release/finality/ on the money lead's desktop. The policy choice is still open.

## 2026-12-05: fixed on the private branch (not published)

Policy decided on the coordinator thread: verified safe-head assurance for settlement and retry eligibility. Built on hub branch fee-release-accounts at af76ea369edc4ddcabac9e8e8e6d203d2b3e5362 (fund 0e91dab and voting 5a38309 add tests only). A confirmed run, a run that failed or a reverted send settles only when the receipt names its block and is the attempt, the "safe" block read now is at or above it, and the block at that number read now has the receipt's hash and lists the attempt; otherwise the payment waits with its hash and no resend is allowed. Execution and event checks; deployments not gated. The two block reads may reach different addresses of the network (a lagging one only means "not yet"; a different hash is a disagreement). Evidence and residuals: Quick record 261201-9y5 SUMMARY, 2026-12-05 amendment. Stays pending until the release is reviewed, integrated and published.
