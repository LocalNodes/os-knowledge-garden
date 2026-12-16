# Phase 5: Public consensus record - Discussion Log (Assumptions Mode)

> **Audit trail only.** Decisions are in `05-CONTEXT.md`.

**Date:** 2026-11-24 (late) · **Mode:** assumptions · **Who answered:** nobody present; the lane lead decided each (H6, H37).

## Assumptions presented (one `gsd-assumptions-analyzer`, opus)

| Area | Assumption | Confidence |
|---|---|---|
| Signing | Typed data first, message fallback; what is signed; never blocks; ordinary wallets only | Confident / Likely |
| Signing | Field names are member-facing | Unclear |
| Fingerprint | One per closed decision is ruled (main D18 addendum); every terminal state | Confident / Likely |
| Fingerprint | Which kinds of decision are anchored | Unclear |
| Fingerprint | Calldata self-send; proves / does not prove paragraph | Confident / Likely |
| Privacy | Follows the decision's visibility; signer addresses; ARCH-08 B | Confident / Likely |
| Erasure, moves | Correction as a new record; hashes only; salt in exports | Confident / Likely |
| Web3 off | No signatures or anchor; hash chain unowned; turning web3 on later | Confident / Unclear |
| 25.3 | One reconciliation table | Likely |

## Lead's decisions on the Unclear items
- Field names: plain words in the struct; plain-text message if the prompt is unreadable (D-05).
- What is anchored: every closed `localnodes_consensus` record, including meeting reports; not quick polls or voting-service votes (D-07).
- Web3-off: a plain site record, no hash chain promised (D-17).
- Web3 on later: forward only, cursor set at enable (D-18).
- One ARCH-08 line for all phases (D-12); default visibility follows the ruling (D-13).
- Batching is not asked (ruled); two new question files at plan time: ARCH-10 (does a public decision show who confirmed) and ARCH-11 (wording of the public promise). (withheld from the public copy: a legal question) goes to TODO-MAP.

## External research
Not run at discuss. Carried: S1, S5, anchor readability, erasure law.
